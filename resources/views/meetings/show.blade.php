<x-app-layout>

    {{-- Breadcrumb --}}
    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('subjects.index') }}">Mata Kuliah</a>
        <span class="mx-1">/</span>
        <a href="{{ route('subjects.show', $subject->id) }}">{{ $subject->nama_mata_kuliah }}</a>
        <span class="mx-1">/</span>
        <span class="text-gray-900 font-medium">Pertemuan {{ $meeting->pertemuan_ke }}</span>
    </div>

    {{-- Info Pertemuan --}}
    <x-card class="mb-6">
        <x-card-header title="Informasi Pertemuan" />
        <div class="p-4 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-gray-500 text-xs mb-0.5">Mata Kuliah / Kelas</p>
                <p class="font-semibold text-gray-900">{{ $subject->nama_mata_kuliah }} ({{ $subject->nama_kelas }})</p>
            </div>
            <div>
                <p class="text-gray-500 text-xs mb-0.5">Pertemuan ke-</p>
                <p class="font-semibold text-gray-900">{{ $meeting->pertemuan_ke }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-xs mb-0.5">Topik Bahasan</p>
                <p class="font-semibold text-gray-900">{{ $meeting->topik }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-xs mb-0.5">Tanggal</p>
                <p class="font-semibold text-gray-900">
                    {{ \Illuminate\Support\Carbon::parse($meeting->tanggal)->format('d M Y') }}
                </p>
            </div>
        </div>
    </x-card>

    {{-- Lembar Input Absensi --}}
    <x-card>
        <x-card-header class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <span class="text-sm font-semibold">Lembar Input Absensi Mahasiswa</span>
            <span class="text-xs text-gray-300">{{ $students->count() }} mahasiswa terdaftar</span>
        </x-card-header>

        {{-- Status Counters --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 divide-x divide-y sm:divide-y-0 divide-gray-100 border-b border-gray-200">
            <x-stat-box label="Hadir" :count="$totalHadir" />
            <x-stat-box label="Izin" :count="$totalIzin" />
            <x-stat-box label="Sakit" :count="$totalSakit" />
            <x-stat-box label="Alpa" :count="$totalAlpa" />
        </div>

        @if($students->isEmpty())
            <div class="p-8 text-center text-gray-500 text-sm">
                Belum ada mahasiswa yang terdaftar di kelas ini.
            </div>
        @else
            <form action="{{ route('attendances.store', $meeting->id) }}" method="POST">
                @csrf

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px] text-sm">
                        <thead>
                            <tr class="bg-gray-100 text-gray-600 border-b border-gray-200">
                                <th class="text-left px-4 py-2.5 w-12">#</th>
                                <th class="text-left px-4 py-2.5 w-32">NIM</th>
                                <th class="text-left px-4 py-2.5">Nama Mahasiswa</th>
                                <th class="text-left px-4 py-2.5 w-48">Status Kehadiran</th>
                                <th class="text-left px-4 py-2.5">Catatan Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $index => $student)
                                <tr class="border-b border-gray-100">
                                    <td class="px-4 py-3 text-gray-400">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 text-gray-600 text-xs font-mono">{{ $student->nim }}</td>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $student->nama }}</td>
                                    <td class="px-4 py-3">
                                        <select name="status[{{ $student->id }}]"
                                            aria-label="Status kehadiran {{ $student->nama }}"
                                            class="form-input min-h-11">
                                            <option value="">-- Pilih Status --</option>
                                            <option value="hadir" @selected($student->status === 'hadir')>Hadir</option>
                                            <option value="izin" @selected($student->status === 'izin')>Izin</option>
                                            <option value="sakit" @selected($student->status === 'sakit')>Sakit</option>
                                            <option value="alpa" @selected($student->status === 'alpa')>Alpa</option>
                                        </select>
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="text"
                                            name="keterangan[{{ $student->id }}]"
                                            value="{{ $student->keterangan }}"
                                            aria-label="Keterangan {{ $student->nama }}"
                                            placeholder="Keterangan (opsional)"
                                            class="form-input min-h-11">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-gray-200 flex justify-end">
                    <button type="submit" class="btn-primary min-h-11 px-6">
                        Simpan Absensi
                    </button>
                </div>
            </form>
        @endif
    </x-card>

</x-app-layout>
