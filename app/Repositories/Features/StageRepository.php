<?php

namespace App\Repositories\Features;

use App\Contrats\Features\StageRepositoryInterface;
use App\Models\Stage;

class StageRepository implements StageRepositoryInterface
{
    /**
     * Create a new Stage with the given data.
     * @param array $data
     * @return mixed
     */
    public function create(array $data)
    {
        return Stage::create($data);
    }

    /**
     * Update a Stage by its ID with the given data.
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function update(int $id, array $data)
    {
        $stage = Stage::find($id);
        if ($stage) {
            $stage->update($data);
            return $stage;
        }
        return null;
    }

    /**
     * Delete a Stage by its ID.
     * @param int $id
     * @return mixed
     */
    public function delete(int $id)
    {
        $stage = Stage::find($id);
        if ($stage) {
            $stage->delete();
            return true;
        }
        return false;
    }

    /**
     * Find a Stage by its ID.
     * @param int $id
     * @return mixed
     */
    public function find(int $id)
    {
        return Stage::find($id);
    }

    /**
     * Get all Stages.
     * @return mixed
     */
    public function all()
    {
        return Stage::all();
    }
}
