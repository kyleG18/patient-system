<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('patients.index', compact('patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_number' => 'required|unique:patients',
            'firstname' => 'required',
            'lastname' => 'required',
            'birthday' => 'required|date',
            'gender' => 'required'
        ]);

        Patient::create($request->all());
        return redirect()->back()->with('success', 'Patient added successfully!');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->back()->with('success', 'Patient deleted successfully!');
    }
}
