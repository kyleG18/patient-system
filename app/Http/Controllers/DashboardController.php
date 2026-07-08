<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Prescription;

class DashboardController extends Controller
{
    public function index()
    {
        $patientCount = Patient::count();
        $doctorCount = Doctor::count();
        $prescriptionCount = Prescription::count();
        $recentPrescriptions = Prescription::with(['patient', 'doctor'])->latest()->take(5)->get();

        return view('dashboard', compact('patientCount', 'doctorCount', 'prescriptionCount', 'recentPrescriptions'));
    }
}
