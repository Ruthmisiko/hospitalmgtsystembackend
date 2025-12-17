<?php

namespace App\Http\Controllers\API;

use App\Http\Requests\API\CreatePatientCategoryAPIRequest;
use App\Http\Requests\API\UpdatePatientCategoryAPIRequest;
use App\Models\PatientCategory;
use App\Repositories\PatientCategoryRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AppBaseController;

/**
 * Class PatientCategoryAPIController
 */
class PatientCategoryAPIController extends AppBaseController
{
    private PatientCategoryRepository $patientCategoryRepository;

    public function __construct(PatientCategoryRepository $patientCategoryRepo)
    {
        $this->patientCategoryRepository = $patientCategoryRepo;
    }

    /**
     * Display a listing of the PatientCategories.
     * GET|HEAD /patient-categories
     */
    public function index(Request $request): JsonResponse
    {
        $patientCategories = $this->patientCategoryRepository->all(
            $request->except(['skip', 'limit']),
            $request->get('skip'),
            $request->get('limit')
        );

        return $this->sendResponse($patientCategories->toArray(), 'Patient Categories retrieved successfully');
    }

    /**
     * Store a newly created PatientCategory in storage.
     * POST /patient-categories
     */
    public function store(CreatePatientCategoryAPIRequest $request): JsonResponse
    {
        $input = $request->all();

        $patientCategory = $this->patientCategoryRepository->create($input);

        return $this->sendResponse($patientCategory->toArray(), 'Patient Category saved successfully');
    }

    /**
     * Display the specified PatientCategory.
     * GET|HEAD /patient-categories/{id}
     */
    public function show($id): JsonResponse
    {
        /** @var PatientCategory $patientCategory */
        $patientCategory = $this->patientCategoryRepository->find($id);

        if (empty($patientCategory)) {
            return $this->sendError('Patient Category not found');
        }

        return $this->sendResponse($patientCategory->toArray(), 'Patient Category retrieved successfully');
    }

    /**
     * Update the specified PatientCategory in storage.
     * PUT/PATCH /patient-categories/{id}
     */
    public function update($id, UpdatePatientCategoryAPIRequest $request): JsonResponse
    {
        $input = $request->all();

        /** @var PatientCategory $patientCategory */
        $patientCategory = $this->patientCategoryRepository->find($id);

        if (empty($patientCategory)) {
            return $this->sendError('Patient Category not found');
        }

        $patientCategory = $this->patientCategoryRepository->update($input, $id);

        return $this->sendResponse($patientCategory->toArray(), 'PatientCategory updated successfully');
    }

    /**
     * Remove the specified PatientCategory from storage.
     * DELETE /patient-categories/{id}
     *
     * @throws \Exception
     */
    public function destroy($id): JsonResponse
    {
        /** @var PatientCategory $patientCategory */
        $patientCategory = $this->patientCategoryRepository->find($id);

        if (empty($patientCategory)) {
            return $this->sendError('Patient Category not found');
        }

        $patientCategory->delete();

        return $this->sendSuccess('Patient Category deleted successfully');
    }
}
