<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    private function bootDefaults(): StoreSetting
    {
        $setting = StoreSetting::first();
        if (!$setting) {
            $setting = StoreSetting::create([
                'shop_name' => 'Kopi & Crumb',
                'tagline' => 'Freshly Brewed & Baked Daily in SS2, Petaling Jaya',
                'hours' => 'Daily • 8:00 AM – 10:00 PM',
                'is_open' => true,
                'whatsapp' => '60162936779',
                'address' => 'No. 42, Jalan SS 2/66, 47300 Petaling Jaya, Selangor',
            ]);
        }

        if (MenuItem::count() === 0) {
            MenuItem::insert([
                [
                    'name' => 'Gula Melaka Iced Latte',
                    'category' => 'Signature Coffee',
                    'description' => 'Double-shot Liberica blend layered with smoky Melaka palm sugar and chilled fresh milk.',
                    'price' => 13.00,
                    'image' => 'images/iced-latte.jpg',
                    'is_featured' => true,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Uji Matcha Cloud Latte',
                    'category' => 'Signature Coffee',
                    'description' => 'Ceremonial Kyoto matcha whisked to order over creamy milk and crystal ice.',
                    'price' => 14.50,
                    'image' => 'images/matcha.jpg',
                    'is_featured' => false,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'French Butter Croissant',
                    'category' => 'Artisan Bakes',
                    'description' => '27-layer laminated pastry baked every morning at 7 AM until golden and crisp.',
                    'price' => 9.50,
                    'image' => 'images/croissant.jpg',
                    'is_featured' => true,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Nasi Lemak Ayam Berempah',
                    'category' => 'Local Favorites',
                    'description' => 'Fragrant santan rice served on banana leaf with spiced fried chicken, house sambal, and crispy anchovies.',
                    'price' => 16.90,
                    'image' => 'images/local-dish.jpg',
                    'is_featured' => true,
                    'is_available' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        return $setting;
    }

    public function index()
    {
        $setting = $this->bootDefaults();
        $items = MenuItem::orderByDesc('is_featured')->orderBy('id')->get();
        $featured = $items->where('is_featured', true)->first() ?? $items->first();

        return view('shop.index', compact('setting', 'items', 'featured'));
    }

    public function admin()
    {
        $setting = $this->bootDefaults();
        $items = MenuItem::latest()->get();

        return view('shop.admin', compact('setting', 'items'));
    }

    public function login(Request $request)
    {
        if ($request->pin === '2026') {
            session(['shop_admin' => true]);
            return redirect('/admin');
        }

        return back()->with('error', 'Invalid owner PIN.');
    }

    public function logout()
    {
        session()->forget('shop_admin');
        return redirect('/admin');
    }

    public function updateSettings(Request $request)
    {
        abort_unless(session('shop_admin'), 403);
        $setting = $this->bootDefaults();

        $setting->update([
            'shop_name' => $request->input('shop_name', $setting->shop_name),
            'tagline' => $request->input('tagline', $setting->tagline),
            'hours' => $request->input('hours', $setting->hours),
            'whatsapp' => $request->input('whatsapp', $setting->whatsapp),
            'address' => $request->input('address', $setting->address),
            'is_open' => $request->boolean('is_open'),
        ]);

        return back()->with('success', 'Storefront details updated live!');
    }

    public function storeItem(Request $request)
{
    abort_unless(session('shop_admin'), 403);

    $data = $request->validate([
        'name' => 'required|string|max:100',
        'category' => 'required|string|max:60',
        'description' => 'nullable|string|max:250',
        'price' => 'required|numeric|min:0',
        'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
    ]);

    $path = $request->file('photo')->store('menu', 'public');

    MenuItem::create([
        'name' => $data['name'],
        'category' => $data['category'],
        'description' => $data['description'] ?? null,
        'price' => $data['price'],
        'image' => 'storage/' . $path,
        'is_featured' => $request->boolean('is_featured'),
        'is_available' => true,
    ]);

    return back()->with('success', "Added {$data['name']} with uploaded photo to the live menu.");
}

    public function updateItem(Request $request, MenuItem $item)
    {
        abort_unless(session('shop_admin'), 403);

        $item->update([
            'price' => $request->input('price', $item->price),
            'is_available' => $request->boolean('is_available'),
        ]);

        return back()->with('success', "Updated {$item->name}.");
    }

    public function destroyItem(MenuItem $item)
    {
        abort_unless(session('shop_admin'), 403);
        $item->delete();

        return back()->with('success', 'Menu item deleted.');
    }
}