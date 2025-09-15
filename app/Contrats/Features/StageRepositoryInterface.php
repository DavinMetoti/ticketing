<?php

namespace App\Contrats\Features;

interface StageRepositoryInterface
{
    /**
     * Define the methods that any Stage repository must implement.
     * This ensures a consistent API for managing Stage entities.
     * @param array $data
     * @return mixed
     */
    public function create(array $data);

    /**
     * Update a Stage by its ID with the given data.
     * @param int $id
     * @param array $data
     * @return mixed
     */
    public function update(int $id, array $data);

    /**
     * Delete a Stage by its ID.
     * @param int $id
     * @return mixed
     */
    public function delete(int $id);

    /**
     * Find a Stage by its ID.
     * @param int $id
     * @return mixed
     */
    public function find(int $id);

    /**
     * Get all Stages.
     * @return mixed
     */
    public function all();
}
