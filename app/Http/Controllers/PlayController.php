<?php

namespace App\Http\Controllers;

use App\Models\Play;
use Illuminate\Http\Request;

class PlayController extends Controller
{
    public function index()
    {
        $plays = Play::latest()->paginate(8);
        return view('plays.index', compact('plays'));
    }

    public function create()
    {
        return view('plays.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required|string|max:255',
            'author'=>'nullable|string|max:255',
            'description'=>'nullable|string',
            'duration_minutes'=>'required|integer',
            'genre'=>'nullable|string|max:100'
        ]);

        Play::create($data);
        return redirect()->route('plays.index')->with('success','Play created.');
    }

    public function show(Play $play)
    {
        return view('plays.show', compact('play'));
    }

    public function edit(Play $play)
    {
        return view('plays.edit', compact('play'));
    }

    public function update(Request $request, Play $play)
    {
        $data = $request->validate([
            'title'=>'required|string|max:255',
            'author'=>'nullable|string|max:255',
            'description'=>'nullable|string',
            'duration_minutes'=>'required|integer',
            'genre'=>'nullable|string|max:100'
        ]);
        $play->update($data);
        return redirect()->route('plays.index')->with('success','Play updated.');
    }

    public function destroy(Play $play)
    {
        $play->delete();
        return redirect()->route('plays.index')->with('success','Play deleted.');
    }
}
