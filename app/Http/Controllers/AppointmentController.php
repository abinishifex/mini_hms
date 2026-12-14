<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;.
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    //.............. Index ..............

    public function index(): View
    {
        //......... Fetch Records .........
        $appointments = Appointment::with(['doctor', 'patient'])->latest()->paginate(10);
        $viewName     = 'appointments.index';

        return view($viewName, compact('appointments'));
    }

    //.............. Create ..............

    public function create(): View
    {
        //......... Fetch Relations .........
        $doctors  = Doctor::orderBy('name')->get();
        $patients = Patient::orderBy('name')->get();
        $viewName = 'appointments.create';

        return view($viewName, compact('doctors', 'patients'));
    }

    //.............. Store ..............

    public function store(Request $request): RedirectResponse
    {
        //......... Validation .........
        $validationRules = [
            'doctor_id'        => 'required|exists:doctors,id',
            'patient_id'       => 'required|exists:patients,id',
            'appointment_date' => 'required|date',
            'notes'            => 'nullable|string',
        ];

        $validatedData = $request->validate($validationRules);

        //......... Default Status .........
        $validatedData['status'] = 'pending';

        //......... Database Transaction .........
        DB::transaction(function () use ($validatedData) {
            Appointment::create($validatedData);
        });

        //......... Redirect .........
        $redirectRoute  = route('appointments.index');
        $successMessage = 'Appointment created successfully.';

        return redirect($redirectRoute)->with('success', $successMessage);
    }

    //.............. Edit ..............

    public function edit(Appointment $appointment): View
    {
        //......... Fetch Relations .........
        $doctors  = Doctor::orderBy('name')->get();
        $patients = Patient::orderBy('name')->get();
        $viewName = 'appointments.edit';

        return view($viewName, compact('appointment', 'doctors', 'patients'));
    }

    //.............. Update ..............

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        //......... Validation .........
        $validationRules = [
            'doctor_id'        => 'required|exists:doctors,id',
            'patient_id'       => 'required|exists:patients,id',
            'appointment_date' => 'required|date',
            'status'           => 'required|in:pending,completed,cancelled',
            'notes'            => 'nullable|string',
        ];

        $validatedData = $request->validate($validationRules);

        //......... Database Transaction .........
        DB::transaction(function () use ($appointment, $validatedData) {
            $appointment->update($validatedData);
        });

        //......... Redirect .........
        $redirectRoute  = route('appointments.index');
        $successMessage = 'Appointment updated successfully.';

        return redirect($redirectRoute)->with('success', $successMessage);
    }

    //.............. Destroy ..............

    public function destroy(Appointment $appointment): RedirectResponse
    {
        //......... Database Transaction .........
        DB::transaction(function () use ($appointment) {
            $appointment->delete();
        });

        //......... Redirect .........
        $redirectRoute  = route('appointments.index');
        $successMessage = 'Appointment deleted successfully.';

        return redirect($redirectRoute)->with('success', $successMessage);
    }
}
