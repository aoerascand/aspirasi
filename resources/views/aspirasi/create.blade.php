<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kirim Aspirasi Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                
                <!-- Pesan Sukses -->
                @if(session('success'))
                    <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="mb-8">
                    <h3 class="text-lg font-bold">Halo, {{ Auth::user()->name }}!</h3>
                    <p class="text-sm text-gray-600">Silakan sampaikan aspirasi, kritik, atau saranmu untuk sekolah.</p>
                    <div class="mt-2 text-xs text-blue-600 font-semibold uppercase">
                        {{ Auth::user()->kelas }} | {{ Auth::user()->jurusan }}
                    </div>
                </div>

                <form action="{{ route('aspirasi.store') }}" method="POST">
                    @csrf
                    <!-- Judul -->
                    <div class="mb-4">
                        <label for="judul" class="block text-gray-700 text-sm font-bold mb-2">Subjek/Judul Aspirasi</label>
                        <input type="text" name="judul" id="judul" 
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" 
                            placeholder="Contoh: Fasilitas Kelas, Saran Kantin, dll" required>
                    </div>

                    <!-- Isi Pesan -->
                    <div class="mb-6">
                        <label for="pesan" class="block text-gray-700 text-sm font-bold mb-2">Isi Aspirasi</label>
                        <textarea name="pesan" id="pesan" rows="6" 
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200" 
                            placeholder="Tuliskan aspirasimu secara detail di sini..." required></textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="bg-[#0077b6] hover:bg-[#005f91] text-white font-bold py-2 px-8 rounded-md transition duration-300 shadow-md">
                            Kirim Sekarang
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>