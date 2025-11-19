<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        // Re-use same sample product list as DashboardController for quick metrics
        $products = [
            ['id' => 1, 'title' => 'Boneka Sleepy Snuggle', 'price' => 85000, 'image' => 'images/sleepy.jpg', 'sale' => true],
            ['id' => 2, 'title' => 'Boneka Mini Pottah', 'price' => 200000, 'image' => 'images/mini.jpg', 'sale' => false],
            ['id' => 3, 'title' => 'Boneka Peppy Zippy', 'price' => 225000, 'image' => 'images/peppy.jpg', 'sale' => false],
            ['id' => 4, 'title' => 'Boneka Cheerful Sunny', 'price' => 300000, 'image' => 'images/sunny.jpg', 'sale' => false],
            ['id' => 5, 'title' => 'Boneka Dollie Cozy', 'price' => 175000, 'image' => 'images/dollie.jpg', 'sale' => true],
            ['id' => 6, 'title' => 'Boneka Happy Nino', 'price' => 95000, 'image' => 'images/nino.jpg', 'sale' => true],
            ['id' => 7, 'title' => 'Flash: Star Plush', 'price' => 99000, 'image' => 'images/flash1.jpg', 'sale' => true],
            ['id' => 8, 'title' => 'Flash: Moon Plush', 'price' => 120000, 'image' => 'images/flash2.jpg', 'sale' => true],
        ];

        $totalProducts = count($products);
        $cart = session('cart', []);
        $cartCount = array_sum(array_map(function($i){ return $i['qty'] ?? 0; }, $cart));
        $lastOrder = session('last_order');
        $claimed = session('claimed_vouchers', []);
        $favorites = session('favorites', []);

        // Map favorite ids to product details where possible
        $favoriteProducts = array_values(array_filter($products, function($p) use ($favorites) {
            return in_array($p['id'], $favorites);
        }));

        return view('admin.dashboard', compact('totalProducts','cartCount','lastOrder','claimed','favoriteProducts'));
    }

    // Helper to load product list (session-backed, fallback to sample)
    protected function loadProducts()
    {
        $defaults = [
            ['id' => 1, 'title' => 'Boneka Sleepy Snuggle', 'price' => 85000, 'image' => 'images/sleepy.jpg', 'sale' => true, 'description' => 'Boneka lembut ukuran sedang, cocok untuk tidur.' ],
            ['id' => 2, 'title' => 'Boneka Mini Pottah', 'price' => 200000, 'image' => 'images/mini.jpg', 'sale' => false, 'description' => 'Mini Pottah lucu, ideal untuk koleksi.' ],
            ['id' => 3, 'title' => 'Boneka Peppy Zippy', 'price' => 225000, 'image' => 'images/peppy.jpg', 'sale' => false, 'description' => 'Peppy Zippy dengan warna cerah dan bahan berkualitas.' ],
            ['id' => 4, 'title' => 'Boneka Cheerful Sunny', 'price' => 300000, 'image' => 'images/sunny.jpg', 'sale' => false, 'description' => 'Sunny, boneka besar yang sangat menggemaskan.' ],
            ['id' => 5, 'title' => 'Boneka Dollie Cozy', 'price' => 175000, 'image' => 'images/dollie.jpg', 'sale' => true, 'description' => 'Dollie Cozy, nyaman untuk dipeluk anak-anak.' ],
            ['id' => 6, 'title' => 'Boneka Happy Nino', 'price' => 95000, 'image' => 'images/nino.jpg', 'sale' => true, 'description' => 'Happy Nino dengan ekspresi lucu.' ],
            ['id' => 7, 'title' => 'Flash: Star Plush', 'price' => 99000, 'image' => 'images/flash1.jpg', 'sale' => true, 'description' => 'Flash Star kecil, cocok untuk flash sale.' ],
            ['id' => 8, 'title' => 'Flash: Moon Plush', 'price' => 120000, 'image' => 'images/flash2.jpg', 'sale' => true, 'description' => 'Flash Moon lembut dan menggemaskan.' ],
        ];

        $stored = session('admin_products');
        if (is_array($stored) && count($stored)) {
            return $stored;
        }

        // initialize session with defaults for demo
        session(['admin_products' => $defaults]);
        return $defaults;
    }

    public function products(Request $request)
    {
        $products = $this->loadProducts();
        return view('admin.products', compact('products'));
    }

    public function createProduct(Request $request)
    {
        return view('admin.product_form', ['product' => null]);
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|string|max:255',
            'sale' => 'nullable',
        ]);

        $products = $this->loadProducts();
        $ids = array_column($products, 'id');
        $nextId = $ids ? max($ids) + 1 : 1;
        $new = [
            'id' => $nextId,
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'price' => (int) $data['price'],
            'image' => $data['image'] ?? 'images/placeholder.jpg',
            'sale' => !empty($data['sale']),
        ];

        $products[] = $new;
        session(['admin_products' => $products]);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil ditambahkan (demo).');
    }

    public function editProduct(Request $request, $id)
    {
        $products = $this->loadProducts();
        $product = null;
        foreach ($products as $p) { if ($p['id'] == $id) { $product = $p; break; } }
        if (!$product) {
            return redirect()->route('admin.products')->with('error', 'Produk tidak ditemukan');
        }
        return view('admin.product_form', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|string|max:255',
            'sale' => 'nullable',
        ]);

        $products = $this->loadProducts();
        foreach ($products as $i => $p) {
            if ($p['id'] == $id) {
                $products[$i]['title'] = $data['title'];
                $products[$i]['description'] = $data['description'] ?? ($p['description'] ?? '');
                $products[$i]['price'] = (int)$data['price'];
                $products[$i]['image'] = $data['image'] ?? $p['image'];
                $products[$i]['sale'] = !empty($data['sale']);
                break;
            }
        }

        session(['admin_products' => $products]);
        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui (demo).');
    }

    public function deleteProduct(Request $request, $id)
    {
        $products = $this->loadProducts();
        $products = array_values(array_filter($products, function($p) use ($id) { return $p['id'] != $id; }));
        session(['admin_products' => $products]);
        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus (demo).');
    }

    // List users (from real users table)
    public function users(Request $request)
    {
        $users = User::orderBy('id', 'desc')->get();
        return view('admin.users', compact('users'));
    }

    // Delete user (simple demo, will delete from DB)
    public function deleteUser(Request $request, $id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
            return redirect()->route('admin.users')->with('success', 'User dihapus.');
        }
        return redirect()->route('admin.users')->with('error', 'User tidak ditemukan.');
    }

    public function features(Request $request)
    {
        // Placeholder page describing available admin features and quick links
        return view('admin.features');
    }
}
