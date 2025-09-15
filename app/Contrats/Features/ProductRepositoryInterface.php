<?php

namespace App\Contrats\Features;

interface ProductRepositoryInterface
{
    /**
     * Retrieve all products with optional filters.
     * @param  array  $filters
     * @return array
     */
    public function all(array $filters = []): array;

    /**
     * Find a product by its ID.
     * @param  int  $id
     * @return mixed
     */
    public function find(int $id);
    
    /**
     * Create a new product with the given data.
     * @param  array  $data
     * @return mixed
     */
    public function create(array $data);
    
    /**
     * Update an existing product by its ID with the given data.
     * @param  int  $id
     * @param  array  $data
     * @return mixed
     */
    public function update(int $id, array $data);
    
    /**
     * Delete a product by its ID.
     * @param  int  $id
     * @return bool
     */
    public function delete(int $id): bool;

    /**
     * Retrieve products formatted for datatables with optional filters.
     * @param  array  $filters
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function datatable(array $filters = []): \Illuminate\Database\Eloquent\Builder;
}
