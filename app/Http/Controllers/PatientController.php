<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PatientController extends Controller
{
    //.............. Index ..............

    public function index(Request $request): View
    {
        //......... Search Query .........
        $searchTerm = $request->input('search');

        $patients = Patient::query()
            ->when($searchTerm, function ($query, $searchTerm) {
                $query->where('name', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('phone', 'LIKE', "%{$searchTerm}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $viewName = 'patients.index';

        return view($viewName, compact('patients', 'searchTerm'));
    }

    //.............. Create ..............

    public function create(): View
    {
        $viewName = 'patients.create';

        return view($viewName);
    }

    //.............. Store ..............

    public function store(Request $request): RedirectResponse
    {
        //......... Validation .........
        $validationRules = [
            'name'    => 'required|string|max:255',
            'age'     => 'required|integer|min:0|max:150',
            'gender'  => 'required|in:male,female,other',
            'phone'   => 'required|string|max:30',
            'address' => 'nullable|string|max:255',
        ];

        $validatedData = $request->validate($validationRules);

        //......... Database Transaction .........
        DB::transaction(function () use ($validatedData) {
            Patient::create($validatedData);
        });

        //......... Redirect .........
        $redirectRoute   = 'patients.index';
        $successMessage  = 'Patient created successfully.';

        return redirect()->route($redirectRoute)->with('success', $successMessage);
    }

    //.............. Edit ..............

    public function edit(Patient $patient): View
    {
        $viewName = 'patients.edit';

        return view($viewName, compact('patient'));
    }

    //.............. Update ..............

    public function update(Request $request, Patient $patient): RedirectResponse
    {
        //......... Validation .........
        $validationRules = [
            'name'    => 'required|string|max:255',
            'age'     => 'required|integer|min:0|max:150',
            'gender'  => 'required|in:male,female,other',
            'phone'   => 'required|string|max:30',
            'address' => 'nullable|string|max:255',
        ];

        $validatedData = $request->validate($validationRules);

        //......... Database Transaction .........
        DB::transaction(function () use ($patient, $validatedData) {
            $patient->update($validatedData);
        });

        //......... Redirect .........
        $redirectRoute  = 'patients.index';
        $successMessage = 'Patient updated successfully.';

        return redirect()->route($redirectRoute)->with('success', $successMessage);
    }

    //.............. Destroy ..............

    public function destroy(Patient $patient): RedirectResponse
    {
        //......... Database Transaction .........
        DB::transaction(function () use ($patient) {
            $patient->delete();
        });

        //......... Redirect .........
        $redirectRoute  = 'patients.index';
        $successMessage = 'Patient deleted successfully.';

        return redirect()->route($redirectRoute)->with('success', $successMessage);
    }
}
