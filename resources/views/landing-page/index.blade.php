<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kotak Aspirasi Digital - SMKN 64</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans">

    <!-- NAVBAR -->
    <nav class="bg-[#161E54] text-white px-6 py-3 flex justify-between items-center shadow-md border-b-4 border-[#F16D34]">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-inner">
                <span class="text-[#161E54] font-bold">64</span>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">SMKN 64 Jakarta</span>
        </div>
        
        <div class="hidden md:flex space-x-6 text-sm font-medium items-center">
            <a href="/" class="hover:text-[#F16D34] transition">🏠 Home</a>

            <a href="https://smkn64-jkt.sch.id/"
            target="_blank"
            rel="noopener noreferrer"
            class="hover:text-[#F16D34] transition">
            Website 64
            </a>

            <!-- <i class="fas fa-search cursor-pointer hover:text-[#F16D34]"></i> -->
        </div>


        <div class="flex space-x-4 items-center">
            @if (Route::has('login'))
                @auth
                    <!-- Link Dinamis Berdasarkan Role -->
                    @if(Auth::user()->role == 'siswa')
                        <a href="{{ route('aspirasi.create') }}" class="text-sm font-semibold bg-[#F16D34] hover:bg-[#d65a29] px-4 py-1.5 rounded transition text-white shadow-md">Dashboard Siswa</a>
                    @else
                        <a href="{{ route('aspirasi.index') }}" class="text-sm font-semibold bg-[#F16D34] hover:bg-[#d65a29] px-4 py-1.5 rounded transition text-white shadow-md">Dashboard Staff</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold border border-white px-4 py-1 rounded hover:bg-white hover:text-[#161E54] transition">Login</a>
                @endauth
            @endif
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="max-w-5xl mx-auto mt-24 px-6 text-center min-h-[50vh]">
        <div class="border-t-2 border-gray-200 pt-12">
            <h1 class="text-3xl font-bold text-[#161E54] mb-6">Kotak Aspirasi Digital</h1>
            <p class="text-gray-700 text-xl leading-relaxed mb-12 max-w-4xl mx-auto">
                Silakan bagi para pengunjung web kami untuk memberikan kritik atau saran yang membangun bagi perbaikan dan peningkatan layanan pendidikan dan pembelajaran yang dilaksanakan di <span class="text-[#161E54] font-bold">SMKN 64 JAKARTA</span>. Terima kasih dan apresiasi dari kami karena telah berkenan berpartisipasi.
            </p>
            
            <hr class="border-gray-200 mb-12 w-1/4 mx-auto">

            <!-- Tombol Klik Disini -->
            @auth
                <a href="{{ route('aspirasi.create') }}" 
                   class="inline-block bg-[#F16D34] hover:bg-[#d65a29] text-white font-bold py-4 px-24 md:px-32 rounded-md transition duration-300 shadow-lg transform hover:scale-105 active:scale-95">
                    Klik Disini
                </a>
            @else
                <a href="{{ route('register') }}" 
                   class="inline-block bg-[#F16D34] hover:bg-[#d65a29] text-white font-bold py-4 px-24 md:px-32 rounded-md transition duration-300 shadow-lg transform hover:scale-105 active:scale-95">
                    Klik Disini
                </a>
            @endauth
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="mt-40 bg-[#161E54] text-white py-16 px-10 relative overflow-hidden">
        <!-- Aksen Dekoratif -->
        <div class="absolute top-0 left-0 w-full h-1 bg-[#F16D34]"></div>
        <div class="absolute inset-0 opacity-5 pointer-events-none" 
             style="background-image: repeating-linear-gradient(45deg, #F16D34 0, #F16D34 1px, transparent 0, transparent 10%); background-size: 30px 30px;">
        </div>

        <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center md:items-start space-y-10 md:space-y-0 md:space-x-16 relative z-10">
            <!-- Logo Placeholder -->
            <div class="w-32 h-32 bg-white rounded-lg flex items-center justify-center shadow-lg transform -rotate-3">
                <span class="text-[#161E54] font-black text-xl">LOGO 64</span>
            </div>
            
            <div class="text-center md:text-left">
                <p class="text-xs text-[#F16D34] mb-4 tracking-[0.2em] font-bold uppercase">Dikelola Oleh Murid RPL SMKN 64</p>
                <h3 class="text-2xl font-bold border-b-4 border-[#F16D34] inline-block mb-6 pb-1">Kontak Kami</h3>
                <p class="font-bold text-lg mb-2 text-white">SMKN 64 JAKARTA</p>
                <p class="text-gray-300 leading-relaxed max-w-md italic">
                   Jl. Mpo Nori RT 09 RW 03
Kel. Bambu Apus, Kec. Cipayung, Kota Jakarta Timur 
DKI Jakarta
                </p>
            </div>
        </div>
        
        <div class="max-w-6xl mx-auto mt-12 pt-8 border-t border-gray-700 text-center text-sm text-gray-400">
            &copy; 2026 SMKN 64 Jakarta. All Rights Reserved.
        </div>
    </footer>

</body>
</html>