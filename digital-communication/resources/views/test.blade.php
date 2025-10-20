<!DOCTYPE html>
<html>
<head>
    <title>Test</title>
</head>
<body>
    <h1>Test Blade Template</h1>
    <p>Current time: {{ now() }}</p>
    <p>App name: {{ config('app.name') }}</p>
    <p>Simple variable: {{ 'Hello World' }}</p>
</body>
</html> 