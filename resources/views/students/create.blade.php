<x-app-layout>

    {{-- Breadcrumb --}}
    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('subjects.index') }}">Mata Kuliah</a>
        <span class="mx-1">/</span>
        <a href="{{ route('subjects.show', $subject->id) }}">{{ $subject->nama_mata_kuliah }}</a>
        <span class="mx-1">/</span>
        <span class="text-gray-900 font-medium">Tambah Mahasiswa</span>
    </div>

    {{-- Form Tambah Mahasiswa --}}
    <x-card class="max-w-xl">
        <x-card-header title="Tambah Mahasiswa — {{ $subject->nama_mata_kuliah }} ({{ $subject->nama_kelas }})" />

        <form action="{{ route('students.store', $subject->id) }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label class="form-label-block">Nomor Induk Mahasiswa (NIM)</label>
                <input type="text"
                       name="nim"
                       value="{{ old('nim') }}"
                       placeholder="Contoh: 2301010001"
                       class="form-input" required>
            </div>

            <div>
                <label class="form-label-block">Nama Lengkap Mahasiswa</label>
                <input type="text"
                       name="nama"
                       value="{{ old('nama') }}"
                       placeholder="Contoh: Ahmad Fauzi"
                       class="form-input" required>
            </div>

            <div class="flex gap-2 pt-2 border-t border-gray-100">
                <button type="submit" class="btn-primary px-5">
                    Simpan Mahasiswa
                </button>
                <a href="{{ route('subjects.show', $subject->id) }}" class="btn-secondary px-5 text-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </x-card>

</x-app-layout>
