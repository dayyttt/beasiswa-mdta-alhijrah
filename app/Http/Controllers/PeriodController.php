<?php

namespace App\Http\Controllers;

use App\Models\Period;
use Illuminate\Http\Request;

class PeriodController extends Controller
{
    public function index()
    {
        $periods = Period::latest()->paginate(10);
        return view('periods.index', compact('periods'));
    }

    public function create()
    {
        return view('periods.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'year' => 'required|integer',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'quota' => 'required|integer|min:1',
            'status' => 'required|in:draft,open,closed',
            'description' => 'nullable',
        ]);

        Period::create($validated);
        return redirect()->route('periods.index')
            ->with('success', 'Periode beasiswa berhasil ditambahkan');
    }

    public function edit(Period $period)
    {
        return view('periods.edit', compact('period'));
    }

    public function update(Request $request, Period $period)
    {
        $validated = $request->validate([
            'name' => 'required',
            'year' => 'required|integer',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'quota' => 'required|integer|min:1',
            'status' => 'required|in:draft,open,closed',
            'description' => 'nullable',
        ]);

        $period->update($validated);
        return redirect()->route('periods.index')
            ->with('success', 'Periode beasiswa berhasil diupdate');
    }

    public function destroy(Period $period)
    {
        $period->delete();
        return redirect()->route('periods.index')
            ->with('success', 'Periode beasiswa berhasil dihapus');
    }
}
