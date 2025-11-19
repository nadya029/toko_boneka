<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FlashSaleController extends Controller
{
    public function index()
    {
        $products = [
            [
                'id' => 7,
                'title' => 'Boneka Orange Poodle',
                'price' => 250000,
                'original_price' => 300000,
                'image' => 'images/orange.png', // pastikan file ini ada di public/images/
                'badge' => 'Trending',
                'progress' => 0.65,
                'timer' => '02:55:53',
            ],
            [
                'id' => 8,
                'title' => 'Boneka Orange Poodle Hat',
                'price' => 15000,
                'original_price' => 300000,
                'image' => 'images/hat.png', // pastikan file ini juga di public/images/
                'badge' => '95%',
                'progress' => 0.95,
                'timer' => '02:55:53',
            ],
        ];

        return view('flashsale', compact('products'));
    }
}
