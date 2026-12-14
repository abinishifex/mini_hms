<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'doctorsCount'      => Doctor::count(),
            'patientsCount'     => Patient::count(),
            'appointmentsCount' => Appointment::count(),
        ]);
    }
}
    