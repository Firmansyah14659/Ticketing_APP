<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Ticketing App') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm fixed w-full z-20 top-0 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="/">
                        <img src="{{ asset('images/logo.png') }}" alt="Bengkel Koding" class="h-12 w-auto">
                    </a>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 max-w-2xl mx-8">
                    <div class="relative">
                        <input type="text" placeholder="Cari Event..." class="w-full border border-gray-300 rounded-md py-2 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-gray-600">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                             <i class="fas fa-search"></i>
                        </div>
                    </div>
                </div>

                <!-- Auth Links -->
                <div class="flex items-center space-x-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-blue-900 font-medium px-4 py-2">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-blue-900 font-bold hover:text-blue-700 px-4 py-2 border border-blue-900 rounded-md transition text-sm">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-blue-900 text-white font-bold px-4 py-2 rounded-md hover:bg-blue-800 transition text-sm">Register</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="w-full flex flex-col justify-center items-center bg-[#1e40af] text-white min-h-screen pt-20">
        <div class="text-center px-4">
            <h1 class="text-4xl md:text-5xl font-bold tracking-wide mb-2">
                Hi, Amankan Tiketmu yuk.
            </h1>
            <p class="text-sm md:text-base font-light text-blue-100 opacity-80">
                BengTix: Beli tiket, auto asik.
            </p>
        </div>
    </div>

    <!-- Events Section -->
    @auth
        <div id="events" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Event Terbaru</h2>
                <p class="mt-4 text-lg text-gray-500">Jangan lewatkan event-event menarik yang akan datang.</p>
            </div>

            @if($events->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($events as $event)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                            <div class="h-48 bg-gray-200 relative">
                                {{-- Conditional image selection based on keywords --}}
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
                                <img src="{{ asset('images/events/' . $img) }}" alt="{{ $event->judul }}" class="w-full h-full object-cover">
                                <div class="absolute top-4 right-4 bg-white px-3 py-1 rounded-full text-xs font-bold text-blue-600 shadow-sm">
                                    {{ $event->kategori->nama ?? 'Event' }}
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="text-sm text-blue-600 font-semibold mb-2">
                                    <i class="far fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($event->tanggal_waktu)->format('d M Y, H:i') }}
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2 truncate" title="{{ $event->judul }}">{{ $event->judul }}</h3>
                                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $event->deskripsi }}</p>
                                
                                <div class="flex items-center justify-between mt-4">
                                    <div class="text-gray-500 text-sm">
                                        <i class="fas fa-map-marker-alt mr-1"></i> {{ Str::limit($event->lokasi, 20) }}
                                    </div>
                                    <a href="{{ route('event.show', $event->id) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none">
                                        Beli Tiket
                                    </a>
                                </div>
                                <div class="mt-2 text-md font-bold text-green-600">
                                    @if($event->tikets->count() > 0)
                                        Rp {{ number_format($event->tikets->min('harga'), 0, ',', '.') }}
                                    @else
                                        Gratis
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-gray-400 mb-4">
                        <i class="far fa-calendar-times fa-4x"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Belum ada event</h3>
                    <p class="text-gray-500">Nantikan event seru segera!</p>
                </div>
            @endif
        </div>
    @endauth

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} Ticketing App. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
