<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Portal — {{ $setting->shop_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-950 text-stone-100 min-h-screen">

    @if(!session('shop_admin'))
        <!-- PIN Login Screen -->
        <div class="min-h-screen flex items-center justify-center p-6">
            <div class="max-w-sm w-full bg-stone-900 border border-stone-800 rounded-2xl p-8 shadow-2xl space-y-5">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-amber-400">Owner Access</span>
                    <h1 class="text-xl font-bold mt-1">{{ $setting->shop_name }} Control Panel</h1>
                    <p class="text-xs text-stone-400 mt-1">Enter owner PIN to edit menu prices, stock status, and shop hours (Demo PIN: <code class="text-amber-300">2026</code>).</p>
                </div>

                @if(session('error'))
                    <div class="bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs px-3.5 py-2.5 rounded-xl">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="/admin/login" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <input type="password" name="pin" required placeholder="Enter 4-digit PIN"
                        class="w-full bg-stone-800 border border-stone-700 rounded-xl px-4 py-3 text-center text-base tracking-widest focus:outline-none focus:border-amber-500">
                    <button type="submit" class="w-full bg-amber-600 hover:bg-amber-500 text-white font-semibold py-3 rounded-xl transition">
                        Unlock Storefront Admin
                    </button>
                </form>

                <a href="/" class="block text-center text-xs text-stone-400 hover:text-white">← Back to Customer Storefront</a>
            </div>
        </div>
    @else
        <!-- Authenticated Owner Dashboard -->
        <header class="border-b border-stone-800 bg-stone-900/90 px-6 py-4">
            <div class="max-w-6xl mx-auto flex flex-wrap justify-between items-center gap-4">
                <div>
                    <h1 class="font-bold text-lg">{{ $setting->shop_name }} — Owner Menu &amp; Store Manager</h1>
                    <p class="text-xs text-stone-400">Any price or availability change updates the live customer storefront immediately.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="/" target="_blank" class="text-xs bg-stone-800 hover:bg-stone-700 border border-stone-700 px-3.5 py-2 rounded-xl transition">
                        ↗ View Live Storefront
                    </a>
                    <form action="/admin/logout" method="POST">
                        @csrf
                        <button type="submit" class="text-xs text-rose-400 hover:text-rose-300 px-3 py-2">Lock</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="max-w-6xl mx-auto px-6 py-8 space-y-8">
            @if(session('success'))
                <div class="bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 text-xs px-4 py-3 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Storefront Status & Details Form -->
            <section class="bg-stone-900 border border-stone-800 rounded-2xl p-6 space-y-4">
                <h2 class="text-sm font-bold uppercase tracking-wider text-amber-400">1. Storefront Status, Hours &amp; WhatsApp Number</h2>
                <form action="/admin/settings" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                    @csrf
                    <div>
                        <label class="block text-stone-400 mb-1">Shop Name</label>
                        <input type="text" name="shop_name" value="{{ $setting->shop_name }}" class="w-full bg-stone-800 border border-stone-700 rounded-xl px-3.5 py-2.5">
                    </div>
                    <div>
                        <label class="block text-stone-400 mb-1">Opening Hours</label>
                        <input type="text" name="hours" value="{{ $setting->hours }}" class="w-full bg-stone-800 border border-stone-700 rounded-xl px-3.5 py-2.5">
                    </div>
                    <div>
                        <label class="block text-stone-400 mb-1">WhatsApp Order Number (601...)</label>
                        <input type="text" name="whatsapp" value="{{ $setting->whatsapp }}" class="w-full bg-stone-800 border border-stone-700 rounded-xl px-3.5 py-2.5">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-stone-400 mb-1">Shop Address (Used for Waze &amp; Google Maps links)</label>
                        <input type="text" name="address" value="{{ $setting->address }}" class="w-full bg-stone-800 border border-stone-700 rounded-xl px-3.5 py-2.5">
                    </div>
                    <div class="flex items-end justify-between gap-3">
                        <label class="flex items-center gap-2 bg-stone-800 border border-stone-700 px-3.5 py-2.5 rounded-xl cursor-pointer">
                            <input type="checkbox" name="is_open" value="1" {{ $setting->is_open ? 'checked' : '' }}>
                            <span>Shop Open Now</span>
                        </label>
                        <button type="submit" class="bg-amber-600 hover:bg-amber-500 text-white font-semibold px-5 py-2.5 rounded-xl transition">
                            Save Info
                        </button>
                    </div>
                </form>
            </section>

            <!-- Add New Menu Item -->
<section class="bg-stone-900 border border-stone-800 rounded-2xl p-6 space-y-4">
    <h2 class="text-sm font-bold uppercase tracking-wider text-amber-400">2. Add New Menu Item</h2>

    @if($errors->any())
        <div class="bg-rose-500/10 border border-rose-500/40 text-rose-300 text-xs px-4 py-2.5 rounded-xl">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="/admin/items" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-6 gap-3 text-xs">
        @csrf
        <input type="text" name="name" required placeholder="Item Name (e.g. Pandan Burnt Cheesecake)"
            class="md:col-span-2 bg-stone-800 border border-stone-700 rounded-xl px-3.5 py-2.5">
        <select name="category" class="bg-stone-800 border border-stone-700 rounded-xl px-3 py-2.5">
            <option value="Signature Coffee">Signature Coffee</option>
            <option value="Artisan Bakes">Artisan Bakes</option>
            <option value="Local Favorites">Local Favorites</option>
        </select>
        <input type="number" step="0.10" name="price" required placeholder="Price (RM)"
            class="bg-stone-800 border border-stone-700 rounded-xl px-3.5 py-2.5">
        <input type="file" name="photo" accept="image/*" required
            class="bg-stone-800 border border-stone-700 rounded-xl px-3 py-2 text-stone-300 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-amber-600 file:text-white file:text-[11px] file:font-semibold">
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-2.5 rounded-xl transition">
            + Add Item
        </button>
        <input type="text" name="description" placeholder="Short description (optional)"
            class="md:col-span-5 bg-stone-800 border border-stone-700 rounded-xl px-3.5 py-2.5">
        <label class="flex items-center gap-2 text-stone-300 px-2">
            <input type="checkbox" name="is_featured" value="1">
            <span>Hero Bestseller</span>
        </label>
    </form>
</section>

            <!-- Live Menu Price & Stock Table -->
            <section class="bg-stone-900 border border-stone-800 rounded-2xl overflow-hidden">
                <div class="p-5 border-b border-stone-800">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-amber-400">3. Live Menu Prices &amp; Stock Control</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-stone-950 text-stone-400 uppercase text-[11px] border-b border-stone-800">
                            <tr>
                                <th class="px-5 py-3">Item</th>
                                <th class="px-5 py-3">Category</th>
                                <th class="px-5 py-3">Price (RM) &amp; Availability</th>
                                <th class="px-5 py-3 text-right">Remove</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-800">
                            @foreach($items as $item)
                                <tr>
                                    <td class="px-5 py-3.5 font-semibold text-white">{{ $item->name }}</td>
                                    <td class="px-5 py-3.5 text-stone-400">{{ $item->category }}</td>
                                    <td class="px-5 py-3.5">
                                        <form action="/admin/items/{{ $item->id }}" method="POST" class="flex flex-wrap items-center gap-3">
                                            @csrf
                                            <input type="number" step="0.10" name="price" value="{{ $item->price }}"
                                                class="w-24 bg-stone-800 border border-stone-700 rounded-lg px-2.5 py-1.5 text-white">
                                            <label class="flex items-center gap-1.5 text-stone-300">
                                                <input type="checkbox" name="is_available" value="1" {{ $item->is_available ? 'checked' : '' }}>
                                                <span>In Stock</span>
                                            </label>
                                            <button type="submit" class="bg-stone-800 hover:bg-stone-700 border border-stone-700 px-3 py-1.5 rounded-lg font-semibold transition">
                                                Update
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <form action="/admin/items/{{ $item->id }}" method="POST" onsubmit="return confirm('Delete this item?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-400 hover:text-rose-300">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    @endif
</body>
</html>