<?php

namespace App\Repositories\Features;

use App\Contrats\Features\ProductRepositoryInterface;
use App\Models\Product;

class ProductRepository implements ProductRepositoryInterface
{
    public function __construct(private Product $product)
    {
        //
    }

    /**
     * Retrieve all products with optional filters.
     * @param  array  $filters
     * @return array
     */
    public function all(array $filters = []): array
    {
        $query = $this->product->newQuery();

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->get()->toArray();
    }

    /**
     * Find a product by its ID.
     * @param  int  $id
     * @return mixed
     */
    public function find(int $id)
    {
        return $this->product->find($id);
    }
    
    /**
     * Create a new product with the given data.
     * @param  array  $data
     * @return mixed
     */
    public function create(array $data)
    {
        return $this->product->create($data);
    }
    
    /**
     * Update an existing product by its ID with the given data.
     * @param  int  $id
     * @param  array  $data
     * @return mixed
     */
    public function update(int $id, array $data)
    {
        $product = $this->product->find($id);
        if ($product) {
            $product->update($data);
            return $product;
        }
        return null;
    }
    
    /**
     * Delete a product by its ID.
     * @param  int  $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $product = $this->product->find($id);
        if ($product) {
            return (bool) $product->delete();
        }
        return false;
    }

    /**
     * Retrieve products formatted for datatables with optional filters.
     * @param  array  $filters
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function datatable(array $filters = []): \Illuminate\Database\Eloquent\Builder
    {
        $query = $this->product->newQuery();

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query;
    }
}