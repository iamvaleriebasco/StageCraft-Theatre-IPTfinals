<?php

namespace App\Http\Controllers;

use App\Models\Actor;
use Illuminate\Http\Request;

class ActorController extends Controller
{
    public function index()
    {
        $actors = Actor::latest()->paginate(10);
        return view('actors.index', compact('actors'));
    }

    public function create()
    {
        return view('actors.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name'=>'required|string|max:255',
            'last_name'=>'nullable|string|max:255',
            'birth_date'=>'nullable|date',
            'phone'=>'nullable|string',
            'email'=>'nullable|email',
            'bio'=>'nullable|string',
        ]);

        Actor::create($data);
        return redirect()->route('actors.index')->with('success','Actor created.');
    }

    public function show(Actor $actor)
    {
        return view('actors.show', compact('actor'));
    }

    public function edit(Actor $actor)
    {
        return view('actors.edit', compact('actor'));
    }

    public function update(Request $request, Actor $actor)
    {
        $data = $request->validate([
            'first_name'=>'required|string|max:255',
            'last_name'=>'nullable|string|max:255',
            'birth_date'=>'nullable|date',
            'phone'=>'nullable|string',
            'email'=>'nullable|email',
            'bio'=>'nullable|string',
        ]);

        $actor->update($data);
        return redirect()->route('actors.index')->with('success','Actor updated.');
    }

    public function destroy(Actor $actor)
    {
        $actor->delete();
        return redirect()->route('actors.index')->with('success','Actor deleted.');
    }
}
