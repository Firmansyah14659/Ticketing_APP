<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Beli Tiket') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="md:flex gap-8">
                        <!-- Event Image & Info -->
                        <div class="md:w-1/3">
                            <div class="rounded-lg overflow-hidden shadow-md mb-4">
                                @php
                                    $img = 'sample_event.png';
                                    $title = strtolower($event->judul . ' ' . ($event->kategori->nama ?? ''));
                                    
                                    if (str_contains($title, 'festival') || str_contains($title, 'makanan')) {
                                        $img = 'festival.jpg';
                                    } elseif (str_contains($title, 'konser') || str_contains($title, 'rock')) {
                                        $img = 'concert.jpg';
                                    } elseif (str_contains($title, 'pameran') || str_contains($title, 'seni')) {
                                        $img = 'art.jpg';
                                    }
                                @endphp
                                <img src="{{ asset('images/events/' . $img) }}" alt="{{ $event->judul }}" class="w-full h-auto object-cover">
                            </div>
                            <h3 class="text-2xl font-bold mb-2">{{ $event->judul }}</h3>
                            <div class="text-gray-600 mb-2">
                                <i class="fas fa-calendar-alt mr-2"></i> {{ $event->tanggal_waktu->format('d M Y, H:i') }}
                            </div>
                            <div class="text-gray-600 mb-4">
                                <i class="fas fa-map-marker-alt mr-2"></i> {{ $event->lokasi }}
                            </div>
                            <p class="text-gray-700 leading-relaxed">
                                {{ $event->deskripsi }}
                            </p>
                        </div>

                        <!-- Purchase Form -->
                        <div class="md:w-2/3 mt-8 md:mt-0">
                            <h4 class="text-xl font-semibold mb-6 border-b pb-2">Pilih Tiket</h4>
                            
                            @if(session('error'))
                                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                                    <span class="block sm:inline">{{ session('error') }}</span>
                                </div>
                            @endif

                            <form action="{{ route('order.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="event_id" value="{{ $event->id }}">
                                
                                <div class="space-y-4 mb-6">
                                    @forelse($event->tikets as $tiket)
                                        <div class="border rounded-lg p-4 hover:border-blue-500 cursor-pointer transition relative">
                                            <label class="flex items-center cursor-pointer w-full h-full">
                                                <input type="radio" name="tiket_id" value="{{ $tiket->id }}" class="radio radio-primary mr-4" required {{ $tiket->stok == 0 ? 'disabled' : '' }}>
                                                <div class="flex-1">
                                                    <div class="flex justify-between items-center">
                                                        <span class="font-bold text-lg">{{ $tiket->tipe }}</span>
                                                        <span class="text-blue-600 font-bold">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</span>
                                                    </div>
                                                    <div class="text-sm text-gray-500 mt-1">
                                                        Stok: {{ $tiket->stok }}
                                                    </div>
                                                </div>
                                            </label>
                                            @if($tiket->stok == 0)
                                                <div class="absolute inset-0 bg-gray-100 opacity-50 cursor-not-allowed"></div>
                                                <span class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-red-600 text-white px-3 py-1 rounded text-sm font-bold rotate-12">SOLD OUT</span>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="text-center text-gray-500 py-4">
                                            Belum ada tiket tersedia untuk event ini.
                                        </div>
                                    @endforelse
                                </div>

                                <div class="form-control w-full max-w-xs mb-6">
                                    <label class="label">
                                        <span class="label-text font-semibold">Jumlah Tiket</span>
                                    </label>
                                    <select name="jumlah" class="select select-bordered">
                                        @for($i = 1; $i <= 5; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit" class="btn btn-primary px-8" {{ $event->tikets->count() == 0 ? 'disabled' : '' }}>
                                        Beli Sekarang
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
