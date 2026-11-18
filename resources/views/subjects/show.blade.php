<x-app-layout>

    {{-- Breadcrumb --}}
    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('subjects.index') }}">Mata Kuliah</a>
        <span class="mx-1">/</span>
        <span class="text-gray-900 font-medium">{{ $subject->nama_mata_kuliah }} ({{ $subject->nama_kelas }})</span>
    </div>

    {{-- Page Header --}}
    <div class="flex flex-col gap-3 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">{{ $subject->nama_mata_kuliah }}</h1>
            <p class="text-xs text-gray-500 mt-1">Kelas {{ $subject->nama_kelas }} &bull; Dosen: {{ $subject->dosen }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('students.create', $subject->id) }}" class="btn-secondary text-xs">
                + Tambah Mahasiswa
            </a>
            <a href="{{ route('meetings.create', $subject->id) }}" class="btn-primary text-xs">
                + Tambah Pertemuan
            </a>
        </div>
    </div>

    {{-- Info Ringkas Kelas --}}
    <x-card class="mb-6">
        <div class="p-4 grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-gray-500 text-xs mb-0.5">Mata Kuliah</p>
                <p class="font-semibold text-gray-900">{{ $subject->nama_mata_kuliah }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-xs mb-0.5">Kelas</p>
                <p class="font-semibold text-gray-900">{{ $subject->nama_kelas }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-xs mb-0.5">Dosen Pengampu</p>
                <p class="font-semibold text-gray-900">{{ $subject->dosen }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-xs mb-0.5">Total Mahasiswa</p>
                <p class="font-semibold text-gray-900">{{ $students->count() }} orang</p>
            </div>
        </div>
    </x-card>

    <div class="space-y-6">

        {{-- Tabel Pertemuan Kelas --}}
        <x-card>
            <x-card-header class="flex items-center justify-between">
                <span class="text-sm font-semibold">Daftar Pertemuan Kelas</span>
                <span class="text-xs text-gray-300">{{ $meetings->count() }} pertemuan</span>
            </x-card-header>

            @if($meetings->isEmpty())
                <div class="p-8 text-center text-gray-500 text-sm">
                    Belum ada pertemuan yang dibuat untuk kelas ini.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px] text-sm">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 border-b border-gray-200">
                                <th class="text-left px-4 py-2.5 w-28">Pertemuan</th>
                                <th class="text-left px-4 py-2.5">Topik Bahasan</th>
                                <th class="text-left px-4 py-2.5 w-36">Tanggal</th>
                                <th class="text-center px-4 py-2.5 w-36">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($meetings as $meeting)
                                <tr class="border-b border-gray-100">
                                    <td class="px-4 py-3 font-semibold text-gray-900">
                                        Ke-{{ $meeting->pertemuan_ke }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-800">
                                        {{ $meeting->topik }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-600 text-xs">
                                        {{ \Illuminate\Support\Carbon::parse($meeting->tanggal)->format('d M Y') }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <a href="{{ route('meetings.show', $meeting->id) }}" class="btn-action-sm">
                                            Isi Absensi &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>

        {{-- Tabel Mahasiswa Kelas --}}
        <x-card>
            <x-card-header class="flex items-center justify-between">
                <span class="text-sm font-semibold">Daftar Mahasiswa Terdaftar</span>
                <span class="text-xs text-gray-300">{{ $students->count() }} mahasiswa</span>
            </x-card-header>

            @if($students->isEmpty())
                <div class="p-8 text-center text-gray-400 text-sm">
                    Belum ada mahasiswa yang terdaftar di kelas ini.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[500px] text-sm">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 border-b border-gray-200">
                                <th class="text-left px-4 py-2.5 w-12">#</th>
                                <th class="text-left px-4 py-2.5 w-40">NIM</th>
                                <th class="text-left px-4 py-2.5">Nama Mahasiswa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $index => $student)
                                <tr class="border-b border-gray-100">
                                    <td class="px-4 py-3 text-gray-400 text-xs">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 text-gray-600 text-xs font-mono">{{ $student->nim }}</td>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $student->nama }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>

    </div>

</x-app-layout>
