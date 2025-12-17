<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\API\CreatePatientAPIRequest;
use App\Http\Requests\API\UpdatePatientAPIRequest;
use App\Models\Patient;
use App\Repositories\PatientRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AppBaseController;

/**
 * Class PatientAPIController
 */
class PatientAPIController extends AppBaseController
{
    private PatientRepository $patientRepository;

    public function __construct(PatientRepository $patientRepo)
    {
        $this->patientRepository = $patientRepo;
    }

    /**
     * Display a listing of the Patients.
     * GET|HEAD /patients
     */
    public function index(Request $request): JsonResponse
    {
        $patients = $this->patientRepository->all(
            $request->except(['skip', 'limit']),
            $request->get('skip'),
            $request->get('limit')
        );

        return $this->sendResponse($patients->toArray(), 'Patients retrieved successfully');
    }

    /**
     * Store a newly created Patient in storage.
     * POST /patients
     */
    public function store(CreatePatientAPIRequest $request): JsonResponse
    {
        $input = $request->all();

        $patient = $this->patientRepository->create($input);

        return $this->sendResponse($patient->toArray(), 'Patient saved successfully');
    }

    /**
     * Display the specified Patient.
     * GET|HEAD /patients/{id}
     */
    public function show($id): JsonResponse
    {
        /** @var Patient $patient */
        $patient = $this->patientRepository->find($id);

        if (empty($patient)) {
            return $this->sendError('Patient not found');
        }

        return $this->sendResponse($patient->toArray(), 'Patient retrieved successfully');
    }

    /**
     * Update the specified Patient in storage.
     * PUT/PATCH /patients/{id}
     */
    public function update($id, UpdatePatientAPIRequest $request): JsonResponse
    {
        $input = $request->all();

        /** @var Patient $patient */
        $patient = $this->patientRepository->find($id);

        if (empty($patient)) {
            return $this->sendError('Patient not found');
        }

        $patient = $this->patientRepository->update($input, $id);

        return $this->sendResponse($patient->toArray(), 'Patient updated successfully');
    }

    /**
     * Remove the specified Patient from storage.
     * DELETE /patients/{id}
     *
     * @throws \Exception
     */
    public function destroy($id): JsonResponse
    {
        /** @var Patient $patient */
        $patient = $this->patientRepository->find($id);

        if (empty($patient)) {
            return $this->sendError('Patient not found');
        }

        $patient->delete();

        return $this->sendSuccess('Patient deleted successfully');
    }
}
