<?php

namespace App\Http\Controllers;

use App\Models\Criteria;
use Illuminate\Http\Request;

class CriteriaController extends Controller
{
    public function index()
    {
        $criteria = Criteria::all();
        return view('criteria.index', compact('criteria'));
    }

    public function create()
    {
        return view('criteria.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:criteria',
            'name' => 'required',
            'type' => 'required|in:benefit,cost',
            'weight' => 'nullable|numeric|min:0|max:1',
            'description' => 'nullable',
        ]);

        Criteria::create($validated);
        return redirect()->route('criteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan');
    }

    public function edit(Criteria $criteria)
    {
        return view('criteria.edit', compact('criteria'));
    }

    public function update(Request $request, Criteria $criteria)
    {
        $validated = $request->validate([
            'code' => 'required|unique:criteria,code,' . $criteria->id,
            'name' => 'required',
            'type' => 'required|in:benefit,cost',
            'weight' => 'nullable|numeric|min:0|max:1',
            'description' => 'nullable',
        ]);

        $criteria->update($validated);
        return redirect()->route('criteria.index')
            ->with('success', 'Kriteria berhasil diupdate');
    }

    public function destroy(Criteria $criteria)
    {
        $criteria->delete();
        return redirect()->route('criteria.index')
            ->with('success', 'Kriteria berhasil dihapus');
    }
}
