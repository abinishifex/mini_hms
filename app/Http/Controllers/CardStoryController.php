<?php

namespace App\Http\Controllers;

use App\Models\CardStory;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CardStoryController extends Controller
{
    //.............. Index — Patient Card Overview ..................

    public function index(): View
{
    $patientSummaries = DB::table('card_stories')
        ->leftJoin('patients', 'card_stories.patient_id', '=', 'patients.id')
        ->select(
            'patients.id',
            'patients.name',
            'patients.phone',
            DB::raw('COUNT(card_stories.id) as total_visits'),
            DB::raw('MAX(card_stories.visited_date) as last_visited_date'),
            DB::raw('COALESCE(SUM(card_stories.price), 0) as total_paid')
        )
        ->groupBy('patients.id', 'patients.name', 'patients.phone')
        ->orderByDesc('last_visited_date')
        ->paginate(10);

    return view('cards.index', [
        'patients' => $patientSummaries,
    ]);
}

    //.............. Create — Show Register Card Form ..................

    public function create(Request $request): View
    {
        //......... Fetch all patients ordered for the select box .........
        $allPatients = Patient::orderBy('name')->get();

        //......... Capture optional pre-selected patient from query string .........
        $selectedPatientId = $request->query('patient_id');

        $viewName = 'cards.create';

        return view($viewName, [
            'patients'          => $allPatients,
            'selectedPatientId' => $selectedPatientId,
        ]);
    }

    //.............. Store — Persist New Card Story ..................

    public function store(Request $request): RedirectResponse
    {
        //......... Validate patient selection and visit fields .........
        $validatedData = $request->validate([
            'patient_id'       => ['nullable', 'exists:patients,id'],
            'name'             => ['required_without:patient_id', 'nullable', 'string', 'max:255'],
            'age'              => ['required_without:patient_id', 'nullable', 'integer', 'min:0', 'max:150'],
            'gender'           => ['required_without:patient_id', 'nullable', 'in:male,female,other'],
            'phone'            => ['required_without:patient_id', 'nullable', 'string', 'max:30'],
            'address'          => ['nullable', 'string', 'max:255'],
            'visited_date'     => ['required', 'date'],
            'price'            => ['required', 'numeric', 'min:0'],
            'status'           => ['required', 'in:unpaid,paid,completed'],
        ]);

        //......... Create patient and card story inside a transaction .........
        DB::transaction(function () use ($validatedData) {

            //......... Create new patient only when no existing patient was selected .........
            if (empty($validatedData['patient_id'])) {
                $newPatient = Patient::create([
                    'name'    => $validatedData['name'],
                    'age'     => $validatedData['age'],
                    'gender'  => $validatedData['gender'],
                    'phone'   => $validatedData['phone'],
                    'address' => $validatedData['address'] ?? null,
                ]);

                $resolvedPatientId = $newPatient->id;
            } else {
                $resolvedPatientId = $validatedData['patient_id'];
            }

            //......... Insert the card story record .........
            CardStory::create([
                'patient_id'   => $resolvedPatientId,
                'visited_date' => $validatedData['visited_date'],
                'price'        => $validatedData['price'],
                'status'       => $validatedData['status'],
            ]);
        });

        $successMessage = 'Card story registered successfully.';
        $redirectRoute   = 'cards.index';

        return redirect()->route($redirectRoute)->with('success', $successMessage);
    }

    //.............. Show Patient History — All Visits for One Patient ..................

    public function showPatientHistory(Patient $patient): View
    {
        //......... Load visits newest first .........
        $visitHistory = $patient->cardStories()->orderBy('visited_date', 'desc')->get();

        $viewName = 'cards.history';

        return view($viewName, [
            'patient' => $patient,
            'stories' => $visitHistory,
        ]);
    }

    //.............. Update Status — Mark Paid or Completed ..................

    public function updateStatus(Request $request, CardStory $cardStory): RedirectResponse
    {
        //......... Validate the incoming status value .........
        $validatedData = $request->validate([
            'status' => ['required', 'in:unpaid,paid,completed'],
        ]);

        //......... Persist the status change inside a transaction .........
        DB::transaction(function () use ($cardStory, $validatedData) {
            $cardStory->update(['status' => $validatedData['status']]);
        });

        $successMessage = 'Card status updated successfully.';

        return redirect()->back()->with('success', $successMessage);
    }
}
