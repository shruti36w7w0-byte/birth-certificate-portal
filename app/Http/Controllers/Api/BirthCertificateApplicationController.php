<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BirthCertificateApplication;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class BirthCertificateApplicationController extends Controller
{
    private function rules(): array
    {
        return [
            'baby_name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female,Other',
            'dob' => 'required|date|before_or_equal:today',
            'mother_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'hospital_name' => 'required|string|max:255',
            'lane' => 'required|string|max:255',
            'state_id' => 'required|integer|exists:states,state_id',

            'district_id' => [
                'required',
                'integer',
                'exists:districts,district_id',
                function ($attribute, $value, $fail) {
                    $stateId = request()->input('state_id');

                    if (!District::where('district_id', $value)
                        ->where('state_id', $stateId)
                        ->exists()) {
                        $fail(
                            'The selected district does not belong to the selected state.'
                        );
                    }
                },
            ],

            'pin' => ['required', 'regex:/^[0-9]{6}$/'],
        ];
    }

    // Citizen: apni applications ki list
    public function index(Request $request)
    {
        $applications = BirthCertificateApplication::where(
            'user_id',
            $request->user()->id
        )->latest('application_id')->get();

        return response()->json($applications);
    }

    // Citizen: nayi application submit
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        $application = DB::transaction(function () use ($data, $request) {
            $application = new BirthCertificateApplication();

            $application->user_id = $request->user()->id;

            $application->application_number =
                'BC-' . now()->format('Ymd') . '-' .
                Str::upper(Str::random(8));

            $application->fill($data);
            $application->application_status = 'PENDING';
            $application->applied_on = now();
            $application->approved_on = null;
            $application->rejection_reason = null;
            $application->reviewed_by = null;

            $application->save();

            return $application;
        });

        return response()->json([
            'message' => 'Application submitted successfully.',
            'application' => $application,
        ], 201);
    }

    // Citizen: apni application ki details
    public function show(Request $request, int $id)
    {
        $application = BirthCertificateApplication::where(
            'user_id',
            $request->user()->id
        )->find($id);

        if (!$application) {
            return response()->json([
                'message' => 'Application not found.',
            ], 404);
        }

        return response()->json($application);
    }

    // Citizen: rejected application correct karke resubmit
    public function resubmit(Request $request, int $id)
    {
        $application = BirthCertificateApplication::where(
            'user_id',
            $request->user()->id
        )->find($id);

        if (!$application) {
            return response()->json([
                'message' => 'Application not found.',
            ], 404);
        }

        if ($application->application_status !== 'REJECTED') {
            return response()->json([
                'message' => 'Only rejected applications can be resubmitted.',
            ], 422);
        }

        $data = $request->validate($this->rules());

        $application->fill($data);
        $application->application_status = 'PENDING';
        $application->rejection_reason = null;
        $application->approved_on = null;
        $application->reviewed_by = null;
        $application->applied_on = now();

        $application->save();

        return response()->json([
            'message' => 'Application resubmitted successfully.',
            'application' => $application,
        ]);
    }

    // Clerk: sabhi applications dekhna
    public function clerkIndex()
    {
        $applications = BirthCertificateApplication::latest(
            'application_id'
        )->get();

        return response()->json($applications);
    }

    // Clerk: application approve karna
    public function approve(Request $request, int $id)
    {
        $application = BirthCertificateApplication::find($id);

        if (!$application) {
            return response()->json([
                'message' => 'Application not found.',
            ], 404);
        }

        if ($application->application_status !== 'PENDING') {
            return response()->json([
                'message' => 'Only pending applications can be approved.',
            ], 422);
        }

        $application->application_status = 'APPROVED';
        $application->approved_on = now();
        $application->rejection_reason = null;
        $application->reviewed_by = $request->user()->id;

        $application->save();

        return response()->json([
            'message' => 'Application approved successfully.',
            'application' => $application,
        ]);
    }

    // Clerk: application reject karna
    public function reject(Request $request, int $id)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $application = BirthCertificateApplication::find($id);

        if (!$application) {
            return response()->json([
                'message' => 'Application not found.',
            ], 404);
        }

        if ($application->application_status !== 'PENDING') {
            return response()->json([
                'message' => 'Only pending applications can be rejected.',
            ], 422);
        }

        $application->application_status = 'REJECTED';
        $application->rejection_reason = $validated['rejection_reason'];
        $application->approved_on = null;
        $application->reviewed_by = $request->user()->id;

        $application->save();

        return response()->json([
            'message' => 'Application rejected successfully.',
            'application' => $application,
        ]);
    }

    // Citizen: approved certificate PDF download
    public function downloadCertificate(Request $request, int $id)
    {
        // Application ko ID se find karo
        $application = BirthCertificateApplication::where(
            'application_id',
            $id
        )->first();

        // Application nahi mili
        if (!$application) {
            return response()->json([
                'message' => 'Application not found.',
            ], 404);
        }

        // Sirf application ka owner certificate download kar sakta hai
        if ((int) $application->user_id !== (int) $request->user()->id) {
            return response()->json([
                'message' => 'Application not found.',
            ], 404);
        }

        // Sirf approved application ka certificate download hoga
        if ($application->application_status !== 'APPROVED') {
            return response()->json([
                'message' => 'Only approved applications can download certificates.',
            ], 422);
        }

        // PDF view se certificate generate karo
        $pdf = Pdf::loadView('pdf.birth-certificate', [
            'application' => $application,
        ]);

        $output = $pdf->output();

        // PDF file response
        return response($output, 200)
    ->header('Content-Type', 'application/pdf')
    ->header(
        'Content-Disposition',
        'attachment; filename="birth-certificate-' .
        $application->application_number . '.pdf"'
    );
    }
}
