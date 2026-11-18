<x-app-layout>

    {{-- Breadcrumb --}}
    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('subjects.index') }}">Mata Kuliah</a>
        <span class="mx-1">/</span>
        <a href="{{ route('subjects.show', $subject->id) }}">{{ $subject->nama_mata_kuliah }}</a>
        <span class="mx-1">/</span>
        <span class="text-gray-900 font-medium">Tambah Pertemuan</span>
    </div>

    {{-- Form Tambah Pertemuan --}}
    <x-card class="max-w-xl">
        <x-card-header title="Form Tambah Pertemuan — {{ $subject->nama_mata_kuliah }} ({{ $subject->nama_kelas }})" />

        <form action="{{ route('meetings.store', $subject->id) }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label-block">Pertemuan ke-</label>
                    <input type="number"
                           name="pertemuan_ke"
                           value="{{ old('pertemuan_ke', $nextMeeting) }}"
                           placeholder="Contoh: 1"
                           class="form-input" required>
                </div>

                <div>
                    <label class="form-label-block">Tanggal Pertemuan</label>
                    <input type="date"
                           name="tanggal"
                           value="{{ old('tanggal', date('Y-m-d')) }}"
                           class="form-input" required>
                </div>
            </div>

            <div>
                <label class="form-label-block">Topik Bahasan</label>
                <input type="text"
                       name="topik"
                       value="{{ old('topik') }}"
                       placeholder="Contoh: Pengantar Basis Data dan Relasi"
                       class="form-input" required>
            </div>

            <div class="flex gap-2 pt-2 border-t border-gray-100">
                <button type="submit" class="btn-primary px-5">
                    Simpan Pertemuan
                </button>
                <a href="{{ route('subjects.show', $subject->id) }}" class="btn-secondary px-5 text-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </x-card>

</x-app-layout>
