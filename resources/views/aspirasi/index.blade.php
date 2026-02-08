<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Aspirasi Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="p-3">Nama Siswa</th>
                            <th class="p-3">Kelas & Jurusan</th>
                            <th class="p-3">Judul Aspirasi</th>
                            <th class="p-3">Isi</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($aspirasis as $item)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $item->user->name }}</td>
                            <td class="p-3">
                                <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
                                    {{ $item->user->kelas }} - {{ $item->user->jurusan }}
                                </span>
                            </td>
                            <td class="p-3 font-semibold">{{ $item->judul }}</td>
                            <td class="p-3 text-sm text-gray-600">{{ $item->pesan }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-white text-xs {{ $item->status == 'pending' ? 'bg-yellow-500' : 'bg-green-500' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>