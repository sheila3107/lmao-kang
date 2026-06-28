<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sheila Luxury Hotel - Eksklusivitas & Kenyamanan Sempurna</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    },
                    colors: {
                        luxury: {
                            900: '#111622', // Deep Rich Navy/Slate
                            800: '#1b2336',
                            700: '#2b3752',
                            gold: '#d4af37', // Elegant Gold
                            goldHover: '#f3e5ab'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-header {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
</head>
<body class="bg-[#fcfbf9] text-gray-800 font-sans antialiased">

    <header class="glass-header shadow-sm sticky top-0 z-50 border-b border-stone-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#hero" class="flex flex-col">
                <span class="font-serif text-2xl font-bold tracking-widest text-luxury-900">SHEILA</span>
                <span class="text-[9px] tracking-[0.3em] uppercase font-semibold text-luxury-gold -mt-1">Luxury Hotel</span>
            </a>
            
            <nav class="hidden md:flex space-x-8 text-sm font-semibold tracking-wider uppercase text-stone-600">
                <a href="#hero" class="hover:text-luxury-gold transition duration-300">Home</a>
                <a href="#kamar" class="hover:text-luxury-gold transition duration-300">Tipe Kamar</a>
                <a href="#fasilitas" class="hover:text-luxury-gold transition duration-300">Fasilitas</a>
                <a href="#layanan" class="hover:text-luxury-gold transition duration-300">Layanan Ekstra</a>
            </nav>
            
            <div class="flex items-center space-x-4">
                @if(Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-luxury-900 text-white hover:bg-luxury-gold hover:text-luxury-900 text-xs tracking-widest uppercase font-bold px-6 py-2.5 rounded transition-all duration-300 shadow-md">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-stone-700 hover:text-luxury-gold text-xs tracking-widest uppercase font-bold transition duration-300">
                            Log In
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-luxury-gold text-luxury-900 hover:bg-luxury-900 hover:text-white text-xs tracking-widest uppercase font-bold px-5 py-2.5 rounded transition-all duration-300 shadow-sm">
                                Register
                            </a>
                        @endif
                    @endauth
                @else
                    <a href="#" class="text-stone-700 hover:text-luxury-gold text-xs tracking-widest uppercase font-bold transition duration-300">Log In</a>
                    <a href="#" class="bg-luxury-gold text-luxury-900 hover:bg-luxury-900 hover:text-white text-xs tracking-widest uppercase font-bold px-5 py-2.5 rounded transition-all duration-300 shadow-sm">Register</a>
                @endif
            </div>
        </div>
    </header>

    <section id="hero" class="relative bg-luxury-900 text-white h-[650px] flex items-center bg-cover bg-center overflow-hidden" style="background-image: url('{{ asset('assets/images/hero-bg.jpg') }}');">
        <div class="absolute inset-0 bg-gradient-to-r from-luxury-900 via-luxury-900/70 to-transparent opacity-90"></div>
        
        <div class="relative max-w-7xl mx-auto px-6 w-full grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div class="space-y-6">
                <span class="inline-block text-xs uppercase tracking-[0.4em] text-luxury-gold font-bold">Ketenangan Premium Menanti Anda</span>
                <h2 class="font-serif text-4xl md:text-6xl font-normal leading-tight tracking-wide text-white">
                    Kemewahan yang <br><span class="italic font-light text-luxury-gold">Didefinisikan Ulang</span>
                </h2>
                <p class="text-base text-stone-300 max-w-md font-light leading-relaxed">
                    Sistem pelayanan cerdas berpadu dengan arsitektur klasik modern. Nikmati masa inap eksklusif yang dirancang khusus untuk kenyamanan optimal Anda.
                </p>
                <div class="pt-4">
                    <a href="#kamar" class="inline-block bg-luxury-gold text-luxury-900 hover:bg-white hover:text-luxury-900 px-8 py-3.5 rounded font-bold text-sm tracking-widest uppercase transition-all duration-300 shadow-xl transform hover:-translate-y-0.5">
                        Eksplorasi Kamar
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="kamar" class="max-w-7xl mx-auto px-6 py-24">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 border-b border-stone-200 pb-8">
            <div>
                <span class="text-xs uppercase tracking-[0.3em] text-luxury-gold font-bold block mb-2">Akomodasi</span>
                <h3 class="font-serif text-3xl md:text-4xl text-luxury-900 font-medium">Kamar & Suite Eksklusif</h3>
            </div>
            <p class="text-stone-500 max-w-md font-light mt-4 md:mt-0 leading-relaxed text-sm">
                Setiap tipe kamar dirancang dengan ketelitian tinggi, dilengkapi dengan teknologi terkini dan amenitas premium untuk memuaskan selera tinggal Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @forelse($roomTypes as $type)
                <div class="group bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-stone-100 flex flex-col justify-between transform hover:-translate-y-1">
                    <div>
                        <div class="overflow-hidden h-64 relative bg-stone-200">
                            <img src="{{ asset('assets/images/' . Str::slug($type->name) . '.jpg') }}" alt="{{ $type->name }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700 ease-out" onerror="this.src='{{ asset('assets/images/default-room.jpg') }}'">
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-3 py-1 rounded text-[11px] font-bold uppercase tracking-wider text-luxury-900 border border-stone-200">
                                {{ $type->rooms->count() }} Unit Siap
                            </div>
                        </div>
                        
                        <div class="p-8">
                            <h4 class="font-serif text-2xl text-luxury-900 mb-3 group-hover:text-luxury-gold transition duration-300 font-medium">{{ $type->name }}</h4>
                            <p class="text-stone-500 text-sm font-light leading-relaxed mb-6 h-12 overflow-hidden">{{ Str::limit($type->description, 100) }}</p>
                            
                            <div class="flex items-center space-x-6 border-t border-stone-100 pt-4 text-xs text-stone-500 tracking-wider uppercase font-semibold">
                                <div class="flex items-center space-x-2">
                                    <span>Maks: <strong>{{ $type->capacity }} Orang</strong></span>
                                </div>
                                <div>•</div>
                                <div>Luxury Amenities</div>
                            </div>
                        </div>
                    </div>

                    <div class="px-8 pb-8 pt-0 flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-[10px] text-stone-400 uppercase tracking-widest">Mulai Dari</span>
                            <span class="text-xl font-bold text-luxury-900">
                                Rp {{ number_format($type->price, 0, ',', '.') }}<span class="text-xs text-stone-400 font-normal"> /malam</span>
                            </span>
                        </div>
                        <a href="{{ Route::has('login') ? (Auth::check() ? '#kamar' : route('login')) : '#' }}" class="bg-luxury-900 text-white group-hover:bg-luxury-gold group-hover:text-luxury-900 px-5 py-2.5 rounded text-xs font-bold uppercase tracking-wider transition-all duration-300">
                            Pesan
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 bg-stone-50 border border-dashed border-stone-300 rounded-lg py-16 text-center">
                    <p class="text-stone-500 font-light tracking-wide">Belum ada tipe kamar kelas premium yang terdaftar di database.</p>
                </div>
            @endforelse
        </div>
    </section>

    <section id="fasilitas" class="bg-luxury-900 text-white py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#2b3752_1px,transparent_1px)] [background-size:16px_16px] opacity-20"></div>
        <div class="max-w-7xl mx-auto px-6 relative">
            <div class="text-center max-w-xl mx-auto mb-20">
                <span class="text-xs uppercase tracking-[0.3em] text-luxury-gold font-bold block mb-2">Fasilitas Resor</span>
                <h3 class="font-serif text-3xl md:text-4xl font-medium tracking-wide">Kemewahan Tanpa Batas</h3>
                <div class="w-16 h-[2px] bg-luxury-gold mx-auto mt-4"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($facilities as $facility)
                    <div class="bg-luxury-800/60 backdrop-blur-sm p-8 rounded-lg border border-luxury-700/50 hover:border-luxury-gold transition-all duration-500 group">
                        <div class="w-12 h-12 rounded bg-luxury-700/40 flex items-center justify-center mb-6 border border-luxury-700 group-hover:bg-luxury-gold transition-all duration-300">
                            <img src="{{ asset('assets/images/icons/' . ($facility->icon ?? 'star.png')) }}" alt="icon" class="w-6 h-6 object-contain invert group-hover:invert-0" onerror="this.src='{{ asset('assets/images/default-icon.png') }}'">
                        </div>
                        <h4 class="font-serif text-xl font-medium tracking-wide mb-3 group-hover:text-luxury-gold transition duration-300">{{ $facility->facility_name }}</h4>
                        <p class="text-stone-400 text-sm font-light leading-relaxed">{{ $facility->description }}</p>
                    </div>
                @empty
                    <p class="text-center text-stone-400 col-span-3 font-light">Fasilitas resor sedang diperbarui oleh manajemen.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section id="layanan" class="max-w-7xl mx-auto px-6 py-24">
        <div class="text-center max-w-xl mx-auto mb-16">
            <span class="text-xs uppercase tracking-[0.3em] text-luxury-gold font-bold block mb-2">Layanan Tambahan</span>
            <h3 class="font-serif text-3xl md:text-4xl text-luxury-900 font-medium">Sentuhan Pelayanan Ekstra</h3>
            <p class="text-stone-500 font-light mt-3 text-sm">Sempurnakan waktu santai Anda dengan layanan personal concierge pilihan kami.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @forelse($hotelServices as $service)
                <div class="bg-white p-8 rounded-lg border border-stone-200/60 shadow-sm hover:shadow-xl hover:border-stone-300 transition-all duration-300 flex flex-col justify-between text-center group">
                    <div>
                        <h4 class="font-serif text-lg font-medium text-luxury-900 mb-2 tracking-wide group-hover:text-luxury-gold transition duration-300">
                            {{ $service->service_name }}
                        </h4>
                        <p class="text-stone-500 text-xs font-light leading-relaxed mb-6">{{ $service->description }}</p>
                    </div>
                    <div class="border-t border-stone-100 pt-4">
                        <span class="text-xs text-stone-400 uppercase tracking-widest block mb-1">Tarif Layanan</span>
                        <span class="text-base font-bold text-luxury-900">Rp {{ number_format($service->price, 0, ',', '.') }}</span>
                    </div>
                </div>
            @empty
                <p class="text-center text-stone-400 col-span-4 font-light">Layanan kustomisasi belum tersedia saat ini.</p>
            @endforelse
        </div>
    </section>

    <footer class="bg-luxury-900 text-stone-400 py-12 border-t border-luxury-800">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center space-y-6 md:space-y-0 text-sm">
            <div class="flex flex-col items-center md:items-start">
                <span class="font-serif text-lg tracking-widest text-white font-bold">SHEILA</span>
                <span class="text-[8px] tracking-[0.3em] uppercase font-semibold text-luxury-gold">Luxury Hotel</span>
            </div>
            <p class="font-light text-stone-500 text-xs">&copy; {{ date('Y') }} Sheila Hotel Management System. Seluruh Hak Cipta Dilindungi Undang-Undang.</p>
        </div>
    </footer>

</body>
</html>