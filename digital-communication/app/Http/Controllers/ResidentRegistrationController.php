<?php

namespace App\Http\Controllers;

use App\Models\Province;
use App\Models\District;
use App\Models\Sector;
use App\Models\Cell;
use App\Models\Village;
use App\Models\Resident;
use App\Models\UssdSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ResidentRegistrationController extends Controller
{
    public function register(Request $request)
    {
        try {
            $sessionId = $request->input('sessionId');
            $phone     = $request->input('phoneNumber');
            $text      = $request->input('text');

            $inputs = $text ? explode('*', $text) : [];
            $input  = trim(end($inputs) ?? '');

            // Session resumption logic: find recent active session for this phone
            $session = UssdSession::where('phone', $phone)
                ->where('is_active', true)
                ->where('updated_at', '>=', Carbon::now()->subMinutes(30))
                ->first();

            if (!$session) {
                $session = UssdSession::firstOrCreate(
                    ['session_id' => $sessionId],
                    [
                        'id'           => Str::uuid(),
                        'phone'        => $phone,
                        'current_step' => 'language',
                        'data'         => [],
                        'is_active'    => true,
                    ]
                );
            }

            if (!$session->is_active) {
                return response('END Session expired. Please dial again.');
            }

            $step = $session->current_step;
            $data = $session->data ?? [];
            $lang = $data['language'] ?? 'English';

            if ($step === 'language') {
                if ($input === '1') {
                    $data['language'] = 'English';
                    $session->current_step = 'full_name';
                    return $this->saveSessionAndRespond($session, $data, 'CON Enter your full name:');
                } elseif ($input === '2') {
                    $data['language'] = 'Ikinyarwanda';
                    $session->current_step = 'full_name';
                    return $this->saveSessionAndRespond($session, $data, 'CON Shyiramo amazina yawe yose:');
                }

                return $this->saveSessionAndRespond(
                    $session,
                    $data,
                    'CON Welcome! Please select language:' . PHP_EOL . '1. English' . PHP_EOL . '2. Ikinyarwanda'
                );
            }

            $prompts = [
                'full_name'        => ['English' => 'Enter your full name:', 'Ikinyarwanda' => 'Shyiramo amazina yawe yose:'],
                'national_id'      => ['English' => 'Enter your 16-digit National ID:', 'Ikinyarwanda' => 'Shyiramo imibare 16 iri ku irangamuntu:'],
                'password'         => ['English' => 'Create a 4-digit password:', 'Ikinyarwanda' => 'Shyiramo umubare w’ibanga 4:'],
                'confirm_password' => ['English' => 'Confirm your password:', 'Ikinyarwanda' => 'Emeza umubare w’ibanga:'],
                'confirm'          => ['English' => 'Confirm registration?' . PHP_EOL . '1. Yes' . PHP_EOL . '2. No', 'Ikinyarwanda' => 'Emeza kwiyandikisha?' . PHP_EOL . '1. Yego' . PHP_EOL . '2. Oya'],
                'result'           => ['English' => 'Registration successful. Please wait for leader approval.', 'Ikinyarwanda' => 'Kwiyandikisha byagenze neza. Tegereza kwemezwa n’umuyobozi.'],
            ];

            switch ($step) {
                case 'full_name':
                    if ($input !== '') {
                        // Extra validation: full name must be at least 3 chars, max 100
                        if (mb_strlen($input) < 3 || mb_strlen($input) > 100) {
                            return $this->saveSessionAndRespond(
                                $session,
                                $data,
                                'CON ' . ($lang === 'Ikinyarwanda' ? 'Amazina yawe agomba kuba ari hagati ya 3 na 100.' : 'Full name must be between 3 and 100 characters.')
                            );
                        }
                        $data['full_name'] = $input;
                        $data['last_step'] = $session->current_step;
                        $session->current_step = 'national_id';
                    }
                    break;

                case 'national_id':
                    if ($input !== '') {
                        // Extra validation: national ID must be 16 digits
                        if (!preg_match('/^\d{16}$/', $input)) {
                            return $this->saveSessionAndRespond(
                                $session,
                                $data,
                                'CON ' . ($lang === 'Ikinyarwanda' ? 'Irangamuntu igomba kuba imibare 16.' : 'National ID must be 16 digits.')
                            );
                        }
                        $data['national_id'] = $input;
                        $data['last_step'] = $session->current_step;
                        $session->current_step = 'password';
                    }
                    break;

                case 'password':
                    if (!preg_match('/^\d{4}$/', $input)) {
                        return $this->saveSessionAndRespond(
                            $session,
                            $data,
                            'CON ' . ($lang === 'Ikinyarwanda' ? 'Umubare ugomba kuba 4.' : 'Password must be 4 digits.')
                        );
                    }
                    $data['password'] = $input;
                    $session->current_step = 'confirm_password';
                    break;

                case 'confirm_password':
                    if ($input === ($data['password'] ?? null)) {
                        $data['password_confirmation'] = $input;
                        $session->current_step = 'province';
                    } else {
                        return $this->saveSessionAndRespond(
                            $session,
                            $data,
                            'CON ' . $prompts['confirm_password'][$lang] . "\n" .
                            ($lang === 'Ikinyarwanda' ? 'Imibare ntiyahuye.' : 'Passwords do not match.')
                        );
                    }
                    break;

                case 'province':
                    $session->current_step = $this->handlePaginatedSelection(
                        $input, Province::all(), $data, 'province_id', 'district'
                    );
                    break;

                case 'district':
                    $session->current_step = $this->handlePaginatedSelection(
                        $input, District::where('province_id', $data['province_id'] ?? null)->get(), $data, 'district_id', 'sector'
                    );
                    break;

                case 'sector':
                    $session->current_step = $this->handlePaginatedSelection(
                        $input, Sector::where('district_id', $data['district_id'] ?? null)->get(), $data, 'sector_id', 'cell'
                    );
                    break;

                case 'cell':
                    $session->current_step = $this->handlePaginatedSelection(
                        $input, Cell::where('sector_id', $data['sector_id'] ?? null)->get(), $data, 'cell_id', 'village'
                    );
                    break;

                case 'village':
                    $session->current_step = $this->handlePaginatedSelection(
                        $input, Village::where('cell_id', $data['cell_id'] ?? null)->get(), $data, 'village_id', 'confirm'
                    );
                    break;

                case 'confirm':
                    if (!isset($data['password']) || !isset($data['password_confirmation'])) {
                        return $this->saveSessionAndRespond(
                            $session,
                            $data,
                            'END Oops! Missing password confirmation. Please try again later.'
                        );
                    }

                    // 2. Avoid resident registering with multiple phone numbers (by national_id)
                    if (isset($data['national_id']) && Resident::where('national_id', $data['national_id'])->exists()) {
                        $alreadyMsg = ($lang === 'Ikinyarwanda')
                            ? 'Warangije kwiyandikisha. Tegereza kwemezwa n’umuyobozi cyangwa hamagara ubuyobozi.'
                            : 'You are already registered. Please wait for approval or contact support.';
                        return $this->saveSessionAndRespond(
                            $session,
                            $data,
                            'END ' . $alreadyMsg
                        );
                    }

                    if ($input === '1') {
                        Resident::create([
                            'id'          => Str::uuid(),
                            'full_name'   => $data['full_name'],
                            'national_id' => $data['national_id'],
                            'phone'       => $phone,
                            'password'    => Hash::make($data['password']),
                            'language'    => $lang,
                            'is_approved' => false,
                            'province_id' => $data['province_id'],
                            'district_id' => $data['district_id'],
                            'sector_id'   => $data['sector_id'],
                            'cell_id'     => $data['cell_id'],
                            'village_id'  => $data['village_id'],
                        ]);

                        $session->is_active = false;
                        $session->save();

                        return response('END ' . $prompts['result'][$lang]);
                    }

                    if ($input === '2') {
                        $session->is_active = false;
                        $session->save();
                        return response('END ' . ($lang === 'Ikinyarwanda' ? 'Kwiyandikisha byasubitswe.' : 'Registration cancelled.'));
                    }
                    break;
            }

            return $this->saveSessionAndRespond(
                $session,
                $data,
                'CON ' . ($prompts[$session->current_step][$lang] ?? $this->getOptionsMessage($session->current_step, $data, $lang))
            );
        } catch (\Throwable $e) {
            Log::error('USSD Registration Error', [
                'error'     => $e->getMessage(),
                'line'      => $e->getLine(),
                'file'      => $e->getFile(),
                'trace'     => $e->getTraceAsString(),
                'sessionId' => $request->input('sessionId'),
                'phone'     => $request->input('phoneNumber'),
                'text'      => $request->input('text'),
                'step'      => $session->current_step ?? 'unknown',
                'data'      => $session->data ?? [],
            ]);

            return response('END Sorry, an error occurred. Please try again later.');
        }
    }

    protected function saveSessionAndRespond($session, $data, $response)
    {
        $session->data = $data;
        $session->save();
        return response($response);
    }

    protected function getDisplayField(string $step): string
    {
        return match ($step) {
            'province' => 'province',
            'district' => 'district',
            'sector'   => 'sector',
            'cell'     => 'cell',
            'village'  => 'village',
            default    => 'province',
        };
    }

    protected function getOptionsMessage(string $step, array $data, string $lang): string
    {
        $map = [
            'province' => Province::all(),
            'district' => District::where('province_id', $data['province_id'] ?? null)->get(),
            'sector'   => Sector::where('district_id', $data['district_id'] ?? null)->get(),
            'cell'     => Cell::where('sector_id', $data['sector_id'] ?? null)->get(),
            'village'  => Village::where('cell_id', $data['cell_id'] ?? null)->get(),
        ];
        $labels = [
            'province' => ['English' => 'Select Province:', 'Ikinyarwanda' => 'Hitamo Intara:'],
            'district' => ['English' => 'Select District:', 'Ikinyarwanda' => 'Hitamo Akarere:'],
            'sector'   => ['English' => 'Select Sector:', 'Ikinyarwanda' => 'Hitamo Umurenge:'],
            'cell'     => ['English' => 'Select Cell:', 'Ikinyarwanda' => 'Hitamo Akagari:'],
            'village'  => ['English' => 'Select Village:', 'Ikinyarwanda' => 'Hitamo Umudugudu:'],
        ];

        $field = $this->getDisplayField($step);
        return $labels[$step][$lang] . "\n" . $this->getOptions($map[$field] ?? collect(), $field, $data);
    }

    protected function getOptions($collection, string $field, array &$data, int $perPage = 5): string
    {
        $page = $data['page'] ?? 1;
        $totalItems = $collection->count();
        $totalPages = max(ceil($totalItems / $perPage), 1);

        if ($page < 1) {
            $page = 1;
        } elseif ($page > $totalPages) {
            $page = $totalPages;
        }

        $data['page'] = $page;
        $start = ($page - 1) * $perPage;
        $items = $collection->slice($start, $perPage)->values();

        $labels = [
            'province' => 'Intara',
            'district' => 'Akarere',
            'sector'   => 'Umurenge',
            'cell'     => 'Akagari',
            'village'  => 'Umudugudu',
        ];
        $label = $labels[$field] ?? 'Hitamo';

        $options = "CON Hitamo $label:\n";
        foreach ($items as $i => $item) {
            $displayIndex = $i + 1;
            $options .= "$displayIndex. " . $item[$field] . "\n";
        }

        if ($page < $totalPages) {
            $options .= "n. Next\n";
        }
        if ($page > 1) {
            $options .= "0. Back";
        }

        return trim($options);
    }

    protected function handlePaginatedSelection($input, $collection, array &$data, string $key, string $nextStep)
    {
        $data['page'] = $data['page'] ?? 1;

        if ($input === 'n') {
            $data['page']++;
        } elseif ($input === '0' && $data['page'] > 1) {
            $data['page']--;
        } elseif (is_numeric($input)) {
            $i = (int)$input - 1;
            $items = $collection->slice(($data['page'] - 1) * 5, 5)->values();
            if (isset($items[$i])) {
                $data[$key] = $items[$i]->id;
                $data['page'] = 1;
                return $nextStep;
            }
        }

        // Always return the step name, not the key
        $map = [
            'province_id' => 'province',
            'district_id' => 'district',
            'sector_id'   => 'sector',
            'cell_id'     => 'cell',
            'village_id'  => 'village',
        ];
        return $map[$key] ?? $key;
    }
}
