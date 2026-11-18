<x-app-layout>

    {{-- Header Dashboard --}}
    <div class="flex flex-col gap-3 mb-6 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Daftar Mata Kuliah</h1>
        </div>
        <a href="{{ route('subjects.create') }}" class="btn-primary">
            + Tambah Kelas
        </a>
    </div>

    {{-- Tabel Semua Kelas --}}
    <x-card>
        <x-card-header class="flex items-center justify-between">
            <span class="text-sm font-semibold">Semua Kelas</span>
            <span class="text-xs text-gray-300">{{ $subjects->count() }} kelas</span>
        </x-card-header>

        @if($subjects->isEmpty())
            <div class="p-8 text-center text-gray-400 text-sm">
                Belum ada data mata kuliah. Silakan klik tombol Tambah Kelas di atas.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 border-b border-gray-200">
                            <th class="text-left px-4 py-2.5 w-12">#</th>
                            <th class="text-left px-4 py-2.5">Mata Kuliah</th>
                            <th class="text-left px-4 py-2.5 w-24">Kelas</th>
                            <th class="text-left px-4 py-2.5">Dosen Pengampu</th>
                            <th class="text-center px-4 py-2.5 w-24">Mahasiswa</th>
                            <th class="text-center px-4 py-2.5 w-24">Pertemuan</th>
                            <th class="text-center px-4 py-2.5 w-48">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subjects as $i => $subject)
                            <tr class="border-b border-gray-100">
                                <td class="px-4 py-3 text-gray-400 text-xs">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-900">{{ $subject->nama_mata_kuliah }}</td>
                                <td class="px-4 py-3">
                                    <x-badge>{{ $subject->nama_kelas }}</x-badge>
                                </td>
                                <td class="px-4 py-3 text-gray-700 text-xs">{{ $subject->dosen }}</td>
                                <td class="px-4 py-3 text-center text-xs text-gray-700">
                                    {{ $subject->students_count }} orang
                                </td>
                                <td class="px-4 py-3 text-center text-xs text-gray-700">
                                    {{ $subject->meetings_count }} kali
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('subjects.show', $subject->id) }}" class="btn-action-sm">
                                            Kelola &rarr;
                                        </a>
                                        <a href="{{ route('subjects.edit', $subject->id) }}" class="btn-secondary text-xs px-2.5 py-1.5">
                                            Ubah
                                        </a>
                                        <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas {{ $subject->nama_mata_kuliah }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-text-action text-red-600 px-2 py-1.5">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-card>

</x-app-layout>
