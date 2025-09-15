<?php

namespace App\Http\Controllers\Feature;

use App\Http\Controllers\Controller;
use App\Http\Requests\Features\Stage\StoreRequest;
use App\Http\Requests\Features\Stage\UpdateRequest;
use App\Services\Features\StageService;
use Illuminate\Http\Request;

class StageController extends Controller
{
    public function __construct(private StageService $stageService)
    {
        //
    }

    /**
     * Get stages data for datatable.
     */
    public function datatable(Request $request)
    {
        return $this->stageService->getStagesForDatatable($request);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        return $this->stageService->createStage($request);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, string $id)
    {
        return $this->stageService->updateStage($id, $request);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->stageService->deleteStage($id);
    }
}
