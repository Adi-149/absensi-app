<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Shift;
use Illuminate\Support\Facades\Auth;

class ShiftController extends Controller
{
    public function index()
    {
        if (!Auth::user()->isAdmin()) abort(403);
        $shifts = Shift::all();
        return view('shifts.index', compact('shifts'));
    }

    public function create()
    {
        if (!Auth::user()->isAdmin()) abort(403);
        return view('shifts.create');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) abort(403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time' => 'required',
            'late_threshold' => 'nullable',
        ]);

        Shift::create($validated);
        return redirect()->route('shifts.index')->with('success', 'Shift berhasil dibuat.');
    }

    public function edit(Shift $shift)
    {
        if (!Auth::user()->isAdmin()) abort(403);
        return view('shifts.edit', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        if (!Auth::user()->isAdmin()) abort(403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time' => 'required',
            'late_threshold' => 'nullable',
        ]);

        $shift->update($validated);
        return redirect()->route('shifts.index')->with('success', 'Shift berhasil diperbarui.');
    }

    public function destroy(Shift $shift)
    {
        if (!Auth::user()->isAdmin()) abort(403);
        $shift->delete();
        return redirect()->route('shifts.index')->with('success', 'Shift berhasil dihapus.');
    }
}
