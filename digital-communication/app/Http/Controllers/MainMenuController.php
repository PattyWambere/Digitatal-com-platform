<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\LocationLeader;
use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\ProblemReport;
use App\Models\Leader;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MainMenuController extends Controller
{
    public function menu(Request $request)
    {
        $phone = $request->input('phoneNumber');
        $text = $request->input('text');
        $inputs = $text ? explode('*', $text) : [];
        $input = trim(end($inputs) ?? '');

        $resident = Resident::with(['province', 'district', 'sector', 'cell', 'village'])
            ->where('phone', $phone)
            ->where('is_approved', true)
            ->first();

        if (!$resident) {
            return response('END You are not authorized to access the main menu.');
        }

        $lang = $resident->language ?? 'English';

        // Dates
        $today = Carbon::today();
        $now = Carbon::now();
        $startOfWeek = $now->copy()->startOfWeek();
        $endOfWeek = $now->copy()->endOfWeek();
        $currentMonth = $now->month;
        $currentYear = $now->year;

        // Location filter
        $locationFilter = function ($query) use ($resident) {
            $query->where(function ($q) use ($resident) {
                $q->whereNull('province_id')->orWhere('province_id', $resident->province_id);
            })
            ->where(function ($q) use ($resident) {
                $q->whereNull('district_id')->orWhere('district_id', $resident->district_id);
            })
            ->where(function ($q) use ($resident) {
                $q->whereNull('sector_id')->orWhere('sector_id', $resident->sector_id);
            })
            ->where(function ($q) use ($resident) {
                $q->whereNull('cell_id')->orWhere('cell_id', $resident->cell_id);
            })
            ->where(function ($q) use ($resident) {
                $q->whereNull('village_id')->orWhere('village_id', $resident->village_id);
            });
        };
        

        // Determine step
        $step = 'main_menu';

        if (isset($inputs[1])) {
            // 1. Announcements
            if ($inputs[1] === '1') {
                if (count($inputs) == 2) $step = 'announcements_filter';
                elseif (count($inputs) == 3) $step = 'announcements_list';
                elseif (count($inputs) >= 4) $step = 'announcement_details';
            }

            // 2. Report a Problem
            elseif ($inputs[1] === '2') {
                $step = 'report_problem';
            }

            // 3. Send Idea/Suggestion
            elseif ($inputs[1] === '3') {
                $step = 'send_idea';
            }

            // 4. My Profile
            elseif ($inputs[1] === '4') {
                $step = 'my_profile';
            }

            // 5. Check Report Status
            elseif ($inputs[1] === '5') {
                if (isset($inputs[2])) {
                    if (in_array($inputs[2], ['n', 'p'])) {
                        $step = 'check_report_status_pagination';
                    } elseif (is_numeric($inputs[2])) {
                        $step = 'check_report_status_detail';
                    } else {
                        $step = 'check_report_status';
                    }
                } else {
                    $step = 'check_report_status';
                }
            }

            // 6. Exit (optional future use)
            elseif ($inputs[1] === '6') {
                $step = 'exit';
            }
        }



        


        // 1. Main Menu---------------------------------------------------------------------------------------
        if ($step === 'main_menu') {
            return response('CON ' . (
                $lang === 'Ikinyarwanda'
                ? 'Murakaza neza, ' . $resident->full_name . ".\n\n"
                    . "1. Reba Amatangazoo\n"
                    . "2. Tanga Ikibazo\n"
                    . "3. Tanga Igitekerezo\n"
                    . "4. Umwirondoro wanjye\n"
                    . "5. Reba Imiterere y'ibibazo\n"
                    . "6. Sohoka"
                : 'Welcome, ' . $resident->full_name . ".\n\n"
                    . "1. View Announcements\n"
                    . "2. Report a Problem\n"
                    . "3. Send Idea/Suggestion\n"
                    . "4. My Profile\n"
                    . "5. Check Report Status \n"
                    . "6. Exit"
            ));
        }

        // 2. Announcements Filter------------------------------------------------------------------------------------
        if ($step === 'announcements_filter') {
            return response("CON " . (
                $lang === 'Ikinyarwanda'
                ? "Shungura amatangazo:\n1. Uyu munsi\n2. Iki cyumweru\n3. Uku kwezi\n\n0. Subira inyuma\n00. Subira ku rubuga rw'ibanze"
                : "Filter announcements:\n1. Today\n2. This week\n3. This month\n\n0. Back\n00. Back to main menu"
            ));
        }

        // 3. Announcements List--------------------------------------------------------------------------------------
        if ($step === 'announcements_list') {
            $filter = $inputs[2];
            if ($filter == '1') {
                $announcements = Announcement::whereDate('date', $today)
                    ->where($locationFilter)
                    ->orderBy('date')->orderBy('time')->get();
                $header = $lang === 'Ikinyarwanda' ? "Amatangazo yo Kuri uyu munsi:\n" : "Today's Announcements:\n";
            } elseif ($filter == '2') {
                $announcements = Announcement::whereBetween('date', [$startOfWeek, $endOfWeek])
                    ->where($locationFilter)
                    ->orderBy('date')->orderBy('time')->get();
                $header = $lang === 'Ikinyarwanda' ? "Amatangazo y'Icyumweru:\n" : "This Week's Announcements:\n";
            } else {
                $announcements = Announcement::whereMonth('date', $currentMonth)
                    ->whereYear('date', $currentYear)
                    ->where($locationFilter)
                    ->orderBy('date')->orderBy('time')->get();
                $header = $lang === 'Ikinyarwanda' ? "Amatangazo y'Ukwezi:\n" : "This Month's Announcements:\n";
            }

            if ($announcements->isEmpty()) {
                $msg = $header . ($lang === 'Ikinyarwanda' ? 'Nta matangazo ahari.' : 'No announcements available.');
            } else {
                $msg = $header;
                foreach ($announcements as $i => $a) {
                    $msg .= ($i + 1) . '. ' . $a->title . "\n";
                }
            }
            $msg .= "\n0. Back\n00. Back to main menu";
            return response('CON ' . $msg);
        }

        // 4. Announcement Details---------------------------------------------------------------------------------------
        if ($step === 'announcement_details') {
            $filter = $inputs[2];

            if ($filter == '1') {
                $announcements = Announcement::whereDate('date', $today)
                    ->where($locationFilter)
                    ->orderBy('date')->orderBy('time')->get();
            } elseif ($filter == '2') {
                $announcements = Announcement::whereBetween('date', [$startOfWeek, $endOfWeek])
                    ->where($locationFilter)
                    ->orderBy('date')->orderBy('time')->get();
            } else {
                $announcements = Announcement::whereMonth('date', $currentMonth)
                    ->whereYear('date', $currentYear)
                    ->where($locationFilter)
                    ->orderBy('date')->orderBy('time')->get();
            }

            // Handle back
            if ($inputs[3] === '0') {
                array_pop($inputs);
                $request->merge(['text' => implode('*', $inputs)]);
                return $this->menu($request);
            }
            if ($inputs[3] === '00') {
                return $this->menu(new Request(['phoneNumber' => $phone]));
            }

            $index = (int)$inputs[3] - 1;
            if (!isset($announcements[$index])) {
                return response('CON ' . ($lang === 'Ikinyarwanda' ? 'Ihitamo si ryo.' : 'Invalid selection.') . "\n0. Back\n00. Back to main menu");
            }

            $a = $announcements[$index];
            $dateFormatted = Carbon::parse($a->date)->format('d/m/Y');
            $timeFormatted = Carbon::parse($a->time)->format('h:i A');

            $msg = $a->title . ":\n" .
                $dateFormatted . ' at ' . $timeFormatted . "\n" .
                $a->location . "\n" .
                $a->details . "\n" .
                ($a->helpline ? ("Helpline: " . $a->helpline . "\n") : '') .
                "\n0. Back\n00. Back to main menu";

            return response('CON ' . $msg);
        }

        


        // 5. Report a Problem Flow----------------------------------------------------------------------------------------------------------------
        if ($step === 'report_problem') {
            switch (count($inputs)) {
                case 2:
                    return response("CON " . (
                        $lang === 'Ikinyarwanda'
                        ? "Hitamo ubwoko bw'ikibazo:\n1. ihohoterwa ryo mu rugo\n2. amakimbirane mu muryango\n3. ruswa\n4. kwirengagiza umwana\n5. Ikindi\n0. Subira inyuma\n00. Subira ku rubuga rw'ibanze"
                        : "Select report type:\n1. Domestic violence\n2. Family conflict\n3. Corruption\n4. Child neglect\n5. Other\n0. Back\n00. Back to main menu"
                    ));
                case 3:
                    return response("CON " . (
                        $lang === 'Ikinyarwanda'
                        ? "Biba ryari?\n1. Mu gitondo\n2. Ku manywa\n3. Nijoro\n4. Igihe cyose\n0. Subira inyuma\n00. Subira ku rubuga rw'ibanze"
                        : "When does it happen?\n1. Morning\n2. Afternoon\n3. Night\n4. Always\n0. Back\n00. Back to main menu"
                    ));
                case 4:
                    return response("CON " . (
                        $lang === 'Ikinyarwanda'
                        ? "Haba he? (nko inyuma y'urusengero):"
                        : "Where? (e.g. behind church):"
                    ));
                case 5:
                    return response("CON " . (
                        $lang === 'Ikinyarwanda'
                        ? "Sobanura ibiba:"
                        : "Describe what happens:"
                    ));
                case 6:
                    return response("CON " . (
                        $lang === 'Ikinyarwanda'
                        ? "Ushaka ko amazina yawe ajyamo?\n1. Yego\n2. Oya\n0. Subira inyuma\n00. Subira ku rubuga rw'ibanze"
                        : "Include your info?\n1. Yes\n2. No\n0. Back\n00. Back to main menu"
                    ));
                case 7:
                    $types = $lang === 'Ikinyarwanda'
                        ? ['1' => 'Ihohoterwa ryo mu rugo', '2' => 'Amakimbirane mu muryango', '3' => 'Ruswa', '4' => 'Kwirengagiza umwana', '5' => 'Ikindi']
                        : ['1' => 'Domestic violence', '2' => 'Family conflict', '3' => 'Corruption', '4' => 'Child neglect', '5' => 'Other'];
                    $times = $lang === 'Ikinyarwanda'
                        ? ['1' => 'Mu gitondo', '2' => 'Ku manywa', '3' => 'Nijoro', '4' => 'Igihe cyose']
                        : ['1' => 'Morning', '2' => 'Afternoon', '3' => 'Night', '4' => 'Always'];

                    $summary = ($lang === 'Ikinyarwanda'
                        ? "Emeza iki kibazo?\n"
                        : "Submit this report?\n"
                    );
                    $summary .= ($lang === 'Ikinyarwanda' ? "Ikibazo: " : "Problem: ") . ($types[$inputs[2]] ?? $types['5']) . "\n";
                    $summary .= ($lang === 'Ikinyarwanda' ? "Igihe: " : "Time: ") . ($times[$inputs[3]] ?? ($lang === 'Ikinyarwanda' ? $times['4'] : $times['4'])) . "\n";
                    $summary .= ($lang === 'Ikinyarwanda' ? "Aho byabereye: " : "Location: ") . $inputs[4] . "\n";
                    $summary .= ($lang === 'Ikinyarwanda' ? "Ibisobanuro: " : "Details: ") . $inputs[5] . "\n";
                    $summary .= ($lang === 'Ikinyarwanda' ? "Amazina yawe: " : "With Name: ") . ($inputs[6] == '1'
                        ? ($lang === 'Ikinyarwanda' ? 'Yego' : 'Yes')
                        : ($lang === 'Ikinyarwanda' ? 'Oya' : 'No')
                    ) . "\n\n";
                    $summary .= $lang === 'Ikinyarwanda'
                        ? "1. Emeza\n2. Hindura\n3. Sohoka"
                        : "1. Confirm\n2. Edit\n3. Cancel";
                    return response('CON ' . $summary);
                case 8:
                    if ($inputs[7] == '1') {
                        $problemTypes = $lang === 'Ikinyarwanda'
                            ? ['1' => 'Ihohoterwa ryo mu rugo', '2' => 'Amakimbirane mu muryango', '3' => 'Ruswa', '4' => 'Kwirengagiza umwana', '5' => 'Ikindi']
                            : ['1' => 'Domestic violence', '2' => 'Family conflict', '3' => 'Corruption', '4' => 'Child neglect', '5' => 'Other'];
                        $problemTimes = $lang === 'Ikinyarwanda'
                            ? ['1' => 'Mu gitondo', '2' => 'Ku manywa', '3' => 'Nijoro', '4' => 'Igihe cyose']
                            : ['1' => 'Morning', '2' => 'Afternoon', '3' => 'Night', '4' => 'Always'];

                        // Find the village leader for this resident's village
                        $villageLeader = \App\Models\Leader::where('level', 'village')
                            ->where('level_id', $resident->village_id)
                            ->first();

                        ProblemReport::create([
                            'id' => Str::uuid(),
                            'resident_id' => $resident->id,
                            'village_id' => $resident->village_id,
                            'problem_type' => $problemTypes[$inputs[2]] ?? $problemTypes['5'],
                            'time' => $problemTimes[$inputs[3]] ?? $problemTimes['4'],
                            'location' => $inputs[4],
                            'description' => $inputs[5],
                            'anonymous' => $inputs[6] == '2',
                            'status' => 'pending',
                            'current_level' => 'village',
                            'current_level_id' => $villageLeader ? $villageLeader->id : null,
                        ]);
                        return response('END ' . (
                            $lang === 'Ikinyarwanda'
                            ? 'Raporo yoherejwe. Umwirondoro wawe urinzwe.'
                            : 'Report submitted. Your identity is protected.'
                        ));
                    } elseif ($inputs[7] == '2') {
                        return $this->menu(new Request(['phoneNumber' => $phone, 'text' => '2']));
                    } else {
                        return response('END ' . (
                            $lang === 'Ikinyarwanda'
                            ? 'Raporo yasubitswe.'
                            : 'Report canceled.'
                        ));
                    }
            }
        }



        // 6. Send Idea/Suggestion ------------------------------------------------------------------------------------------------------------------------
        if ($step === 'send_idea') {
            switch (count($inputs)) {
                case 2:
                    return response("CON " . (
                        $lang === 'Ikinyarwanda'
                        ? "Andika igitekerezo cyawe (nko kubaka tanki y'amazi):"
                        : "Write your idea (e.g. build a water tank):"
                    ));
                case 3:
                    return response("CON " . (
                        $lang === 'Ikinyarwanda'
                        ? "Ushaka ko amazina yawe ajyamo?\n1. Yego\n2. Oya\n0. Subira inyuma\n00. Subira ku rubuga rw'ibanze"
                        : "Do you want to include your name?\n1. Yes\n2. No\n0. Back\n00. Back to main menu"
                    ));
                case 4:
                    $ideaText = $inputs[2];
                    $withName = $inputs[3] == '1';

                    $summary = (
                        $lang === 'Ikinyarwanda'
                        ? "Emeza iki gitekerezo?\n"
                        : "Submit this idea?\n"
                    );
                    $summary .= ($lang === 'Ikinyarwanda' ? "Igitekerezo: " : "Idea: ") . $ideaText . "\n";
                    $summary .= ($lang === 'Ikinyarwanda' ? "Amazina yawe: " : "With Name: ") . ($withName ? ($lang === 'Ikinyarwanda' ? 'Yego' : 'Yes') : ($lang === 'Ikinyarwanda' ? 'Oya' : 'No')) . "\n\n";
                    $summary .= $lang === 'Ikinyarwanda'
                        ? "1. Emeza\n2. Hindura\n3. Sohoka"
                        : "1. Confirm\n2. Edit\n3. Cancel";
                    return response("CON $summary");
                case 5:
                    if ($inputs[4] == '1') {
                        $ideaText = $inputs[2];
                        $anonymous = $inputs[3] == '2';

                        // Find the village leader for this resident's village
                        $villageLeader = \App\Models\Leader::where('level', 'village')
                            ->where('level_id', $resident->village_id)
                            ->first();

                        \App\Models\Idea::create([
                            'resident_id' => $resident->id,
                            'village_id' => $resident->village_id,
                            'idea' => $ideaText,
                            'anonymous' => $anonymous,
                            'status' => 'pending',
                            'current_level' => 'village',
                            'current_level_id' => $villageLeader ? $villageLeader->id : null,
                        ]);

                        return response("END " . (
                            $lang === 'Ikinyarwanda'
                            ? "Urakoze ku gitekerezo cyawe! Cyakiriwe."
                            : "Thank you for your idea! It has been submitted."
                        ));
                    } elseif ($inputs[4] == '2') {
                        return $this->menu(new Request(['phoneNumber' => $phone, 'text' => '3']));
                    } else {
                        return response("END " . (
                            $lang === 'Ikinyarwanda'
                            ? "Kohereza igitekerezo byasubitswe."
                            : "Idea submission cancelled."
                        ));
                    }
            }
        }

        // 7. My Profile ---------------------------------------------------------------------------------------
        if ($inputs[1] === '4') {
            return response("CON " . (
                $lang === 'Ikinyarwanda'
                ? "UMWIRONDORO WANJYE:\n" .
                    "Amazina: {$resident->full_name}\n" .
                    "Telefoni: {$resident->phone}\n" .
                    "Ururimi: {$resident->language}\n" .
                    "Aho utuye:\n" .
                    '- ' . ($resident->province?->province ?? '-') . "\n" .
                    '- ' . ($resident->district?->district ?? '-') . "\n" .
                    '- ' . ($resident->sector?->sector ?? '-') . "\n" .
                    '- ' . ($resident->cell?->cell ?? '-') . "\n" .
                    '- ' . ($resident->village?->village ?? '-') . "\n" .
                    "0. Subira inyuma\n00. Urubuga rw'ibanze"
                : "MY PROFILE:\n" .
                    "Name: {$resident->full_name}\n" .
                    "Phone: {$resident->phone}\n" .
                    "Language: {$resident->language}\n" .
                    "Location:\n" .
                    '- ' . ($resident->province?->province ?? '-') . "\n" .
                    '- ' . ($resident->district?->district ?? '-') . "\n" .
                    '- ' . ($resident->sector?->sector ?? '-') . "\n" .
                    '- ' . ($resident->cell?->cell ?? '-') . "\n" .
                    '- ' . ($resident->village?->village ?? '-') . "\n" .
                    "0. Back\n00. Main Menu"
            ));
        }


        // 8. Check Report Status -----------------------------------------------------------------------------
        if ($inputs[1] === '5') {
            // Page number
            $page = 1;
            if (isset($inputs[2]) && is_numeric($inputs[2])) {
                $page = (int)$inputs[2];
            }

            $perPage = 5;
            $skip = ($page - 1) * $perPage;

            // Get reports for this resident
            $reports = ProblemReport::where('resident_id', $resident->id)
                ->orderBy('created_at', 'desc')
                ->skip($skip)
                ->take($perPage + 1) // Fetch 1 extra to check for next page
                ->get();

            if (count($inputs) === 3 && is_numeric($inputs[2])) {
                // Step 2 – View report details
                $index = (int)$inputs[2] - 1;
                $fullList = ProblemReport::where('resident_id', $resident->id)
                    ->orderBy('created_at', 'desc')
                    ->get();

                if (!isset($fullList[$index])) {
                    return response("CON " . (
                        $lang === 'Ikinyarwanda'
                        ? "Ihitamo si ryo.\n0. Subira inyuma\n00. Urubuga rw'ibanze"
                        : "Invalid selection.\n0. Back\n00. Main Menu"
                    ));
                }

                $r = $fullList[$index];
                $dateTime = Carbon::parse($r->created_at)->format('d/m/Y \a\t h:i A');

                $msg = (
                    $lang === 'Ikinyarwanda'
                    ? "\xF0\x9F\x93\x84 Ibisobanuro bya raporo\n" .
                        "Ikibazo: {$r->problem_type}\n" .
                        "Imiterere: " . ucfirst($r->status) . "\n" .
                        "Urwego: " . ucfirst($r->current_level) . "\n" .
                        "Yatanzwe: $dateTime\n\n" .
                        "0. Subira inyuma\n00. Urubuga rw'ibanze"
                    : "\xF0\x9F\x93\x84 Report Details\n" .
                        "Problem: {$r->problem_type}\n" .
                        "Status: " . ucfirst($r->status) . "\n" .
                        "Level: " . ucfirst($r->current_level) . "\n" .
                        "Submitted: $dateTime\n\n" .
                        "0. Back\n00. Main Menu"
                );

                return response("CON $msg");
            }

            // Show list
            $msg = $lang === 'Ikinyarwanda'
                ? "Raporo zawe (Urupapuro $page):\n"
                : "Your Reports (Page $page):\n";

            $hasNext = false;
            if ($reports->count() > $perPage) {
                $hasNext = true;
                $reports = $reports->slice(0, $perPage);
            }

            if ($reports->isEmpty()) {
                $msg .= $lang === 'Ikinyarwanda'
                    ? "Nta raporo wabonye.\n"
                    : "No reports found.\n";
            } else {
                foreach ($reports as $i => $report) {
                    $msg .= ($i + 1) . '. ' . $report->problem_type . ' – ' . ucfirst($report->status) . "\n";
                }
            }

            $msg .= "\n";
            if ($page > 1) {
                $msg .= $lang === 'Ikinyarwanda' ? "p. Urupapuro rubanziriza\n" : "p. Previous Page\n";
            }
            if ($hasNext) {
                $msg .= $lang === 'Ikinyarwanda' ? "n. Urupapuro rukurikira\n" : "n. Next Page\n";
            }

            $msg .= $lang === 'Ikinyarwanda'
                ? "0. Subira inyuma\n00. Urubuga rw'ibanze"
                : "0. Back\n00. Main Menu";

            return response("CON $msg");
        }

        // 9. Handle Check Report Status Pagination -------------------------------
        if ($step === 'check_report_status_pagination') {
            $currentPage = 1;
            if (isset($inputs[3]) && is_numeric($inputs[3])) {
                $currentPage = (int)$inputs[3];
            }

            $next = $inputs[2] === 'n';
            $prev = $inputs[2] === 'p';

            $newPage = $next ? $currentPage + 1 : max(1, $currentPage - 1);

            return $this->menu(new Request([
                'phoneNumber' => $phone,
                'text' => "5*$newPage"
            ]));
        }



        // 10. Exit ---------------------------------------------------------------------------------------
        if ($step === 'exit') {
            return response("END " . ($lang === 'Ikinyarwanda'
                ? "Urakoze gukoresha Digital Communication Platform.\nMurabeho!"
                : "Thank you for using the Digital Communication Platform.\nGoodbye!")
            );

        }






         


        // Fallback
        return response('END Invalid navigation.');
    }

    
}
