<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SeriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Series::query();

        // Якщо користувач щось ввів у пошук
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }
    
        $series = $query->get();
    
    
        $totalSeries = \App\Models\Series::count();
    $totalNews = \App\Models\Announcement::count();
    $siteRating = round(\App\Models\Rating::avg('score'), 1) ?: '0.0';
        
      return view('series.index', compact('series', 'totalSeries', 'totalNews', 'siteRating'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('series.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Валідація (додаємо перевірку на картинку)
    $validatedData = $request->validate([
        'title' => 'required',
        'description' => 'required',
        'streaming_service' => 'required',
        'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // макс 2МБ
    ]);

    // 2. Логіка завантаження файлу
    if ($request->hasFile('poster')) {
        // Зберігаємо в папку 'posters' у public storage
        $path = $request->file('poster')->store('posters', 'public');
        $validatedData['poster'] = $path; // Зберігаємо шлях у БД
    }

    \App\Models\Series::create($validatedData);

    return redirect()->route('series.index')->with('success', 'Серіал додано!');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $series = \App\Models\Series::with('announcements')->findOrFail($id); 
        return view('series.show', compact('series'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $series = \App\Models\Series::findOrFail($id);

        $validatedData = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'streaming_service' => 'required',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        if ($request->hasFile('poster')) {
            // Видаляємо старий постер, якщо він був
            if ($series->poster) {
                Storage::disk('public')->delete($series->poster);
            }
            
            $path = $request->file('poster')->store('posters', 'public');
            $validatedData['poster'] = $path;
        }
    
        $series->update($validatedData);
    
        return redirect()->route('series.show', $series->id)->with('success', 'Оновлено!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $series = \App\Models\Series::findOrFail($id); 
        $series->delete(); 
    
        return redirect('/')->with('success', 'Серіал видалено!');
    }
}
