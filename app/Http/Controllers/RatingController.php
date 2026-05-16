<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, $series_id)
    {
        $request->validate(['score' => 'required|integer|min:1|max:5']);

        Rating::updateOrCreate(
            ['series_id' => $series_id, 'user_id' => auth()->id()],
            ['score' => $request->score]
        );

        return back()->with('success', 'Дякуємо за оцінку!');
    }
}