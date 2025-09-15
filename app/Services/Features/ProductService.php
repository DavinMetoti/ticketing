<?php

namespace App\Services\Features;

use App\Contrats\Features\ProductRepositoryInterface;
use App\Http\Requests\Features\Product\StoreRequest;
use App\Http\Requests\Features\Product\UpdateRequest;
use App\Services\Utilities\ResponseService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductService
{
    public function __construct(private ProductRepositoryInterface $productRepository)
    {
        //
    }

    /**
     * Retrieve all products with optional filters.
     * @param  array  $filters
     * @return array
     */
    public function getAllProducts(array $filters = []): array
    {
        return $this->productRepository->all($filters);
    }

    /**
     * Find a product by its ID.
     * @param  int  $id
     * @return mixed
     */
    public function getProductById(int $id)
    {
        return $this->productRepository->find($id);
    }
    
    /**
     * Create a new product with the given data.
     * @param  StoreRequest  $data
     * @return mixed
     */
    public function createProduct(StoreRequest $data)
    {
        try {
            $validated = $data->validated();
            $this->productRepository->create($validated);

            return ResponseService::success(message: 'Product created successfully', code: 201);
        } catch (\Exception $e) {
            return ResponseService::error(message: 'Product creation failed', code: 500);
        }
    }
    
    /**
     * Update an existing product by its ID with the given data.
     * @param  int  $id
     * @param  UpdateRequest  $data
     * @return mixed
     */
    public function updateProduct(int $id, UpdateRequest $data)
    {
        try {
            $validated = $data->validated();
            $product = $this->productRepository->find($id);
            if (!$product) {
                return ResponseService::error(message: 'Product not found', code: 404);
            }
            $this->productRepository->update($id, $validated);

            return ResponseService::success(message: 'Product updated successfully');
        } catch (\Exception $e) {
            return ResponseService::error(message: 'Product update failed', code: 500);
        }
    }
    
    /**
     * Delete a product by its ID.
     * @param  int  $id
     * @return mixed
     */
    public function deleteProduct(int $id)
    {
        try {
            $result = $this->productRepository->delete($id);
            if ($result) {
                return ResponseService::success(message: 'Product deleted successfully');
            }
            return ResponseService::error(message: 'Product not found', code: 404);
        } catch (\Exception $e) {
            return ResponseService::error(message: 'Product deletion failed', code: 500);
        }
    }

    /**
     * Get products data for DataTables.
     * @param  Request  $request
     * @return mixed
     */
    public function getDatatableData(Request $request)
    {
        $filters = $request->get('filter', []);
        $query = $this->productRepository->datatable($filters);

        return DataTables::of($query)
            ->addColumn('actions', function ($product) {
                return '
                    <div class="btn-reveal-trigger position-static">
                        <button class="btn btn-sm dropdown-toggle dropdown-caret-none transition-none btn-reveal fs-10" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                            <i class="fas fa-ellipsis fs-10"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end py-2">
                            <a class="dropdown-item btn-product-show" href="#" data-id="' . $product->id . '">View</a>
                            <a class="dropdown-item btn-product-edit" href="#" data-id="' . $product->id . '">Edit</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger btn-product-delete" href="#" data-id="' . $product->id . '">Delete</a>
                        </div>
                    </div>
                ';
            })
            ->addColumn('status_badge', function ($product) {
                $badgeClass = $product->status === 'active' ? 'success' : 'secondary';
                return '<span class="badge bg-' . $badgeClass . '">' . ucfirst($product->status) . '</span>';
            })
            ->rawColumns(['actions', 'status_badge'])
            ->make(true);
    }

    /**
     * Get products data for simple listing (like dropdowns).
     * @param  Request  $request
     * @return mixed
     */
    public function getProductsForDropdown(Request $request)
    {
        try {
            $products = $this->productRepository->all();
            return ResponseService::success(data: $products, message: 'Products retrieved successfully');
        } catch (\Exception $e) {
            return ResponseService::error(message: 'Failed to retrieve products', code: 500);
        }
    }
}