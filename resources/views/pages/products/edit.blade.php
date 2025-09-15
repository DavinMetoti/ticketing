@extends('pages.page')
@section('page-content')
<div class="card w-100">
    <div class="card-header pb-0">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3>Edit Product</h3>
                <p>Update product information.</p>
            </div>
            <a href="{{ route('products') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Products
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('api.products.update') }}" id="editProductForm" data-route="{{ route('api.products.update') }}">
            @csrf
            @method('PUT')
            <input type="hidden" id="editProductId" name="id" value="{{ $product->id ?? '' }}">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="editProductName" class="form-label">Product Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="editProductName" name="name" value="{{ $product->name ?? '' }}" required>
                        <div class="invalid-feedback">
                            Please provide a valid product name.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="editProductDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="editProductDescription" name="description" rows="5" placeholder="Enter product description...">{{ $product->description ?? '' }}</textarea>
                        <div class="invalid-feedback">
                            Please provide a valid description.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="editProductStatus" class="form-label">Status</label>
                        <select class="form-select" id="editProductStatus" name="status">
                            <option value="active" {{ (isset($product) && $product->status == 'active') ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ (isset($product) && $product->status == 'inactive') ? 'selected' : '' }}>Inactive</option>
                        </select>
                        <div class="invalid-feedback">
                            Please select a valid status.
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-save me-2"></i>Update Product
                        </button>
                        <a href="{{ route('products') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function () {
        $('#editProductForm').on('submit', function (e) {
            e.preventDefault();

            let formData = new FormData(this);
            let formHandler = new App.Form('{{ route("api.products.update") }}', formData, this, e);

            formHandler.sendRequest()
            .then(response => {
                console.log("Success:", response);
                App.Toast.showToast({
                    title: 'Success!',
                    message: 'Product updated successfully',
                    type: 'success',
                    delay: 3000
                });
                // Redirect to products page
                window.location.href = '{{ route("products") }}';
            })
            .catch(error => {
                console.log("Error:", error);
            });
        });
    });
</script>
@endsection