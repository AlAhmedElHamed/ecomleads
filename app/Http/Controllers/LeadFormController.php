<?php

namespace App\Http\Controllers;

use App\Models\LeadForm;
use App\Services\LeadForm\FormBuilderService;
use App\Services\LeadForm\FormValidationService;
use App\Http\Requests\LeadForm\StoreLeadFormRequest;
use App\Http\Requests\LeadForm\UpdateLeadFormRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LeadFormController extends Controller
{
    protected $formBuilder;
    protected $formValidator;

    public function __construct(
        FormBuilderService $formBuilder,
        FormValidationService $formValidator
    ) {
        $this->formBuilder = $formBuilder;
        $this->formValidator = $formValidator;
        $this->middleware(['auth', 'verified', 'team']);
    }

    /**
     * Store a new lead form.
     *
     * @param StoreLeadFormRequest $request
     * @return JsonResponse
     */
    public function store(StoreLeadFormRequest $request): JsonResponse
    {
        try {
            $form = $this->formBuilder->create(
                $request->validated(),
                Auth::user()->currentTeam
            );

            return response()->json([
                'message' => 'Form created successfully',
                'form' => $form
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create form',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update an existing lead form.
     *
     * @param UpdateLeadFormRequest $request
     * @param LeadForm $form
     * @return JsonResponse
     */
    public function update(UpdateLeadFormRequest $request, LeadForm $form): JsonResponse
    {
        try {
            $this->authorize('update', $form);
            
            $updatedForm = $this->formBuilder->update(
                $form,
                $request->validated()
            );

            return response()->json([
                'message' => 'Form updated successfully',
                'form' => $updatedForm
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update form',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a lead form.
     *
     * @param LeadForm $form
     * @return JsonResponse
     */
    public function destroy(LeadForm $form): JsonResponse
    {
        try {
            $this->authorize('delete', $form);
            
            $this->formBuilder->delete($form);

            return response()->json([
                'message' => 'Form deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete form',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validate form fields configuration.
     *
     * @param array $fields
     * @return JsonResponse
     */
    public function validateFields(array $fields): JsonResponse
    {
        try {
            $validationResult = $this->formValidator->validateFields($fields);

            if ($validationResult['isValid']) {
                return response()->json([
                    'message' => 'Form fields are valid',
                    'fields' => $validationResult['fields']
                ]);
            }

            return response()->json([
                'message' => 'Invalid form fields',
                'errors' => $validationResult['errors']
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Validation failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate form embed code.
     *
     * @param LeadForm $form
     * @return JsonResponse
     */
    public function generateEmbedCode(LeadForm $form): JsonResponse
    {
        try {
            $this->authorize('view', $form);
            
            $embedCode = $this->formBuilder->generateEmbedCode($form);

            return response()->json([
                'message' => 'Embed code generated successfully',
                'embedCode' => $embedCode
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to generate embed code',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
