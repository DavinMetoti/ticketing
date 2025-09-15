@extends('pages.page')
@section('page-content')
<div class="card w-100">
    <div class="card-header pb-0">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3>Create New Product</h3>
                <p>Add a new product to the system.</p>
            </div>
            <a href="{{ route('products') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Products
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('api.products.store') }}" id="createProductForm" data-route="{{ route('api.products.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="productName" class="form-label">Product Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="productName" name="name" required>
                        <div class="invalid-feedback">
                            Please provide a valid product name.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="productDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="productDescription" name="description" rows="5" placeholder="Enter product description..."></textarea>
                        <div class="invalid-feedback">
                            Please provide a valid description.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="productStatus" class="form-label">Status</label>
                        <select class="form-select" id="productStatus" name="status">
                            <option value="active" selected>Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        <div class="invalid-feedback">
                            Please select a valid status.
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-save me-2"></i>Create Product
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
        $('#createProductForm').on('submit', function (e) {
            e.preventDefault();

            let formData = new FormData(this);
            let formHandler = new App.Form('{{ route("api.products.store") }}', formData, this, e);

            formHandler.sendRequest()
            .then(response => {
                console.log("Success:", response);
                App.Toast.showToast({
                    title: 'Success!',
                    message: 'Product created successfully',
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