<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request)
    {
        $id = (int) $request->input('id');
        $favorites = session('favorites', []);

        if (in_array($id, $favorites)) {
            $favorites = array_values(array_filter($favorites, function ($v) use ($id) { return $v !== $id; }));
            $favorited = false;
        } else {
            $favorites[] = $id;
            $favorited = true;
        }

        session(['favorites' => $favorites]);

        if ($request->ajax()) {
            return response()->json(['favorited' => $favorited, 'id' => $id]);
        }

        return back();
    }
}
