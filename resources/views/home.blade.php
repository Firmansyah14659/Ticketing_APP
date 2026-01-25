<x-app-layout>
    <div class="hero bg-blue-900 overflow-hidden" style="min-height: 400px;">
        <div class="hero-content text-center text-white">
            <div class="max-w-4xl">
                <h1 class="text-5xl font-bold">Hi, Amankan Tiketmu yuk.</h1>
                <p class="py-6">
                    BengTix: Beli tiket, auto asik.
                </p>
            </div>
        </div>
    </div>

    <section class="max-w-7xl mx-auto py-12 px-6">
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <h2 class="text-2xl font-black uppercase italic">Event</h2>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('home') }}">
                    <x-user.category-pill label="Semua" :active="!request('kategori')" />
                </a>
                @foreach($categories as $kategori)
                <a href="{{ route('home', ['kategori' => $kategori->id]) }}">
                    <x-user.category-pill :label="$kategori->nama" :active="request('kategori') == $kategori->id" />
                </a>
                @endforeach
            </div>
        </div>

        @if($events->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($events as $event)
                <x-user.event-card 
                    :title="$event->judul" 
                    :date="$event->tanggal_waktu" 
                    :location="$event->lokasi"
                    :price="$event->tikets_min_harga" 
                    :image="$event->gambar"
                    :href="route('events.show', $event)"
                />
                @endforeach
            </div>
        @else
            <div class="text-center py-20">
                <p class="text-gray-500 text-lg">Belum ada event di kategori ini.</p>
            </div>
        @endif
    </section>
</x-app-layout>
