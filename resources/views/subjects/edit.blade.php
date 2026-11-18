<x-app-layout>

    {{-- Breadcrumb --}}
    <div class="mb-4 text-sm text-gray-500">
        <a href="{{ route('subjects.index') }}">Mata Kuliah</a>
        <span class="mx-1">/</span>
        <span class="text-gray-900 font-medium">Ubah Kelas — {{ $subject->nama_mata_kuliah }}</span>
    </div>

    {{-- Form Edit Kelas --}}
    <x-card class="max-w-xl">
        <x-card-header title="Form Ubah Mata Kuliah" />

        <form action="{{ route('subjects.update', $subject->id) }}" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="form-label-block">Nama Mata Kuliah</label>
                <input type="text"
                       name="nama_mata_kuliah"
                       value="{{ old('nama_mata_kuliah', $subject->nama_mata_kuliah) }}"
                       class="form-input" required>
            </div>

            <div>
                <label class="form-label-block">Nama Kelas</label>
                <input type="text"
                       name="nama_kelas"
                       value="{{ old('nama_kelas', $subject->nama_kelas) }}"
                       class="form-input" required>
            </div>

            <div>
                <label class="form-label-block">Dosen Pengampu</label>
                <input type="text"
                       name="dosen"
                       value="{{ old('dosen', $subject->dosen) }}"
                       class="form-input" required>
            </div>

            <div class="flex gap-2 pt-2 border-t border-gray-100">
                <button type="submit" class="btn-primary px-5">
                    Simpan Perubahan
                </button>
                <a href="{{ route('subjects.index') }}" class="btn-secondary px-5 text-gray-600">
                    Batal
                </a>
            </div>
        </form>
    </x-card>

</x-app-layout>
