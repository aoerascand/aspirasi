<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - SMKN 64</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-50 relative overflow-hidden">
            
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#161E54] opacity-5 rounded-full"></div>
            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-[#F16D34] opacity-5 rounded-full"></div>

            <div class="relative z-10">
                <a href="/" class="flex flex-col items-center group">
                    <div class="w-20 h-20 bg-[#161E54] rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                        <span class="text-white font-bold text-3xl">64</span>
                    </div>
                    <span class="mt-4 text-[#161E54] font-black uppercase tracking-widest text-xl">SMKN 64 Jakarta</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-[0_10px_25px_-5px_rgba(0,0,0,0.1)] overflow-hidden sm:rounded-xl border-t-4 border-[#F16D34] relative z-10">
                {{ $slot }}
            </div>

            <div class="mt-8 text-center relative z-10">
                <p class="text-xs text-gray-400 uppercase tracking-widest">
                    &copy; {{ date('Y') }} Kotak Aspirasi Digital - SMKN 64 Jakarta
                </p>
            </div>
        </div>
    </body>
</html>