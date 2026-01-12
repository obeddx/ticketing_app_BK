<x-layouts.app>


<div class="max-w-6xl mx-auto px-4 py-10">

    {{-- Gambar Event --}}
    <div class="mb-8">
        <img
            src="{{ asset('storage/' . $event->gambar) }}"
            alt="{{ $event->judul }}"
            class="w-full h-[400px] object-cover rounded-xl shadow"
        >
    </div>

    {{-- Judul --}}
    <h1 class="text-3xl font-bold text-gray-800 mb-4">
        {{ $event->judul }}
    </h1>

    {{-- Info --}}
    <div class="flex flex-wrap gap-6 text-gray-600 mb-6">
        <div>
            📅 {{ \Carbon\Carbon::parse($event->tanggal_waktu)->translatedFormat('d F Y, H:i') }}
        </div>
        <div>
            📍 {{ $event->lokasi }}
        </div>
        <div>
            💰 Mulai dari <span class="font-semibold text-purple-600">
                Rp {{ number_format($event->tikets_min_harga, 0, ',', '.') }}
            </span>
        </div>
    </div>

    {{-- Deskripsi --}}
    <div class="prose max-w-none mb-10">
        {!! nl2br(e($event->deskripsi)) !!}
    </div>

    {{-- Tombol --}}
    <div class="flex gap-4">
        <a href="{{ route('home') }}"
           class="px-6 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
            ← Kembali
        </a>

        <a href="#"
           class="px-6 py-2 rounded-lg bg-purple-600 text-white hover:bg-purple-700">
            Beli Tiket
        </a>
    </div>

</div>
</x-layouts.app>
