$(document).ready(function() {
    // Initialize TableManager for products
    const productTable = new TableManager({
        csrfToken: window.Laravel.csrfToken,
        restApi: window.Laravel.routes.productDestroy,
        entity: 'products',
        datatable: {
            api: window.Laravel.routes.productDatatable.replace('/datatable', ''),
            processing: true,
            serverSide: true,
            columns: [
                { data: 'name', name: 'name', title: 'Name' },
                { data: 'description', name: 'description', title: 'Description', orderable: false },
                { data: 'status_badge', name: 'status', title: 'Status' },
                { data: 'actions', name: 'actions', title: 'Actions', orderable: false, searchable: false }
            ],
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                 '<"row"<"col-sm-12"tr>>' +
                 '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            pageLength: 10,
            order: [[0, 'asc']]
        },
        on: {
            add: function() {
                $('#createProductModal').modal('show');
            },
            delete: true,
            edit: true,
            show: true
        }
    });

    // Handle create product form submission
    $('#createProductForm').on('submit', function(e) {
        e.preventDefault();
        
        const form = this;
        const route = $(form).data('route'); // Get route from data attribute
        const formData = new FormData(form);
        
        // Create FormHandler instance and send request
        const formHandler = new FormHandler(route, formData, form, e);
        
        formHandler.sendRequest()
            .then(response => {
                // Close modal on success
                $('#createProductModal').modal('hide');
                
                // Reload the table
                productTable.reload();
            })
            .catch(error => {
                console.error('Error creating product:', error);
            });
    });
});