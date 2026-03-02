<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', '3SPORTAL') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-primary-50 to-primary-100 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center w-full">
                <img src="/images/3sgrupENiyilogo.png" alt="3S Grup Logo" style="width: 320px; height: auto;"
                    class="object-contain hover:opacity-90 transition-opacity">
            </a>
        </div>

        <div class="card p-8">
            {{ $slot }}
        </div>
    </div>
</body>

</html>