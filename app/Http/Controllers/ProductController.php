<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($id)
    {
        // Prefer session-backed admin products so admin edits appear on product pages
        $products = session('admin_products', null);

        if (!is_array($products) || count($products) === 0) {
            // fallback sample set
            $products = [
                ['id' => 1, 'title' => 'Boneka Sleepy Snuggle', 'price' => 85000, 'image' => 'images/sleepy.jpg', 'sale' => true, 'sold' => '850', 'description' => 'Boneka lembut ukuran sedang, cocok untuk tidur.'],
                ['id' => 2, 'title' => 'Boneka Mini Pottah', 'price' => 200000, 'image' => 'images/mini.jpg', 'sale' => false, 'sold' => '1.2k', 'description' => 'Mini Pottah lucu, ideal untuk koleksi.'],
                ['id' => 3, 'title' => 'Boneka Peppy Zippy', 'price' => 225000, 'image' => 'images/peppy.jpg', 'sale' => false, 'sold' => '980', 'description' => 'Peppy Zippy dengan warna cerah dan bahan berkualitas.'],
                ['id' => 4, 'title' => 'Boneka Cheerful Sunny', 'price' => 300000, 'image' => 'images/sunny.jpg', 'sale' => false, 'sold' => '420', 'description' => 'Sunny, boneka besar yang sangat menggemaskan.'],
                ['id' => 5, 'title' => 'Boneka Dollie Cozy', 'price' => 175000, 'image' => 'images/dollie.jpg', 'sale' => true, 'sold' => '2.1k', 'description' => 'Dollie Cozy, nyaman untuk dipeluk anak-anak.'],
                ['id' => 6, 'title' => 'Boneka Happy Nino', 'price' => 95000, 'image' => 'images/nino.jpg', 'sale' => true, 'sold' => '670', 'description' => 'Happy Nino dengan ekspresi lucu.'],
                ['id' => 7, 'title' => 'Boneka Orange Poodle', 'price' => 250000, 'image' => 'images/orange.png', 'sale' => true, 'sold' => '120', 'description' => 'Flash Star kecil, cocok untuk flash sale.'],
                ['id' => 8, 'title' => 'Boneka Orange Poodle Hat', 'price' => 15000, 'image' => 'images/hat.png', 'sale' => true, 'sold' => '300', 'description' => 'Flash Moon lembut dan menggemaskan.'],
            ];
        }

        $product = null;
        foreach ($products as $p) {
            if ((int)$p['id'] === (int)$id) {
                $product = $p;
                break;
            }
        }

        if (!$product) {
            abort(404);
        }

        return view('product.detail', compact('product'));
    }
}
