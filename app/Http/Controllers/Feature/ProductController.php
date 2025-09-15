<?php

namespace App\Http\Controllers\Feature;

use App\Http\Controllers\Controller;
use App\Http\Requests\Features\Product\StoreRequest;
use App\Http\Requests\Features\Product\UpdateRequest;
use App\Services\Features\ProductService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function __construct(private ProductService $productService)
    {
        //
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.products.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        return $this->productService->createProduct($request);
    }

    /**
     * Get products data for DataTables.
     */
    public function datatable(Request $request)
    {
        return $this->productService->getDatatableData($request);
    }

    /**
     * Get products data for dropdown.
     */
    public function dropdown(Request $request)
    {
        return $this->productService->getProductsForDropdown($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = $this->productService->getProductById($id);
        
        if ($product) {
            return view('pages.products.edit', ['product' => $product]);
        }
        
        return redirect()->route('products')->with('error', 'Product not found.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request)
    {
        return $this->productService->updateProduct($request->input('id'), $request);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->productService->deleteProduct($id);
    }
}
