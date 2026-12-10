<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $setting->shop_name }} — Specialty Coffee, Bakes & Local Favorites</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .reveal-item {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal-item.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="bg-[#FAF7F2] text-stone-900 font-sans antialiased selection:bg-[#C68B59] selection:text-white">

    <!-- Split-Tone Editorial Hero -->
    <section class="relative overflow-hidden border-b border-stone-200/80">
        <!-- Right-Side Caramel Backdrop on Desktop -->
        <div class="hidden lg:block absolute inset-y-0 right-0 w-[40%] bg-[#C68B59]"></div>

        <div class="relative max-w-6xl mx-auto px-6">
            <!-- Top Navigation (Customer-Only) -->
            <header class="py-6 flex flex-wrap justify-between items-center gap-4">
                <a href="/" class="flex items-center gap-2.5">
                    <span class="h-10 w-10 rounded-full bg-stone-900 text-[#FAF7F2] flex items-center justify-center font-serif italic font-bold text-lg shadow">
                        K
                    </span>
                    <div>
                        <span class="font-bold text-base tracking-tight block leading-none text-stone-900">{{ $setting->shop_name }}</span>
                        <span class="text-[11px] text-stone-500 block mt-0.5">Petaling Jaya • Est. 2024</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-7 text-xs font-semibold text-stone-700">
                    <a href="#menu" class="hover:text-[#A46838] transition">Menu &amp; Prices</a>
                    <a href="#story" class="hover:text-[#A46838] transition">Our Space</a>
                    <a href="#location" class="hover:text-[#A46838] transition">Location &amp; Hours</a>
                </nav>

                <div class="flex items-center gap-2.5">
                    <button onclick="toggleCart()"
                        class="relative bg-stone-900 hover:bg-stone-800 text-white text-xs font-semibold px-4 py-2.5 rounded-full transition shadow-md flex items-center gap-2">
                        <span>Order Bag</span>
                        <span id="cart-badge" class="bg-[#C68B59] text-white text-[11px] font-bold px-2 py-0.5 rounded-full">0</span>
                    </button>
                </div>
            </header>

            <!-- Hero Main Grid -->
            <div class="py-10 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <!-- Left Editorial Column -->
                <div class="lg:col-span-7 space-y-6 pr-0 lg:pr-8">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold px-3.5 py-1.5 rounded-full border {{ $setting->is_open ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800' }}">
                        <span class="h-2 w-2 rounded-full {{ $setting->is_open ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500' }}"></span>
                        <span>{{ $setting->is_open ? 'OPEN NOW' : 'CURRENTLY CLOSED' }} • {{ $setting->hours }}</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-stone-900 leading-[1.08]">
                        <span class="font-serif italic font-normal text-[#A46838] block text-3xl sm:text-4xl mb-1">Artisan Coffee &amp; Bakes</span>
                        Make your day <span class="text-[#B67845]">warm &amp; memorable.</span>
                    </h1>

                    <p class="text-stone-600 text-sm sm:text-base leading-relaxed max-w-xl">
                        {{ $setting->tagline }}. Crafted with single-origin Liberica beans, French butter pastries, and authentic Malaysian comfort plates—ready for dine-in or quick WhatsApp takeaway.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
                        <a href="#menu"
                           class="bg-stone-900 hover:bg-stone-800 text-white text-xs sm:text-sm font-semibold px-6 py-3.5 rounded-full transition shadow-lg">
                            Explore Menu &amp; Order
                        </a>
                        <a href="#location"
                           class="bg-white hover:bg-stone-100 border border-stone-300 text-stone-800 text-xs sm:text-sm font-semibold px-6 py-3.5 rounded-full transition">
                            Find Us in SS2 ↗
                        </a>
                    </div>

                    <!-- Mini Featured Item Card -->
                    @if($featured)
                        <div class="pt-4">
                            <div class="inline-flex items-center gap-4 bg-white border border-stone-200/90 rounded-2xl p-3 pr-5 shadow-sm max-w-md">
                                <img src="{{ asset($featured->image) }}" alt="{{ $featured->name }}"
                                     class="h-16 w-16 rounded-xl object-cover shrink-0">
                                <div class="text-xs">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-[#A46838]">House Bestseller</span>
                                    <p class="font-bold text-stone-900 text-sm">{{ $featured->name }}</p>
                                    <p class="text-stone-500 mt-0.5">RM {{ number_format($featured->price, 2) }} • <button onclick="addToCart({{ $featured->id }}, '{{ addslashes($featured->name) }}', {{ $featured->price }})" class="text-stone-900 font-semibold underline hover:text-[#A46838]">+ Quick Add</button></p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right Centerpiece Visual -->
                <div class="lg:col-span-5 flex flex-col items-center lg:items-end">
                    <div class="relative w-full max-w-md">
                        <div class="rounded-[2rem] overflow-hidden border-4 border-white shadow-2xl aspect-[4/3] bg-stone-200">
                            <img src="{{ asset('images/hero-coffee.jpg') }}" alt="Signature Latte Art"
                                 class="w-full h-full object-cover">
                        </div>

                        <!-- Floating Halal / Muslim-Owned Badge -->
                        <div class="mt-4 lg:mt-0 lg:absolute lg:-bottom-5 lg:-left-6 bg-white border border-stone-200 rounded-2xl px-4 py-3 shadow-lg flex items-center gap-3">
                            <span class="h-8 w-8 rounded-full bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-xs">★</span>
                            <div class="text-xs">
                                <p class="font-bold text-stone-900">100% Muslim-Owned • Pork-Free</p>
                                <p class="text-[11px] text-stone-500">4.9 ★ Google Rating (320+ Reviews)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links Bar -->
                    <div class="mt-8 lg:mt-10 flex items-center gap-4 text-xs font-semibold text-stone-800 lg:text-white">
                        <span class="opacity-80">Follow our daily bakes:</span>
                        <a href="https://instagram.com" target="_blank" class="underline hover:opacity-80">Instagram</a>
                        <span>•</span>
                        <a href="https://tiktok.com" target="_blank" class="underline hover:opacity-80">TikTok</a>
                        <span>•</span>
                        <a href="https://facebook.com" target="_blank" class="underline hover:opacity-80">Facebook</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Menu & Quick WhatsApp Order Builder -->
    <section id="menu" class="max-w-6xl mx-auto px-6 py-20 space-y-10">
        <div class="reveal-item flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-[#A46838]">Freshly Prepared Daily</span>
                <h2 class="text-3xl font-bold text-stone-900 mt-1">Signature Menu &amp; Takeaway Order</h2>
                <p class="text-xs text-stone-500 mt-1.5">Tap <strong>+ Add to Order</strong> to build your takeaway list and send straight to our counter via WhatsApp.</p>
            </div>

            <!-- Category Filter Pills -->
            <div class="flex flex-wrap gap-2 text-xs font-semibold">
                <button onclick="filterMenu('All', this)" class="menu-tab bg-stone-900 text-white px-4 py-2 rounded-full transition">All Items</button>
                <button onclick="filterMenu('Signature Coffee', this)" class="menu-tab bg-white border border-stone-200 text-stone-700 hover:bg-stone-100 px-4 py-2 rounded-full transition">Signature Coffee</button>
                <button onclick="filterMenu('Artisan Bakes', this)" class="menu-tab bg-white border border-stone-200 text-stone-700 hover:bg-stone-100 px-4 py-2 rounded-full transition">Artisan Bakes</button>
                <button onclick="filterMenu('Local Favorites', this)" class="menu-tab bg-white border border-stone-200 text-stone-700 hover:bg-stone-100 px-4 py-2 rounded-full transition">Local Favorites</button>
            </div>
        </div>

        <!-- Menu Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($items as $item)
                <article data-category="{{ $item->category }}"
                    style="transition-delay: {{ ($loop->index % 4) * 100 }}ms;"
                    class="menu-card reveal-item bg-white border border-stone-200/90 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between {{ !$item->is_available ? 'opacity-65' : '' }}">
                    <div>
                        <div class="relative aspect-[4/3] bg-stone-100 overflow-hidden">
                            <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                            <span class="absolute top-3 left-3 text-[10px] font-bold uppercase tracking-wider bg-white/95 text-stone-800 px-2.5 py-1 rounded-full shadow-sm">
                                {{ $item->category }}
                            </span>
                            @if(!$item->is_available)
                                <span class="absolute inset-0 bg-stone-950/60 flex items-center justify-center text-white text-xs font-bold uppercase tracking-wider">
                                    Sold Out Today
                                </span>
                            @endif
                        </div>

                        <div class="p-4 space-y-1.5">
                            <div class="flex justify-between items-start gap-2">
                                <h3 class="font-bold text-sm text-stone-900">{{ $item->name }}</h3>
                                <span class="font-bold text-sm text-[#A46838] shrink-0">RM {{ number_format($item->price, 2) }}</span>
                            </div>
                            <p class="text-xs text-stone-500 leading-relaxed">{{ $item->description }}</p>
                        </div>
                    </div>

                    <div class="px-4 pb-4 pt-2">
                        @if($item->is_available)
                            <button onclick="addToCart({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }})"
                                class="w-full bg-[#FAF7F2] hover:bg-stone-900 text-stone-900 hover:text-white border border-stone-300 hover:border-stone-900 text-xs font-semibold py-2.5 rounded-xl transition">
                                + Add to Order
                            </button>
                        @else
                            <button disabled class="w-full bg-stone-100 text-stone-400 text-xs font-semibold py-2.5 rounded-xl cursor-not-allowed">
                                Unavailable
                            </button>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Storefront Story & Malaysian Location Hub -->
    <section id="story" class="bg-[#F2ECE1] border-y border-stone-200/80">
        <div id="location" class="max-w-6xl mx-auto px-6 py-20 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="reveal-item lg:col-span-5">
                <div class="rounded-3xl overflow-hidden border-4 border-white shadow-xl aspect-[4/3]">
                    <img src="{{ asset('images/cafe-interior.jpg') }}" alt="Kopi & Crumb SS2 Interior" class="w-full h-full object-cover">
                </div>
            </div>

            <div class="reveal-item lg:col-span-7 space-y-6" style="transition-delay: 120ms;">
                <span class="text-xs font-bold uppercase tracking-wider text-[#A46838]">Visit Our Flagship Café</span>
                <h2 class="text-3xl font-bold text-stone-900 leading-tight">
                    A neighborhood space for slow mornings, study sessions &amp; comfort food.
                </h2>
                <p class="text-sm text-stone-600 leading-relaxed">
                    Located in the heart of Petaling Jaya, {{ $setting->shop_name }} pairs specialty Malaysian Liberica roasts with flaky morning bakes and hearty local plates. Drop by for dine-in with high-speed Wi-Fi and power outlets, or pre-order via WhatsApp for zero-wait pickup.
                </p>

                <!-- Amenities Pills -->
                <div class="flex flex-wrap gap-2 text-xs font-medium text-stone-700">
                    <span class="bg-white border border-stone-200 px-3 py-1.5 rounded-lg">✓ Free High-Speed Wi-Fi</span>
                    <span class="bg-white border border-stone-200 px-3 py-1.5 rounded-lg">✓ Plug Points at Every Table</span>
                    <span class="bg-white border border-stone-200 px-3 py-1.5 rounded-lg">✓ Dine-In &amp; Takeaway</span>
                    <span class="bg-white border border-stone-200 px-3 py-1.5 rounded-lg">✓ Event &amp; Office Catering</span>
                </div>

                <!-- Address & Navigation Card -->
                <div class="bg-white border border-stone-200 rounded-2xl p-5 space-y-4 shadow-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-stone-400 font-semibold uppercase block">Store Address</span>
                            <p class="text-stone-900 font-semibold mt-1">{{ $setting->address }}</p>
                        </div>
                        <div>
                            <span class="text-stone-400 font-semibold uppercase block">Opening Hours</span>
                            <p class="text-stone-900 font-semibold mt-1">{{ $setting->hours }}</p>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-stone-100 flex flex-wrap gap-3 text-xs font-semibold">
                        <a href="https://waze.com/ul?q={{ urlencode($setting->address) }}" target="_blank"
                           class="bg-sky-600 hover:bg-sky-500 text-white px-4 py-2.5 rounded-xl transition">
                            🚗 Open in Waze
                        </a>
                        <a href="https://maps.google.com/?q={{ urlencode($setting->address) }}" target="_blank"
                           class="bg-stone-900 hover:bg-stone-800 text-white px-4 py-2.5 rounded-xl transition">
                            📍 Google Maps
                        </a>
                        <a href="https://wa.me/{{ $setting->whatsapp }}?text={{ urlencode('Hi ' . $setting->shop_name . ', I would like to enquire about table availability / catering.') }}" target="_blank"
                           class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2.5 rounded-xl transition">
                            💬 WhatsApp Counter
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer (Customer-Only) -->
    <footer class="bg-stone-950 text-stone-400">
        <div class="max-w-6xl mx-auto px-6 py-12 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs">
            <div>
                <span class="text-white font-bold">{{ $setting->shop_name }}</span> • {{ $setting->address }}
            </div>
            <div class="flex items-center gap-5">
                <span>© 2026 {{ $setting->shop_name }}</span>
            </div>
        </div>
    </footer>

    <!-- SLIDE-OVER WHATSAPP ORDER BAG DRAWER -->
    <div id="cart-backdrop" onclick="toggleCart()" class="hidden fixed inset-0 z-40 bg-stone-950/60 backdrop-blur-xs"></div>
    <aside id="cart-drawer" class="fixed top-0 right-0 z-50 h-full w-full max-w-md bg-white shadow-2xl transform translate-x-full transition-transform duration-300 flex flex-col">
        <div class="p-6 border-b border-stone-200 flex justify-between items-center">
            <div>
                <h2 class="text-lg font-bold text-stone-900">Your Takeaway Order</h2>
                <p class="text-xs text-stone-500">Send directly to our WhatsApp counter for pickup</p>
            </div>
            <button onclick="toggleCart()" class="h-8 w-8 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-bold">✕</button>
        </div>

        <div id="cart-items" class="p-6 flex-1 overflow-y-auto space-y-3 text-xs">
            <p class="text-stone-400 text-center py-10">Your order bag is empty. Add items from the menu!</p>
        </div>

        <div class="p-6 border-t border-stone-200 bg-[#FAF7F2] space-y-4">
            <div class="flex justify-between items-center text-sm font-bold text-stone-900">
                <span>Estimated Total</span>
                <span id="cart-total" class="text-lg text-[#A46838]">RM 0.00</span>
            </div>
            <input type="text" id="pickup-note" placeholder="Optional note (e.g. Less sweet, pickup at 1:30 PM)"
                class="w-full bg-white border border-stone-300 rounded-xl px-3.5 py-2.5 text-xs focus:outline-none focus:border-stone-900">
            <button onclick="checkoutWhatsApp()"
                class="w-full bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold py-3.5 rounded-xl transition shadow-lg">
                Send Order via WhatsApp →
            </button>
        </div>
    </aside>

    <script>
        let cart = [];

        // Smooth staggered scroll-reveal observer
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal-item').forEach(el => revealObserver.observe(el));

        function filterMenu(category, btn) {
            document.querySelectorAll('.menu-tab').forEach(b => {
                b.className = 'menu-tab bg-white border border-stone-200 text-stone-700 hover:bg-stone-100 px-4 py-2 rounded-full transition';
            });
            btn.className = 'menu-tab bg-stone-900 text-white px-4 py-2 rounded-full transition';

            let visibleIndex = 0;
            document.querySelectorAll('.menu-card').forEach(card => {
                const match = category === 'All' || card.dataset.category === category;
                card.classList.toggle('hidden', !match);
                if (match) {
                    card.classList.remove('is-visible');
                    card.style.transitionDelay = `${(visibleIndex % 4) * 90}ms`;
                    visibleIndex++;
                    requestAnimationFrame(() => requestAnimationFrame(() => card.classList.add('is-visible')));
                }
            });
        }

        function addToCart(id, name, price) {
            const existing = cart.find(i => i.id === id);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({ id, name, price, qty: 1 });
            }
            renderCart();
            toggleCart(true);
        }

        function changeQty(id, delta) {
            const item = cart.find(i => i.id === id);
            if (!item) return;
            item.qty += delta;
            if (item.qty <= 0) {
                cart = cart.filter(i => i.id !== id);
            }
            renderCart();
        }

        function renderCart() {
            const count = cart.reduce((sum, i) => sum + i.qty, 0);
            const total = cart.reduce((sum, i) => sum + (i.price * i.qty), 0);
            document.getElementById('cart-badge').textContent = count;
            document.getElementById('cart-total').textContent = `RM ${total.toFixed(2)}`;

            const list = document.getElementById('cart-items');
            if (cart.length === 0) {
                list.innerHTML = '<p class="text-stone-400 text-center py-10">Your order bag is empty. Add items from the menu!</p>';
                return;
            }

            list.innerHTML = cart.map(item => `
                <div class="flex justify-between items-center bg-[#FAF7F2] border border-stone-200 rounded-xl p-3">
                    <div>
                        <p class="font-bold text-stone-900">${item.name}</p>
                        <p class="text-stone-500">RM ${(item.price * item.qty).toFixed(2)}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button onclick="changeQty(${item.id}, -1)" class="h-7 w-7 rounded-lg bg-white border border-stone-300 font-bold">-</button>
                        <span class="font-bold w-5 text-center">${item.qty}</span>
                        <button onclick="changeQty(${item.id}, 1)" class="h-7 w-7 rounded-lg bg-white border border-stone-300 font-bold">+</button>
                    </div>
                </div>
            `).join('');
        }

        function toggleCart(forceOpen = null) {
            const drawer = document.getElementById('cart-drawer');
            const backdrop = document.getElementById('cart-backdrop');
            const isOpen = !drawer.classList.contains('translate-x-full');
            const shouldOpen = forceOpen !== null ? forceOpen : !isOpen;

            backdrop.classList.toggle('hidden', !shouldOpen);
            drawer.classList.toggle('translate-x-full', !shouldOpen);
        }

        function checkoutWhatsApp() {
            if (cart.length === 0) {
                alert('Please add at least one item to your order bag first.');
                return;
            }
            const lines = cart.map(i => `• ${i.qty}x ${i.name} (RM ${(i.price * i.qty).toFixed(2)})`).join('\n');
            const total = cart.reduce((sum, i) => sum + (i.price * i.qty), 0).toFixed(2);
            const note = document.getElementById('pickup-note').value.trim();

            let msg = `Hi {{ addslashes($setting->shop_name) }}, I'd like to place a takeaway order:\n\n${lines}\n\nTotal: RM ${total}`;
            if (note) msg += `\nNote: ${note}`;

            window.open(`https://wa.me/{{ $setting->whatsapp }}?text=${encodeURIComponent(msg)}`, '_blank');
        }
    </script>
</body>
</html>