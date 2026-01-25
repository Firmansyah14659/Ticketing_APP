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
    
    @if (session('success'))
        <div class="fixed top-24 left-1/2 transform -translate-x-1/2 z-50 w-full max-w-lg px-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-lg" role="alert">
                <strong class="font-bold">Berhasil!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.parentElement.remove();">
                    <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/></svg>
                </span>
            </div>
        </div>
    @endif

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
                        <x-user.event-card 
                            :title="$event->judul"
                            :date="$event->tanggal_waktu"
                            :location="$event->lokasi"
                            :price="$event->tikets->min('harga') ?? 0"
                            :image="$img"
                            :href="route('event.show', $event->id)"
                        />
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
