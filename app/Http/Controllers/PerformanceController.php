<?php

namespace App\Http\Controllers;

use App\Models\Performance;
use App\Models\Play;
use App\Models\Actor;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    public function index()
    {
        $performances = Performance::with('play')->latest()->paginate(10);
        return view('performances.index', compact('performances'));
    }

    public function create()
    {
        $plays = Play::all();
        $actors = Actor::all();
        return view('performances.create', compact('plays','actors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'play_id'=>'required|exists:plays,id',
            'starts_at'=>'required|date',
            'venue'=>'nullable|string|max:255',
            'available_seats'=>'required|integer',
            'ticket_price'=>'required|numeric',
            'actors' => 'array',
            'actors.*' => 'exists:actors,id',
            'role_names' => 'array',
        ]);

        $actors = $request->input('actors', []);
        $roleNames = $request->input('role_names', []);

        $performance = Performance::create($data);

        // attach actors with pivot data
        foreach ($actors as $i => $actorId) {
            $role = $roleNames[$i] ?? null;
            $performance->actors()->attach($actorId, ['role_name'=>$role]);
        }

        return redirect()->route('performances.index')->with('success','Performance created.');
    }

    public function show(Performance $performance)
    {
        $performance->load('play','actors');
        return view('performances.show', compact('performance'));
    }

    public function edit(Performance $performance)
    {
        $plays = Play::all();
        $actors = Actor::all();
        $performance->load('actors');
        return view('performances.edit', compact('performance','plays','actors'));
    }

    public function update(Request $request, Performance $performance)
    {
        $data = $request->validate([
            'play_id'=>'required|exists:plays,id',
            'starts_at'=>'required|date',
            'venue'=>'nullable|string|max:255',
            'available_seats'=>'required|integer',
            'ticket_price'=>'required|numeric',
            'actors' => 'array',
            'actors.*' => 'exists:actors,id',
            'role_names' => 'array',
        ]);

        $actors = $request->input('actors', []);
        $roleNames = $request->input('role_names', []);

        $performance->update($data);

        // sync actors with pivot role_name
        $syncData = [];
        foreach ($actors as $i => $actorId) {
            $syncData[$actorId] = ['role_name' => $roleNames[$i] ?? null];
        }
        $performance->actors()->sync($syncData);

        return redirect()->route('performances.index')->with('success','Performance updated.');
    }

    public function destroy(Performance $performance)
    {
        $performance->delete();
        return redirect()->route('performances.index')->with('success','Performance deleted.');
    }
}
