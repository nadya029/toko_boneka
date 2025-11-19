<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
    // Sample product data. Replace with real Product model queries later.
    // Include an 'id' so products can be referenced in a simple session-based cart.
    $products = [
        ['id' => 1, 'title' => 'Boneka Sleepy Snuggle', 'price' => 85000, 'image' => 'images/sleepy.jpg', 'sale' => true],
        ['id' => 2, 'title' => 'Boneka Mini Pottah', 'price' => 200000, 'image' => 'images/mini.jpg', 'sale' => false],
        ['id' => 3, 'title' => 'Boneka Peppy Zippy', 'price' => 225000, 'image' => 'images/peppy.jpg', 'sale' => false],
        ['id' => 4, 'title' => 'Boneka Cheerful Sunny', 'price' => 300000, 'image' => 'images/sunny.jpg', 'sale' => false],
        ['id' => 5, 'title' => 'Boneka Dollie Cozy', 'price' => 175000, 'image' => 'images/dollie.jpg', 'sale' => true],
        ['id' => 6, 'title' => 'Boneka Happy Nino', 'price' => 95000, 'image' => 'images/nino.jpg', 'sale' => true],
    ];

            // Basic search: read q from query string and filter by title (case-insensitive)
            $q = trim($request->query('q', ''));
            if ($q !== '') {
                $products = array_values(array_filter($products, function ($p) use ($q) {
                    return stripos($p['title'], $q) !== false;
                }));
            }

        return view('auth.dashboard', compact('products'));
    }
}
 