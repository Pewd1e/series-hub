<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function store(Request $request, $series_id)
    {
        $request->validate([
            'headline' => 'required',
            'content' => 'required',
        ]);

        $announcement = new Announcement();
        $announcement->series_id = $series_id;
        $announcement->headline = $request->headline;
        $announcement->content = $request->content;
        $announcement->save();

        return back()->with('success', 'Новину додано!');
    }
}
