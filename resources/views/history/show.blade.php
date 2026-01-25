<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Pesanan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6 md:flex">
                    <div class="md:w-1/3 p-4">
                        @php
                            $img = 'sample_event.png';
                            $title = strtolower(($order->event?->judul ?? '') . ' ' . ($order->event?->kategori?->nama ?? ''));
                            
                            if (str_contains($title, 'festival') || str_contains($title, 'makanan')) {
                                $img = 'festival.jpg';
                            } elseif (str_contains($title, 'konser') || str_contains($title, 'rock')) {
                                $img = 'concert.jpg';
                            } elseif (str_contains($title, 'pameran') || str_contains($title, 'seni')) {
                                $img = 'art.jpg';
                            }
                        @endphp
                        <img src="{{ asset('images/events/' . $img) }}" alt="{{ $order->event?->judul ?? 'Event' }}" class="w-full object-cover rounded-lg shadow-md mb-4" />
                        <h3 class="font-bold text-lg mb-1">{{ $order->event?->judul ?? 'Event' }}</h3>
                        <p class="text-gray-500 text-sm">{{ $order->event?->lokasi ?? '' }}</p>
                    </div>

                    <div class="md:w-2/3 p-4 border-l border-gray-200 dark:border-gray-700">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold">Order #{{ $order->id }}</h3>
                            <span class="text-sm text-gray-500">{{ $order->order_date->format('d M Y H:i') }}</span>
                        </div>

                        <div class="space-y-4">
                            @foreach($order->detailOrders as $d)
                                <div class="flex justify-between items-center border-b border-gray-100 dark:border-gray-700 pb-2">
                                    <div>
                                        <div class="font-medium">{{ $d->tiket->tipe }}</div>
                                        <div class="text-sm text-gray-500">Qty: {{ $d->jumlah }}</div>
                                    </div>
                                    <div class="font-semibold">Rp {{ number_format($d->subtotal_harga, 0, ',', '.') }}</div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-8 flex justify-between items-center bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <span class="font-bold text-lg">Total Bayar</span>
                            <span class="font-bold text-xl text-primary">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                        </div>

                        <div class="mt-8 text-right">
                            <a href="{{ route('history.index') }}" class="btn btn-outline">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
