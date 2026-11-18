<div class="fixed top-0 left-0 w-52 h-screen bg-black text-white flex flex-col">
    {{-- Brand --}}
    <div class="px-5 py-5">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white">
            Absen Sek
        </a>
    </div>

    {{-- Navigation Tabs --}}
    <nav class="flex flex-col gap-1 px-3 py-1 flex-1">
        <a href="{{ url('/') }}"
           class="flex min-h-11 items-center px-3 py-2 rounded text-sm {{ request()->routeIs('attendances.recap') ? 'text-gray-400' : 'bg-white text-black font-semibold' }}">
            Mata Kuliah
        </a>

        <a href="{{ route('attendances.recap') }}"
           class="flex min-h-11 items-center px-3 py-2 rounded text-sm {{ request()->routeIs('attendances.recap') ? 'bg-white text-black font-semibold' : 'text-gray-400' }}">
            Rekap Kehadiran
        </a>
    </nav>
</div>
