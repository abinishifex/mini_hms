
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    // INDEX
    public function index(): View
    {
        $appointments = Appointment::with(['doctor', 'patient'])
            ->latest()
            ->paginate(10);

        $viewName = 'appointments.index';

        return view($viewName, compact('appointments'));
    }

    // CREATE
    public function create(): View
    {
        $doctors = Doctor::orderBy('name')->get();
        $patients = Patient::orderBy('name')->get();
        $viewName = 'appointments.create';

        return view($viewName, compact('doctors', 'patients'));
    }

    // STORE
    public function store(Request $request): RedirectResponse
    {
        $validationRules = [
            'doctor_id' => 'required|exists:doctors,id',
            'patient_id' => 'required|exists:patients,id',
            'appointment_date' => 'required|date',
            'notes' => 'nullable|string',
        ];

        $validatedData = $request->validate($validationRules);

        $validatedData['status'] = 'pending';

        DB::transaction(function () use ($validatedData) {
            Appointment::create($validatedData);
        });

        $redirectRoute = route('appointments.index');
        $successMessage = 'Appointment created successfully.';

        return redirect($redirectRoute)->with('success', $successMessage);
    }

    // EDIT
    public function edit(Appointment $appointment): View
    {
        $doctors = Doctor::orderBy('name')->get();
        $patients = Patient::orderBy('name')->get();
        $viewName = 'appointments.edit';

        return view($viewName, compact('appointment', 'doctors', 'patients'));
    }

    // UPDATE
    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $validationRules = [
            'doctor_id' => 'required|exists:doctors,id',
            'patient_id' => 'required|exists:patients,id',
            'appointment_date' => 'required|date',
            'status' => 'required|in:pending,completed,cancelled',
            'notes' => 'nullable|string',
        ];

        $validatedData = $request->validate($validationRules);

        DB::transaction(function () use ($appointment, $validatedData) {
            $appointment->update($validatedData);
        });

        $redirectRoute = route('appointments.index');
        $successMessage = 'Appointment updated successfully.';

        return redirect($redirectRoute)->with('success', $successMessage);
    }

    // DESTROY
    public function destroy(Appointment $appointment): RedirectResponse
    {
        DB::transaction(function () use ($appointment) {
            $appointment->delete();
        });

        $redirectRoute = route('appointments.index');
        $successMessage = 'Appointment deleted successfully.';

        return redirect($redirectRoute)->with('success', $successMessage);
    }
}
