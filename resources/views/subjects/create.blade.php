<x-app-layout>

    {{-- Breadcrumb --}}
    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('subjects.index') }}">Mata Kuliah</a>
        <span class="mx-1">/</span>
        <span class="text-gray-900 font-medium">Tambah Kelas Baru</span>
    </div>

    {{-- Form Tambah Kelas --}}
    <x-card class="max-w-xl">
        <x-card-header title="Form Tambah Mata Kuliah" />

        <form action="{{ route('subjects.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label class="form-label-block">Nama Mata Kuliah</label>
                <input type="text"
                       name="nama_mata_kuliah"
                       value="{{ old('nama_mata_kuliah') }}"
                       placeholder="Contoh: Pemrograman Web"
                       class="form-input" required>
            </div>

            <div>
                <label class="form-label-block">Nama Kelas</label>
                <input type="text"
                       name="nama_kelas"
                       value="{{ old('nama_kelas') }}"
                       placeholder="Contoh: TI-2A"
                       class="form-input" required>
            </div>

            <div>
                <label class="form-label-block">Dosen Pengampu</label>
                <input type="text"
                       name="dosen"
                       value="{{ old('dosen') }}"
                       placeholder="Contoh: Dr. Budi Santoso"
                       class="form-input" required>
            </div>

            <div class="flex gap-2 pt-2 border-t border-gray-100">
                <button type="submit" class="btn-primary px-5">
                    Simpan Kelas
                </button>
                <a href="{{ route('subjects.index') }}" class="btn-secondary px-5 text-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </x-card>

</x-app-layout>
