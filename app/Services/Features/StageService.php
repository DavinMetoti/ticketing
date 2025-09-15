<?php

namespace App\Services\Features;

use App\Contrats\Features\StageRepositoryInterface;
use App\Http\Requests\Features\Stage\StoreRequest;
use App\Http\Requests\Features\Stage\UpdateRequest;
use App\Services\Utilities\ResponseService;
use Illuminate\Http\Request;

class StageService
{
    public function __construct(private StageRepositoryInterface $stageRepository)
    {
        //
    }

    /**
     * Retrieve all stages with optional filters.
     * @param  array  $filters
     * @return array
     */
    public function getAllStages(array $filters = []): array
    {
        return $this->stageRepository->all($filters);
    }

    /**
     * Get stages data for datatable display.
     * @param  Request  $request
     * @return mixed
     */
    public function getStagesForDatatable(Request $request)
    {
        try {
            $stages = $this->stageRepository->all();
            return ResponseService::success(data: $stages, message: 'Stages retrieved successfully');
        } catch (\Exception $e) {
            return ResponseService::error(message: 'Failed to retrieve stages', code: 500);
        }
    }

    /**
     * Find a stage by its ID.
     * @param  int  $id
     * @return mixed
     */
    public function getStageById(int $id)
    {
        return $this->stageRepository->find($id);
    }
    
    /**
     * Create a new stage with the given data.
     * @param  StoreRequest  $data
     * @return mixed
     */
    public function createStage(StoreRequest $data)
    {
        try {
            $validated = $data->validated();
            $this->stageRepository->create($validated);

            return ResponseService::success(message: 'Stage created successfully', code: 201);
        } catch (\Exception $e) {
            return ResponseService::error(message: 'Stage creation failed', code: 500);
        }
    }
    
    /**
     * Update an existing stage by its ID with the given data.
     * @param  int  $id
     * @param  UpdateRequest  $data
     * @return mixed
     */
    public function updateStage(int $id, UpdateRequest $data)
    {
        try {
            $validated = $data->validated();
            $stage = $this->stageRepository->find($id);
            if (!$stage) {
                return ResponseService::error(message: 'Stage not found', code: 404);
            }
            $this->stageRepository->update($id, $validated);

            return ResponseService::success(message: 'Stage updated successfully');
        } catch (\Exception $e) {
            return ResponseService::error(message: 'Stage update failed', code: 500);
        }
    }
    
    /**
     * Delete a stage by its ID.
     * @param  int  $id
     * @return mixed
     */
    public function deleteStage(int $id)
    {
        try {
            $result = $this->stageRepository->delete($id);
            if ($result) {
                return ResponseService::success(message: 'Stage deleted successfully');
            }
            return ResponseService::error(message: 'Stage not found', code: 404);
        } catch (\Exception $e) {
            return ResponseService::error(message: 'Stage deletion failed', code: 500);
        }
    }
}