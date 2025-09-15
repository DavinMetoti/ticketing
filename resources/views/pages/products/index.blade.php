@extends('pages.page')
@section('page-content')
<div class="card w-100">
    <div class="card-header pb-0">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3>Product Management</h3>
                <p>Manage products and add new products.</p>
            </div>
            <a href="{{ route('products.create') }}" class="btn btn-primary"><i class="fas fa-plus me-2"></i>Add Product</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="products_table" class="table table-sm table-striped fs-9 mb-0 custom-table">
                <thead>
                    <tr>
                        <th>
                            Name
                        </th>
                        <th>
                            Description
                        </th>
                        <th class="text-center">
                            Status
                        </th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="list">
                    <!-- Rows will be populated by DataTables -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const urls = {
        productApi: "{{ url('/api/products') }}",
        products: "{{ route('api.products.store') }}",
        productsUpdate: "{{ route('api.products.update') }}",
    };

    const getStatusBadge = (status) => {
        const badgeMap = {
            active: 'success',
            inactive: 'secondary'
        };

        const badgeClass = badgeMap[status] || 'warning';
        const label = status ? status.charAt(0).toUpperCase() + status.slice(1) : 'Unknown';

        return `<div class="text-center"><span class="badge badge-phoenix badge-phoenix-${badgeClass}">${label}</span></div>`;
    };

    $(document).ready(function () {
        new App.TableManager({
            csrfToken: "{{ csrf_token() }}",
            restApi: urls.productApi,
            entity: "products",
            datatable: {
                api: urls.productApi,
                columns: [
                    { data: 'name', name: 'name' },
                    { data: 'description', name: 'description' },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        width: '15%',
                        render: function (data, type, row) {
                            return getStatusBadge(data);
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        width: '5%',
                        render: function (data, type, row) {
                            return `
                                <div class="dropdown">
                                    <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item btn-products-edit" href="/products/${row.id}/edit">
                                                <i class="fas fa-edit me-2 text-primary"></i> Edit
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item btn-products-delete" href="#" data-id="${row.id}">
                                                <i class="fas fa-trash-alt me-2 text-danger"></i> Delete
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            `;
                        }
                    }
                ]
            },
            on: {
                edit: function (data) {
                    console.log("Edit product:", data);
                },
                add: function () {
                    window.location.href = '{{ route("products.create") }}';
                },
                delete: function ({ id }) {
                    console.log("Delete product id:", id);
                    
                    $.confirm({
                        title: 'Confirm Delete',
                        content: 'Are you sure you want to delete this product?',
                        type: 'red',
                        buttons: {
                            confirm: {
                                text: 'Delete',
                                btnClass: 'btn-red',
                                action: function () {
                                    $.ajax({
                                        url: `/api/products/${id}`,
                                        type: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                        },
                                        success: function(response) {
                                            App.Toast.showToast({
                                                title: 'Success!',
                                                message: response.message || 'Product deleted successfully',
                                                type: 'success',
                                                delay: 3000
                                            });
                                            $('#products_table').DataTable().ajax.reload();
                                        },
                                        error: function(xhr) {
                                            App.Toast.showToast({
                                                title: 'Error!',
                                                message: xhr.responseJSON?.message || 'Failed to delete product',
                                                type: 'error',
                                                delay: 5000
                                            });
                                        }
                                    });
                                }
                            },
                            cancel: {
                                text: 'Cancel',
                                btnClass: 'btn-secondary'
                            }
                        }
                    });
                },
                'edit_form.before_shown': function (data) {
                    console.log("Edit form data:", data);
                }
            }
        });
    });
</script>

@endsection