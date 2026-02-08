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
    <body class="font-sans antialiased bg-gray-50">
        <div class="min-h-screen">
        
            <div class="shadow-sm border-b-2 border-[#F16D34]">
                @include('layouts.navigation')
            </div>

           
            @isset($header)
                <header class="bg-white shadow-sm">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex items-center space-x-4">
                       
                        <div class="w-1.5 h-8 bg-[#F16D34] rounded-full"></div>
                        <div class="text-[#161E54]">
                            {{ $header }}
                        </div>
                    </div>
                </header>
            @endisset


            <main class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                 
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-[#161E54]">
                        <div class="p-6 text-gray-900">
                            {{ $slot }}
                        </div>
                    </div>
                </div>
            </main>

       
            <footer class="py-6 text-center text-sm text-gray-500">
                <p>&copy; {{ date('Y') }} <span class="text-[#161E54] font-bold">SMKN 64 Jakarta</span> | Kotak Aspirasi Digital</p>
            </footer>
        </div>
    </body>
</html>