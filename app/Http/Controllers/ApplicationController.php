<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Period;
use App\Models\Student;
use App\Models\Criteria;
use App\Models\Assessment;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::with(['student', 'period'])
            ->latest()
            ->paginate(10);
        return view('applications.index', compact('applications'));
    }

    public function create()
    {
        $periods = Period::where('status', 'open')->get();
        $students = Student::where('is_active', true)->get();
        return view('applications.create', compact('periods', 'students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'period_id' => 'required|exists:periods,id',
            'student_id' => 'required|exists:students,id',
            'application_date' => 'required|date',
            'notes' => 'nullable',
        ]);

        $validated['status'] = 'pending';
        
        Application::create($validated);
        return redirect()->route('applications.index')
            ->with('success', 'Pendaftaran beasiswa berhasil');
    }

    public function edit(Application $application)
    {
        $periods = Period::all();
        $students = Student::where('is_active', true)->get();
        return view('applications.edit', compact('application', 'periods', 'students'));
    }

    public function update(Request $request, Application $application)
    {
        $validated = $request->validate([
            'period_id' => 'required|exists:periods,id',
            'student_id' => 'required|exists:students,id',
            'application_date' => 'required|date',
            'status' => 'required|in:pending,approved,rejected',
            'notes' => 'nullable',
        ]);

        $application->update($validated);
        return redirect()->route('applications.index')
            ->with('success', 'Data pendaftaran berhasil diupdate');
    }

    public function assess(Application $application)
    {
        $criteria = Criteria::where('is_active', true)->get();
        $assessments = $application->assessments->keyBy('criteria_id');
        
        return view('applications.assess', compact('application', 'criteria', 'assessments'));
    }

    public function storeAssessment(Request $request, Application $application)
    {
        $criteria = Criteria::where('is_active', true)->get();
        
        foreach ($criteria as $criterion) {
            $value = $request->input('criteria.' . $criterion->id);
            
            if ($value !== null) {
                Assessment::updateOrCreate(
                    [
                        'application_id' => $application->id,
                        'criteria_id' => $criterion->id,
                    ],
                    ['value' => $value]
                );
            }
        }

        return redirect()->route('applications.index')
            ->with('success', 'Penilaian berhasil disimpan');
    }

    public function destroy(Application $application)
    {
        $application->delete();
        return redirect()->route('applications.index')
            ->with('success', 'Data pendaftaran berhasil dihapus');
    }
}
