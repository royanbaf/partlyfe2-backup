<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

<<<<<<< HEAD
    <title>{{ config('app.name', 'PartLyfe') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#fafafa] font-sans antialiased text-gray-900 min-h-screen flex items-center justify-center p-4 sm:p-6">
    
    {{-- 🚀 KUNCI UTAMA: Slot ini akan memuat card split-screen milikmu secara adil di tengah layar --}}
    {{ $slot }}

</body>
=======
        <title>{{ config('app.name', 'PartLyfe') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #fafafa;
            }
        </style>
    </head>
    <body class="text-gray-900 antialiased bg-[#fafafa]">
        <div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6">
            {{ $slot }}
        </div>
    </body>
>>>>>>> e2f5c52ec8743a1df54e6164331f2b68b131a208
</html>