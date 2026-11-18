<x-app-layout>

    {{-- Page Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight">Rekap Kehadiran Mahasiswa</h1>
    </div>

    {{-- Ringkasan Status Global --}}
    <x-card class="mb-6">
        <x-card-header title="Total Akumulasi Status Kehadiran" />
        <div class="grid grid-cols-2 sm:grid-cols-4 divide-x divide-y sm:divide-y-0 divide-gray-100">
            <x-stat-box label="Total Hadir" :count="$totalHadir" />
            <x-stat-box label="Total Izin" :count="$totalIzin" />
            <x-stat-box label="Total Sakit" :count="$totalSakit" />
            <x-stat-box label="Total Alpa" :count="$totalAlpa" />
        </div>
    </x-card>

    {{-- Tabel Rekap Menyeluruh --}}
    <x-card>
        <x-card-header class="flex items-center justify-between">
            <span class="text-sm font-semibold">Daftar Kehadiran Seluruh Mahasiswa</span>
            <span class="text-xs text-gray-300">{{ $students->count() }} mahasiswa</span>
        </x-card-header>

        @if($students->isEmpty())
            <div class="p-8 text-center text-gray-500 text-sm">
                Belum ada data mahasiswa untuk direkap.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 border-b border-gray-200">
                            <th class="text-left px-4 py-2.5 w-10">#</th>
                            <th class="text-left px-4 py-2.5 w-28">NIM</th>
                            <th class="text-left px-4 py-2.5">Nama Mahasiswa</th>
                            <th class="text-left px-4 py-2.5">Mata Kuliah / Kelas</th>
                            <th class="text-center px-3 py-2.5 w-16">Hadir</th>
                            <th class="text-center px-3 py-2.5 w-16">Izin</th>
                            <th class="text-center px-3 py-2.5 w-16">Sakit</th>
                            <th class="text-center px-3 py-2.5 w-16">Alpa</th>
                            <th class="text-center px-4 py-2.5 w-24">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $student)
                            <tr class="border-b border-gray-100">
                                <td class="px-4 py-3 text-gray-400 text-xs">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 text-gray-600 text-xs font-mono">{{ $student->nim }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $student->nama }}</td>
                                <td class="px-4 py-3 text-gray-600 text-xs">
                                    {{ $student->subject->nama_mata_kuliah ?? '-' }}
                                    @if($student->subject)
                                        <span class="text-gray-400">({{ $student->subject->nama_kelas }})</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-center text-gray-800">{{ $student->hadir }}</td>
                                <td class="px-3 py-3 text-center text-gray-800">{{ $student->izin }}</td>
                                <td class="px-3 py-3 text-center text-gray-800">{{ $student->sakit }}</td>
                                <td class="px-3 py-3 text-center text-gray-800">{{ $student->alpa }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold bg-gray-100 text-gray-800">
                                        {{ $student->persentase }}%
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="border-t border-gray-200 p-4 text-xs text-gray-500">
                Catatan: Persentase kehadiran dihitung berdasarkan rumus: (Jumlah Hadir / Total Pertemuan Kelas) &times; 100%. Izin dan sakit tidak dihitung sebagai hadir.
            </p>
        @endif
    </x-card>

</x-app-layout>
