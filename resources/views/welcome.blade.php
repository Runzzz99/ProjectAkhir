<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CinemaMOOYOO</title>

    {{-- Tailwind CSS via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font Awesome via CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #18181b;
            color: #fff;
            scroll-behavior: smooth;
        }

        /* Hero gradient overlay */
        .hero-overlay {
            background: linear-gradient(90deg, rgba(24,24,27,1) 0%, rgba(24,24,27,0.7) 50%, rgba(24,24,27,0.2) 100%),
                        linear-gradient(0deg, rgba(24,24,27,1) 0%, rgba(24,24,27,0) 40%);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #18181b; }
        ::-webkit-scrollbar-thumb { background: #dc2626; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #b91c1c; }

        /* Movie card hover effect */
        .movie-card {
            transition: all 0.3s ease;
        }
        .movie-card:hover {
            transform: translateY(-8px) scale(1.03);
            box-shadow: 0 20px 40px rgba(220, 38, 38, 0.3);
        }
        .movie-card:hover .movie-overlay {
            opacity: 1;
        }

        /* Seat styles */
        .seat {
            width: 100%;
            aspect-ratio: 1/1;
            border-radius: 6px 6px 12px 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 600;
        }
        .seat-available {
            background-color: #3f3f46;
            color: #a1a1aa;
        }
        .seat-available:hover {
            background-color: #52525b;
            transform: scale(1.1);
        }
        .seat-occupied {
            background-color: #7f1d1d;
            color: #450a0a;
            cursor: not-allowed;
            opacity: 0.5;
        }
        .seat-selected {
            background-color: #22c55e;
            color: #fff;
            transform: scale(1.05);
            box-shadow: 0 0 12px rgba(34, 197, 94, 0.6);
        }

        /* Screen */
        .screen {
            background: linear-gradient(180deg, rgba(220,38,38,0.4) 0%, rgba(220,38,38,0) 100%);
            height: 30px;
            border-radius: 50%/100% 100% 0 0;
            transform: perspective(200px) rotateX(-30deg);
            box-shadow: 0 -10px 40px rgba(220, 38, 38, 0.5);
        }

        /* Filter button active */
        .filter-btn.active {
            background-color: #dc2626;
            color: #fff;
        }

        /* Schedule time button active */
        .time-btn.active {
            background-color: #dc2626;
            color: #fff;
            border-color: #dc2626;
        }

        /* Navbar blur on scroll */
        .navbar-scrolled {
            background-color: rgba(24, 24, 27, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        }

        /* Pulse animation for IoT */
        @keyframes pulse-red {
            0%, 100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.7); }
            50% { box-shadow: 0 0 0 15px rgba(220, 38, 38, 0); }
        }
        .pulse-iot {
            animation: pulse-red 2s infinite;
        }
    </style>
</head>
<body class="bg-zinc-900">

    {{-- ============== NAVBAR ============== --}}
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 px-6 md:px-12 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <a href="#home" class="flex items-center gap-2">
                <i class="fas fa-film text-red-600 text-2xl"></i>
                <span class="text-2xl font-extrabold tracking-wider">
                    CINEMA<span class="text-red-600">MOOYOO</span>
                </span>
            </a>

            <ul class="hidden md:flex items-center gap-8 text-sm font-medium">
                <li><a href="#home" class="hover:text-red-500 transition">Home</a></li>
                <li><a href="#schedule" class="hover:text-red-500 transition">Schedule</a></li>
                <li><a href="#about" class="hover:text-red-500 transition">About</a></li>
                <li>
                    <a href="#" class="bg-red-600 hover:bg-red-700 px-5 py-2 rounded-full transition">
                        <i class="fas fa-user mr-1"></i> Login
                    </a>
                </li>
            </ul>

            <button id="menuBtn" class="md:hidden text-2xl">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        {{-- Mobile menu --}}
        <div id="mobileMenu" class="hidden md:hidden mt-4 bg-zinc-800 rounded-lg p-4">
            <ul class="flex flex-col gap-3 text-sm">
                <li><a href="#home" class="block py-2 hover:text-red-500">Home</a></li>
                <li><a href="#schedule" class="block py-2 hover:text-red-500">Schedule</a></li>
                <li><a href="#about" class="block py-2 hover:text-red-500">About</a></li>
                <li><a href="#" class="block py-2 text-red-500">Login</a></li>
            </ul>
        </div>
    </nav>

    {{-- ============== HERO SECTION ============== --}}
    <section id="home" class="relative h-screen w-full overflow-hidden">
        {{-- Background image --}}
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1542204165-65bf26472b9b?w=1600&auto=format&fit=crop"
                 alt="Hero"
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 hero-overlay"></div>
        </div>

        {{-- Content --}}
        <div class="relative z-10 h-full max-w-7xl mx-auto px-6 md:px-12 flex items-center">
            <div class="max-w-2xl">
                <div class="flex items-center gap-3 mb-4">
                    <span class="bg-red-600 text-xs font-bold px-3 py-1 rounded">NOW PLAYING</span>
                    <span class="text-yellow-400"><i class="fas fa-star"></i> 9.1</span>
                    <span class="text-zinc-400 text-sm">2026 · Action · 2h 18m</span>
                </div>

                <h1 class="text-5xl md:text-7xl font-extrabold mb-4 leading-tight">
                    DUNE: <br><span class="text-red-600">PROPHECY</span>
                </h1>

                <p class="text-zinc-300 text-base md:text-lg mb-8 leading-relaxed">
                    Petualangan epik di gurun pasir Arrakis berlanjut. Paul Atreides bersatu dengan Chani dan suku Fremen dalam perjalanan balas dendam melawan konspirasi yang menghancurkan keluarganya.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="#schedule" class="bg-red-600 hover:bg-red-700 px-8 py-3 rounded-full font-semibold flex items-center gap-2 transition">
                        <i class="fas fa-ticket-alt"></i> Pesan Tiket
                    </a>
                    <button class="bg-zinc-800/80 hover:bg-zinc-700 px-8 py-3 rounded-full font-semibold flex items-center gap-2 transition backdrop-blur">
                        <i class="fas fa-play"></i> Watch Trailer
                    </button>
                </div>

                {{-- Slider indicator --}}
                <div class="flex gap-2 mt-12">
                    <span class="w-8 h-1 bg-zinc-600 rounded"></span>
                    <span class="w-12 h-1 bg-red-600 rounded"></span>
                    <span class="w-8 h-1 bg-zinc-600 rounded"></span>
                </div>
            </div>
        </div>
    </section>

    {{-- ============== TRENDING MOVIES ============== --}}
    <section class="py-16 px-6 md:px-12 max-w-7xl mx-auto">
        {{-- Header --}}
        <div class="flex flex-wrap items-center justify-between mb-8">
            <div class="flex items-center gap-3">
                <i class="fas fa-arrow-trend-up text-red-600 text-2xl"></i>
                <h2 class="text-3xl font-bold">Trending Now</h2>
            </div>
            <div class="flex gap-6 text-sm text-zinc-400">
                <span class="hover:text-white cursor-pointer"><i class="fas fa-fire"></i> Popular</span>
                <span class="hover:text-white cursor-pointer"><i class="fas fa-star"></i> Premium</span>
                <span class="hover:text-white cursor-pointer"><i class="fas fa-plus"></i> Recently Added</span>
            </div>
        </div>

        {{-- Filter --}}
        <div class="flex flex-wrap gap-3 mb-8">
            <button class="filter-btn active px-5 py-2 rounded-full text-sm font-medium bg-zinc-800 hover:bg-red-600 transition">Action</button>
            <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium bg-zinc-800 hover:bg-red-600 transition">Adventure</button>
            <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium bg-zinc-800 hover:bg-red-600 transition">Crime</button>
            <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium bg-zinc-800 hover:bg-red-600 transition">Comedy</button>
            <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium bg-zinc-800 hover:bg-red-600 transition">Drama</button>
            <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium bg-zinc-800 hover:bg-red-600 transition">Horror</button>
            <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium bg-zinc-800 hover:bg-red-600 transition">Sci-Fi</button>
        </div>

        {{-- Movies Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5">
            @php
                $movies = [
                    ['title' => 'Vincenzo', 'year' => 2021, 'rating' => 8.4, 'img' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?w=400'],
                    ['title' => 'Tomorrow', 'year' => 2022, 'rating' => 7.6, 'img' => 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=400'],
                    ['title' => 'Sweet Home', 'year' => 2020, 'rating' => 7.3, 'img' => 'https://images.unsplash.com/photo-1626814026160-2237a95fc5a0?w=400'],
                    ['title' => 'Flower of Evil', 'year' => 2020, 'rating' => 8.6, 'img' => 'https://images.unsplash.com/photo-1518929458119-e5bf444c30f4?w=400'],
                    ['title' => 'Lawless Lawyer', 'year' => 2018, 'rating' => 9.5, 'img' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=400'],
                    ['title' => 'My Name', 'year' => 2021, 'rating' => 7.3, 'img' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=400'],
                    ['title' => 'The Witch', 'year' => 2018, 'rating' => 8.4, 'img' => 'https://images.unsplash.com/photo-1531259683007-016a7b628fc3?w=400'],
                    ['title' => 'Midnight', 'year' => 2021, 'rating' => 6.4, 'img' => 'https://images.unsplash.com/photo-1542204165-65bf26472b9b?w=400'],
                    ['title' => 'Alive', 'year' => 2020, 'rating' => 6.3, 'img' => 'https://images.unsplash.com/photo-1574267432553-4b4628081c31?w=400'],
                    ['title' => 'The Call', 'year' => 2020, 'rating' => 7.1, 'img' => 'https://images.unsplash.com/photo-1574375927938-d5a98e8ffe85?w=400'],
                    ['title' => 'One Day', 'year' => 2021, 'rating' => 8.4, 'img' => 'https://images.unsplash.com/photo-1568876694728-451bbf694b83?w=400'],
                    ['title' => 'Mortal Engines', 'year' => 2018, 'rating' => 7.2, 'img' => 'https://images.unsplash.com/photo-1509347528160-9a9e33742cdb?w=400'],
                ];
            @endphp

            @foreach($movies as $movie)
            <div class="movie-card relative rounded-xl overflow-hidden bg-zinc-800 cursor-pointer">
                <div class="aspect-[2/3] overflow-hidden">
                    <img src="{{ $movie['img'] }}" alt="{{ $movie['title'] }}" class="w-full h-full object-cover">
                </div>

                {{-- Hover overlay --}}
                <div class="movie-overlay absolute inset-0 bg-gradient-to-t from-black via-black/60 to-transparent opacity-0 transition-opacity flex items-end justify-center pb-4">
                    <a href="#schedule" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-full text-xs font-bold">
                        <i class="fas fa-ticket-alt mr-1"></i> Book Now
                    </a>
                </div>

                {{-- Info --}}
                <div class="p-3">
                    <h3 class="font-semibold text-sm truncate">{{ $movie['title'] }}</h3>
                    <div class="flex items-center justify-between text-xs text-zinc-400 mt-1">
                        <span>{{ $movie['year'] }}</span>
                        <span class="flex items-center gap-1">
                            <i class="fas fa-star text-yellow-400"></i> {{ $movie['rating'] }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- ============== SCHEDULE & SEAT BOOKING ============== --}}
    <section id="schedule" class="py-16 px-6 md:px-12 bg-gradient-to-b from-zinc-900 via-black to-zinc-900">
        <div class="max-w-7xl mx-auto">
            {{-- Section Header --}}
            <div class="text-center mb-12">
                <span class="text-red-600 font-semibold uppercase text-sm tracking-widest">Booking</span>
                <h2 class="text-4xl md:text-5xl font-extrabold mt-2">Pilih Jadwal & Kursi</h2>
                <p class="text-zinc-400 mt-3">Sistem pemesanan terintegrasi IoT — Tiket otomatis dicetak via Thermal Printer</p>
            </div>

            {{-- Stepper --}}
            <div class="flex justify-center items-center gap-4 md:gap-8 mb-12">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-red-600 flex items-center justify-center text-sm font-bold">1</span>
                    <span class="hidden md:inline text-sm">Choose Seat</span>
                </div>
                <div class="w-8 md:w-16 h-px bg-zinc-700"></div>
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-zinc-700 flex items-center justify-center text-sm font-bold">2</span>
                    <span class="hidden md:inline text-sm text-zinc-500">Payment</span>
                </div>
                <div class="w-8 md:w-16 h-px bg-zinc-700"></div>
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-zinc-700 flex items-center justify-center text-sm font-bold">3</span>
                    <span class="hidden md:inline text-sm text-zinc-500">Print Ticket</span>
                </div>
            </div>

            <div class="grid lg:grid-cols-12 gap-8">

                {{-- LEFT: Schedule --}}
                <div class="lg:col-span-4 bg-zinc-800/60 rounded-2xl p-6 backdrop-blur">
                    {{-- Movie poster card --}}
                    <div class="rounded-xl overflow-hidden mb-6">
                        <img src="https://images.unsplash.com/photo-1542204165-65bf26472b9b?w=600" alt="Dune Prophecy" class="w-full h-48 object-cover">
                    </div>
                    <h3 class="text-2xl font-bold">Dune: Prophecy</h3>
                    <div class="flex items-center gap-3 text-xs text-zinc-400 mt-2 mb-6">
                        <span><i class="fas fa-clock"></i> 2h 18m</span>
                        <span><i class="fas fa-tag"></i> IMAX 3D</span>
                        <span class="text-yellow-400"><i class="fas fa-star"></i> 9.1</span>
                    </div>

                    {{-- Day selector --}}
                    <h4 class="text-sm font-semibold mb-3 text-zinc-300">Pilih Hari</h4>
                    <div class="grid grid-cols-4 gap-2 mb-6">
                        @php
                            $days = [
                                ['day' => 'Sat', 'date' => '13'],
                                ['day' => 'Sun', 'date' => '14', 'active' => true],
                                ['day' => 'Mon', 'date' => '15'],
                                ['day' => 'Tue', 'date' => '16'],
                            ];
                        @endphp
                        @foreach($days as $d)
                        <button class="day-btn p-3 rounded-lg border transition
                            {{ ($d['active'] ?? false) ? 'bg-red-600 border-red-600' : 'bg-zinc-900 border-zinc-700 hover:border-red-600' }}">
                            <div class="text-xs">{{ $d['day'] }}</div>
                            <div class="text-lg font-bold">{{ $d['date'] }}</div>
                        </button>
                        @endforeach
                    </div>

                    {{-- Time selector --}}
                    <h4 class="text-sm font-semibold mb-3 text-zinc-300">Pilih Jam Tayang</h4>
                    <div class="grid grid-cols-3 gap-2 mb-6">
                        @php
                            $times = ['10:00', '13:30', '16:00', '18:45', '21:00', '23:30'];
                        @endphp
                        @foreach($times as $i => $t)
                        <button class="time-btn px-3 py-2 rounded-lg border border-zinc-700 bg-zinc-900 hover:border-red-600 text-sm transition {{ $i == 3 ? 'active' : '' }}">
                            {{ $t }}
                        </button>
                        @endforeach
                    </div>

                    {{-- Booking summary --}}
                    <div class="border-t border-zinc-700 pt-4 space-y-2 text-sm">
                        <div class="flex justify-between text-zinc-400">
                            <span>Tanggal</span><span class="text-white">14 Dec 2026</span>
                        </div>
                        <div class="flex justify-between text-zinc-400">
                            <span>Jam</span><span class="text-white">18:45</span>
                        </div>
                        <div class="flex justify-between text-zinc-400">
                            <span>Studio</span><span class="text-white">IMAX 3D</span>
                        </div>
                        <div class="flex justify-between text-zinc-400">
                            <span>Kursi Dipilih</span>
                            <span id="selectedSeats" class="text-red-500 font-semibold">-</span>
                        </div>
                        <div class="flex justify-between text-zinc-400 text-base pt-3 border-t border-zinc-700 mt-3">
                            <span>Total</span>
                            <span id="totalPrice" class="text-white font-bold">Rp 0</span>
                        </div>
                    </div>
                </div>

                {{-- RIGHT: Seat Selection --}}
                <div class="lg:col-span-8 bg-zinc-800/60 rounded-2xl p-6 md:p-10 backdrop-blur">
                    {{-- Screen --}}
                    <div class="mb-2 px-8">
                        <div class="screen"></div>
                        <p class="text-center text-xs text-zinc-500 uppercase tracking-widest mt-3">Layar Bioskop</p>
                    </div>

                    {{-- Seat Grid (5 rows × 6 cols) --}}
                    <div id="seatGrid" class="max-w-md mx-auto mt-10">
                        {{-- Generated by JS --}}
                    </div>

                    {{-- Legend --}}
                    <div class="flex flex-wrap justify-center gap-6 mt-10 text-xs text-zinc-400">
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 rounded bg-zinc-700"></div> Tersedia
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 rounded bg-red-900 opacity-50"></div> Terisi
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 rounded bg-green-500"></div> Dipilih
                        </div>
                    </div>

                    {{-- IoT Action Area --}}
                    <div class="mt-10 pt-8 border-t border-zinc-700">
                        <div class="bg-gradient-to-r from-red-900/30 to-zinc-900 rounded-xl p-6 border border-red-900/50">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-3 h-3 bg-red-500 rounded-full pulse-iot"></div>
                                <span class="text-xs uppercase tracking-widest text-red-500 font-bold">IoT Device Connected</span>
                            </div>
                            <h4 class="text-lg font-bold mb-1">Thermal Printer & QR Generator</h4>
                            <p class="text-zinc-400 text-sm mb-5">Klik tombol di bawah untuk mencetak tiket dengan QR Code melalui thermal printer.</p>

                            <div class="flex flex-col sm:flex-row gap-3">
                                <button onclick="generateTicket()" class="flex-1 bg-red-600 hover:bg-red-700 px-6 py-3 rounded-lg font-semibold transition flex items-center justify-center gap-2">
                                    <i class="fas fa-qrcode"></i>
                                    Generate QR Ticket & Print
                                </button>
                                <button class="px-6 py-3 rounded-lg font-semibold border border-zinc-600 hover:bg-zinc-700 transition">
                                    <i class="fas fa-times mr-1"></i> Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============== ABOUT / FOOTER ============== --}}
    <footer id="about" class="bg-black border-t border-zinc-800 py-12 px-6 md:px-12">
        <div class="max-w-7xl mx-auto grid md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <i class="fas fa-film text-red-600 text-2xl"></i>
                    <span class="text-xl font-extrabold">CINEMA<span class="text-red-600">MOOYOO</span></span>
                </div>
                <p class="text-zinc-400 text-sm">Sistem pemesanan tiket bioskop berbasis IoT dengan thermal printer & QR barcode integration.</p>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Resource</h4>
                <ul class="space-y-2 text-sm text-zinc-400">
                    <li><a href="#" class="hover:text-red-500">About Us</a></li>
                    <li><a href="#" class="hover:text-red-500">Blog</a></li>
                    <li><a href="#" class="hover:text-red-500">Help Center</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Legal</h4>
                <ul class="space-y-2 text-sm text-zinc-400">
                    <li><a href="#" class="hover:text-red-500">Terms of Use</a></li>
                    <li><a href="#" class="hover:text-red-500">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-red-500">Security</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Contact</h4>
                <p class="text-sm text-zinc-400 mb-2"><i class="fas fa-envelope mr-2"></i> info@cinemamooyoo.com</p>
                <p class="text-sm text-zinc-400 mb-4"><i class="fas fa-phone mr-2"></i> +62 821 0000 0000</p>
                <div class="flex gap-3">
                    <a href="#" class="w-9 h-9 rounded-full bg-zinc-800 hover:bg-red-600 flex items-center justify-center transition"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="w-9 h-9 rounded-full bg-zinc-800 hover:bg-red-600 flex items-center justify-center transition"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="w-9 h-9 rounded-full bg-zinc-800 hover:bg-red-600 flex items-center justify-center transition"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto border-t border-zinc-800 mt-10 pt-6 text-center text-zinc-500 text-sm">
            © 2026 CinemaMooYoo. All Rights Reserved. Built with ❤ for Smart Cinema.
        </div>
    </footer>

    {{-- ============== JAVASCRIPT ============== --}}
    <script>
        /* ============ NAVBAR SCROLL EFFECT ============ */
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });

        /* ============ MOBILE MENU TOGGLE ============ */
        document.getElementById('menuBtn').addEventListener('click', () => {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        });

        /* ============ FILTER BUTTONS ============ */
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        /* ============ TIME BUTTONS ============ */
        document.querySelectorAll('.time-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.time-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        /* ============ DAY BUTTONS ============ */
        document.querySelectorAll('.day-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.day-btn').forEach(b => {
                    b.classList.remove('bg-red-600', 'border-red-600');
                    b.classList.add('bg-zinc-900', 'border-zinc-700');
                });
                btn.classList.add('bg-red-600', 'border-red-600');
                btn.classList.remove('bg-zinc-900', 'border-zinc-700');
            });
        });

        /* ============ SEAT GRID GENERATION ============ */
        const ROWS = 5;
        const COLS = 6;
        const PRICE_PER_SEAT = 50000;
        const ROW_LABELS = ['A', 'B', 'C', 'D', 'E'];

        // Pre-occupied seats (random / fixed)
        const occupiedSeats = ['A3', 'B5', 'C2', 'C3', 'D6', 'E1'];

        const selectedSeats = new Set();

        const seatGrid = document.getElementById('seatGrid');

        function renderSeats() {
            seatGrid.innerHTML = '';

            // Container with row labels
            for (let r = 0; r < ROWS; r++) {
                const rowDiv = document.createElement('div');
                rowDiv.className = 'flex items-center gap-2 mb-2';

                // Left label
                const leftLabel = document.createElement('span');
                leftLabel.className = 'w-5 text-xs text-zinc-500 text-center';
                leftLabel.textContent = ROW_LABELS[r];
                rowDiv.appendChild(leftLabel);

                // Seats wrapper
                const seatsWrap = document.createElement('div');
                seatsWrap.className = 'grid grid-cols-6 gap-2 flex-1';

                for (let c = 1; c <= COLS; c++) {
                    const seatId = ROW_LABELS[r] + c;
                    const seat = document.createElement('div');
                    seat.className = 'seat';
                    seat.dataset.id = seatId;
                    seat.textContent = c;

                    if (occupiedSeats.includes(seatId)) {
                        seat.classList.add('seat-occupied');
                    } else {
                        seat.classList.add('seat-available');
                        seat.addEventListener('click', () => toggleSeat(seat, seatId));
                    }

                    seatsWrap.appendChild(seat);
                }

                rowDiv.appendChild(seatsWrap);

                // Right label
                const rightLabel = document.createElement('span');
                rightLabel.className = 'w-5 text-xs text-zinc-500 text-center';
                rightLabel.textContent = ROW_LABELS[r];
                rowDiv.appendChild(rightLabel);

                seatGrid.appendChild(rowDiv);
            }
        }

        function toggleSeat(el, id) {
            if (selectedSeats.has(id)) {
                selectedSeats.delete(id);
                el.classList.remove('seat-selected');
                el.classList.add('seat-available');
            } else {
                selectedSeats.add(id);
                el.classList.remove('seat-available');
                el.classList.add('seat-selected');
            }
            updateSummary();
        }

        function updateSummary() {
            const seatsArr = Array.from(selectedSeats).sort();
            document.getElementById('selectedSeats').textContent =
                seatsArr.length ? seatsArr.join(', ') : '-';

            const total = seatsArr.length * PRICE_PER_SEAT;
            document.getElementById('totalPrice').textContent =
                'Rp ' + total.toLocaleString('id-ID');
        }

        renderSeats();

        /* ============ GENERATE TICKET (IoT Placeholder) ============ */
        function generateTicket() {
            if (selectedSeats.size === 0) {
                alert('⚠ Silakan pilih kursi terlebih dahulu!');
                return;
            }

            const seats = Array.from(selectedSeats).sort().join(', ');
            const total = selectedSeats.size * PRICE_PER_SEAT;

            alert(
                '🎬 Tiket sedang dicetak...\n\n' +
                '════════════════════════\n' +
                'CINEMA IoT - E-TICKET\n' +
                '════════════════════════\n' +
                'Film    : Dune: Prophecy\n' +
                'Studio  : IMAX 3D\n' +
                'Tanggal : 14 Dec 2026\n' +
                'Jam     : 18:45\n' +
                'Kursi   : ' + seats + '\n' +
                'Total   : Rp ' + total.toLocaleString('id-ID') + '\n' +
                '════════════════════════\n' +
                '📡 Sending to Thermal Printer...\n' +
                '🔳 Generating QR Code...'
            );
        }
    </script>
</body>
</html>
