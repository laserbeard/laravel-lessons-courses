<!doctype html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ config('app.name') }}</title>
    @vite('resources/css/app.css')
</head>

<body class="flex h-screen flex-col">

    <x-header />

    <main class="flex-grow">

        {{ $slot }}

    </main>

    <x-footer />

</body>

</html>
