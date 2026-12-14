<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DoctorController extends Controller
{
    //.............. Index ..............

    public function index(): View
    {
        //......... Fetch Records .........
        $doctors  = Doctor::orderBy('name')->get();
        $viewName = 'doctors.index';

        return view($viewName, compact('doctors'));
    }

    //.............. Create ..............

    public function create(): View
    {
        $viewName = 'doctors.create';

        return view($viewName);
    }

    //.............. Store ..............

    public function store(Request $request): RedirectResponse
    {
        //......... Validation .........
        $validationRules = [
            'name'           => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone'          => 'required|string|max:30',
            'email'          => 'required|email|unique:doctors,email',
        ];

        $validatedData = $request->validate($validationRules);

        //......... Database Transaction .........
        DB::transaction(function () use ($validatedData) {
            Doctor::create($validatedData);
        });

        //......... Redirect .........
        $redirectRoute  = route('doctors.index');
        $successMessage = 'Doctor created successfully.';

        return redirect($redirectRoute)->with('success', $successMessage);
    }

    //.............. Edit ..............

    public function edit(Doctor $doctor): View
    {
        $viewName = 'doctors.edit';

        return view($viewName, compact('doctor'));
    }

    //.............. Update ..............

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        //......... Validation .........
        $validationRules = [
            'name'           => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone'          => 'required|string|max:30',
            'email'          => 'required|email|unique:doctors,email,' . $doctor->id,
        ];

        $validatedData = $request->validate($validationRules);

        //......... Database Transaction .........
        DB::transaction(function () use ($doctor, $validatedData) {
            $doctor->update($validatedData);
        });

        //......... Redirect .........
        $redirectRoute  = route('doctors.index');
        $successMessage = 'Doctor updated successfully.';

        return redirect($redirectRoute)->with('success', $successMessage);
    }

    //.............. Destroy ..............

    public function destroy(Doctor $doctor): RedirectResponse
    {
        //......... Database Transaction .........
        DB::transaction(function () use ($doctor) {
            $doctor->delete();
        });

        //......... Redirect .........
        $redirectRoute  = route('doctors.index');
        $successMessage = 'Doctor deleted successfully.';

        return redirect($redirectRoute)->with('success', $successMessage);
    }
}
