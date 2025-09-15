@extends('pages.page')
@section('page-content')
<div class="dashboard">
    <h1>Tickets Management</h1>
    <p>Manage your tickets and stages!</p>
</div>
<div>
    <div>
        <div class="d-xl-flex justify-content-between">
            <div class="mb-3">
                <button class="btn btn-primary me-4" type="button" data-bs-toggle="modal" data-bs-target="#addTicketModal" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                    <span class="fas fa-plus me-2"></span>Add Ticket
                </button>
                <button class="btn btn-success me-4" type="button" data-bs-toggle="modal" data-bs-target="#addStageModal" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                    <span class="fas fa-plus me-2"></span>Add Stage
                </button>
            </div>
            <div class="d-flex mb-4">
                <div class="search-box position-relative">
                    <form class="position-relative">
                        <input class="form-control search-input search" type="search" placeholder="Search by name, description, priority, product, or stage" aria-label="Search" />
                        <span class="fas fa-search search-box-icon"></span>
                        <button type="button" class="btn btn-sm position-absolute top-50 translate-middle-y" id="clearSearch" style="right: 35px; display: none; z-index: 10; border: none; background: none; color: #6c757d;">
                            <i class="fas fa-times"></i>
                        </button>
                    </form>
                    <div id="searchResults" class="small text-muted mt-1" style="display: none;"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="scrollbar">
        <div class="deals" id="stagesContainer">
            <!-- Dynamic stages will be loaded here -->
        </div>
    </div>
</div>

<!-- Add Stage Modal -->
<div class="modal fade" id="addStageModal" tabindex="-1" aria-labelledby="addStageModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStageModalLabel">Add New Stage</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('api.stages.store') }}" id="addStageForm" data-route="{{ route('api.stages.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="stageName" class="form-label">Stage Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="stageName" name="name" required>
                        <div class="invalid-feedback">
                            Please provide a valid stage name.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Create Stage
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Stage Modal -->
<div class="modal fade" id="editStageModal" tabindex="-1" aria-labelledby="editStageModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editStageModalLabel">Edit Stage</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('api.stages.update', ':id') }}" id="editStageForm" data-route="{{ route('api.stages.update', ':id') }}">
                @csrf
                @method('PUT')
                <input type="hidden" id="editStageId" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editStageName" class="form-label">Stage Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="editStageName" name="name" required>
                        <div class="invalid-feedback">
                            Please provide a valid stage name.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update Stage
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Ticket Modal -->
<div class="modal fade" id="addTicketModal" tabindex="-1" aria-labelledby="addTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addTicketModalLabel">Add New Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('api.tickets.store') }}" id="addTicketForm" data-route="{{ route('api.tickets.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ticketTitle" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="ticketTitle" name="title" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ticketLevel" class="form-label">Priority Level</label>
                                <select class="form-select" id="ticketLevel" name="level">
                                    <option value="">Select Priority Level</option>
                                    <option value="low">Low</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="high">High</option>
                                    <option value="critical">Critical</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="ticketDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="ticketDescription" name="description" rows="4"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ticketStage" class="form-label">Stage <span class="text-danger">*</span></label>
                                <select class="form-select" id="ticketStage" name="stage_id" required>
                                    <!-- Stages will be loaded dynamically -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ticketProduct" class="form-label">Product <span class="text-danger">*</span></label>
                                <select class="form-select" id="ticketProduct" name="product_id" required>
                                    <!-- Products will be loaded dynamically -->
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Create Ticket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Ticket Modal -->
<div class="modal fade" id="editTicketModal" tabindex="-1" aria-labelledby="editTicketModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editTicketModalLabel">Edit Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('api.tickets.update', ':id') }}" id="editTicketForm" data-route="{{ route('api.tickets.update', ':id') }}">
                @csrf
                @method('PUT')
                <input type="hidden" id="editTicketId" name="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editTicketTitle" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editTicketTitle" name="title" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editTicketLevel" class="form-label">Priority Level</label>
                                <select class="form-select" id="editTicketLevel" name="level">
                                    <option value="">Select Priority Level</option>
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                    <option value="critical">Critical</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="editTicketDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="editTicketDescription" name="description" rows="4"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editTicketStage" class="form-label">Stage <span class="text-danger">*</span></label>
                                <select class="form-select" id="editTicketStage" name="stage_id" required>
                                    <!-- Stages will be loaded dynamically -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editTicketProduct" class="form-label">Product <span class="text-danger">*</span></label>
                                <select class="form-select" id="editTicketProduct" name="product_id" required>
                                    <!-- Products will be loaded dynamically -->
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update Ticket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let stages = [];
    let products = [];
    let tickets = [];
    let filteredTickets = [];
    let searchQuery = '';
    
    // Set up CSRF token for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function () {
        loadStages();
        loadProducts();
        loadTickets();
        setupFormHandlers();
        setupSearchHandler();
    });

    function loadStages() {
        $.ajax({
            url: '{{ route("api.stages.datatable") }}',
            type: 'POST',
            success: function(response) {
                if (response.status === 'success') {
                    stages = response.data;
                    renderStages();
                    populateStageDropdown();
                } else {
                    App.Toast.showToast({
                        title: 'Error!',
                        message: response.message || 'Failed to load stages',
                        type: 'error',
                        delay: 3000
                    });
                }
            },
            error: function() {
                App.Toast.showToast({
                    title: 'Error!',
                    message: 'Failed to load stages',
                    type: 'error',
                    delay: 3000
                });
            }
        });
    }

    function loadProducts() {
        $.ajax({
            url: '{{ route("api.products.dropdown") }}',
            type: 'POST',
            success: function(response) {
                if (response.status === 'success') {
                    products = response.data;
                    populateProductDropdown();
                } else {
                    App.Toast.showToast({
                        title: 'Error!',
                        message: response.message || 'Failed to load products',
                        type: 'error',
                        delay: 3000
                    });
                }
            },
            error: function() {
                App.Toast.showToast({
                    title: 'Error!',
                    message: 'Failed to load products',
                    type: 'error',
                    delay: 3000
                });
            }
        });
    }

    function loadTickets() {
        $.ajax({
            url: '{{ route("api.tickets.datatable") }}',
            type: 'POST',
            success: function(response) {
                if (response.status === 'success') {
                    tickets = response.data;
                    filteredTickets = tickets; // Initialize filtered tickets
                    renderTicketsInStages();
                } else {
                    App.Toast.showToast({
                        title: 'Error!',
                        message: response.message || 'Failed to load tickets',
                        type: 'error',
                        delay: 3000
                    });
                }
            },
            error: function() {
                App.Toast.showToast({
                    title: 'Error!',
                    message: 'Failed to load tickets',
                    type: 'error',
                    delay: 3000
                });
            }
        });
    }

    function renderStages() {
        const container = $('#stagesContainer');
        container.empty();

        stages.forEach(stage => {
            const stageTickets = tickets.filter(ticket => ticket.stage_id === stage.id);
            const stageHtml = `
                <div class="deals-col me-4" data-stage-id="${stage.id}">
                    <div class="d-flex align-items-center justify-content-between position-sticky top-0 z-1 bg-body">
                        <div>
                            <h5 class="mb-2">${stage.name}</h5>
                        </div>
                        <div class="d-flex gap-3">
                            <button class="btn p-0" type="button" data-bs-toggle="modal" data-bs-target="#addTicketModal" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                                <span class="fa-solid fa-plus"></span>
                            </button>
                            <button class="btn p-0" type="button" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                                <span class="fas fa-ellipsis-h fs-10"></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item edit-stage-btn" href="#" data-stage-id="${stage.id}" data-stage-name="${stage.name}">Edit Stage</a></li>
                                <li><a class="dropdown-item delete-stage-btn text-danger" href="#" data-stage-id="${stage.id}">Delete Stage</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="scrollbar deals-items-container" data-stage-id="${stage.id}">
                        <div class="w-100 min-vh-50" data-sortable="data-sortable">
                            <!-- Tickets will be loaded here -->
                        </div>
                    </div>
                </div>
            `;
            container.append(stageHtml);
        });

        // Add the "Add new stage" column
        const addStageHtml = `
            <div class="deals-col position-relative">
                <div class="d-flex flex-center flex-column h-100">
                    <h3 class="mb-4">Add new stage</h3>
                    <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#addStageModal" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                        <span class="fa-solid fa-plus me-2"></span>New Stage
                    </button>
                </div>
            </div>
        `;
        container.append(addStageHtml);

        setupStageActions();
        renderTicketsInStages();
    }

    function renderTicketsInStages() {
        const ticketsToRender = searchQuery === '' ? tickets : filteredTickets;
        
        stages.forEach(stage => {
            const stageTickets = ticketsToRender.filter(ticket => ticket.stage_id === stage.id);
            const stageContainer = $(`.deals-items-container[data-stage-id="${stage.id}"] > div`);
            stageContainer.empty();

            if (stageTickets.length === 0 && searchQuery !== '') {
                // Show "no results" message when searching and no tickets found for this stage
                const noResultsHtml = `
                    <div class="text-center p-4 text-muted">
                        <i class="fas fa-search mb-2 fs-2"></i>
                        <p class="mb-0">No tickets found</p>
                    </div>
                `;
                stageContainer.append(noResultsHtml);
            } else {
                stageTickets.forEach(ticket => {
                    const priorityClass = getPriorityClass(ticket.level || 'medium');
                    const levelBadge = ticket.level ? `<span class="badge bg-secondary fs-11">${ticket.level.toUpperCase()}</span>` : '';
                    
                    const ticketHtml = `
                        <div class="deals-item border rounded-2 p-3 mb-3" data-ticket-id="${ticket.id}">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="mb-1">${highlightSearchTerm(ticket.title)}</h6>
                                <span class="badge bg-${priorityClass} fs-11">${(ticket.level || 'medium').toUpperCase()}</span>
                            </div>
                            <p class="fs-10 text-body-tertiary mb-2">${highlightSearchTerm(ticket.description || 'No description')}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    ${levelBadge}
                                    ${ticket.product ? `<span class="badge bg-info fs-11">${highlightSearchTerm(ticket.product.name)}</span>` : ''}
                                </div>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-outline-primary edit-ticket-btn" data-ticket-id="${ticket.id}" title="Edit Ticket">
                                        <span class="fas fa-edit"></span>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger delete-ticket-btn" data-ticket-id="${ticket.id}" title="Delete Ticket">
                                        <span class="fas fa-trash"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    stageContainer.append(ticketHtml);
                });
            }
        });

        setupTicketActions();
    }

    function highlightSearchTerm(text) {
        if (!text || searchQuery === '') {
            return text || '';
        }
        
        const regex = new RegExp(`(${searchQuery})`, 'gi');
        return text.replace(regex, '<mark class="bg-warning text-dark">$1</mark>');
    }

    function getPriorityClass(priority) {
        const priorityClasses = {
            'low': 'success',
            'medium': 'warning',
            'high': 'orange',
            'critical': 'danger'
        };
        return priorityClasses[priority] || 'secondary';
    }

    function populateStageDropdown() {
        const dropdown = $('#ticketStage');
        dropdown.empty();
        
        stages.forEach(stage => {
            dropdown.append(`<option value="${stage.id}">${stage.name}</option>`);
        });
    }

    function populateProductDropdown() {
        const dropdown = $('#ticketProduct');
        dropdown.empty();
        dropdown.append('<option value="">Select Product</option>');
        
        products.forEach(product => {
            dropdown.append(`<option value="${product.id}">${product.name}</option>`);
        });
    }

    function populateEditTicketDropdowns() {
        // Populate edit stage dropdown
        const stageDropdown = $('#editTicketStage');
        stageDropdown.empty();
        stages.forEach(stage => {
            stageDropdown.append(`<option value="${stage.id}">${stage.name}</option>`);
        });

        // Populate edit product dropdown
        const productDropdown = $('#editTicketProduct');
        productDropdown.empty();
        productDropdown.append('<option value="">Select Product</option>');
        products.forEach(product => {
            productDropdown.append(`<option value="${product.id}">${product.name}</option>`);
        });
    }

    function setupFormHandlers() {
        // Add Stage Form
        $('#addStageForm').on('submit', function (e) {
            e.preventDefault();
            let formData = new FormData(this);
            let formHandler = new App.Form('{{ route("api.stages.store") }}', formData, this, e);

            formHandler.sendRequest()
            .then(response => {
                console.log("Success:", response);
                App.Toast.showToast({
                    title: 'Success!',
                    message: 'Stage created successfully',
                    type: 'success',
                    delay: 3000
                });
                $('#addStageModal').modal('hide');
                loadStages(); // Reload stages
            })
            .catch(error => {
                console.log("Error:", error);
            });
        });

        // Edit Stage Form
        $('#editStageForm').on('submit', function (e) {
            e.preventDefault();
            const stageId = $('#editStageId').val();
            const actionUrl = '{{ route("api.stages.update", ":id") }}'.replace(':id', stageId);
            
            let formData = new FormData(this);
            let formHandler = new App.Form(actionUrl, formData, this, e);

            formHandler.sendRequest()
            .then(response => {
                console.log("Success:", response);
                App.Toast.showToast({
                    title: 'Success!',
                    message: 'Stage updated successfully',
                    type: 'success',
                    delay: 3000
                });
                $('#editStageModal').modal('hide');
                loadStages(); // Reload stages
            })
            .catch(error => {
                console.log("Error:", error);
            });
        });

        // Add Ticket Form
        $('#addTicketForm').on('submit', function (e) {
            e.preventDefault();
            let formData = new FormData(this);
            let formHandler = new App.Form('{{ route("api.tickets.store") }}', formData, this, e);

            formHandler.sendRequest()
            .then(response => {
                console.log("Success:", response);
                App.Toast.showToast({
                    title: 'Success!',
                    message: 'Ticket created successfully',
                    type: 'success',
                    delay: 3000
                });
                $('#addTicketModal').modal('hide');
                loadTickets(); // Reload tickets and update display
                loadStages(); // Reload stages to update ticket counts
            })
            .catch(error => {
                console.log("Error:", error);
            });
        });

        // Edit Ticket Form
        $('#editTicketForm').on('submit', function (e) {
            e.preventDefault();
            const ticketId = $('#editTicketId').val();
            const actionUrl = '{{ route("api.tickets.update", ":id") }}'.replace(':id', ticketId);
            
            let formData = new FormData(this);
            let formHandler = new App.Form(actionUrl, formData, this, e);

            formHandler.sendRequest()
            .then(response => {
                console.log("Success:", response);
                App.Toast.showToast({
                    title: 'Success!',
                    message: 'Ticket updated successfully',
                    type: 'success',
                    delay: 3000
                });
                $('#editTicketModal').modal('hide');
                loadTickets(); // Reload tickets and update display
                loadStages(); // Reload stages to update ticket counts
            })
            .catch(error => {
                console.log("Error:", error);
            });
        });
    }

    function setupStageActions() {
        // Edit stage button click
        $('.edit-stage-btn').on('click', function(e) {
            e.preventDefault();
            const stageId = $(this).data('stage-id');
            const stageName = $(this).data('stage-name');
            
            $('#editStageId').val(stageId);
            $('#editStageName').val(stageName);
            $('#editStageModal').modal('show');
        });

        // Delete stage button click
        $('.delete-stage-btn').on('click', function(e) {
            e.preventDefault();
            const stageId = $(this).data('stage-id');
            
            if (confirm('Are you sure you want to delete this stage?')) {
                $.ajax({
                    url: '{{ route("api.stages.destroy", ":id") }}'.replace(':id', stageId),
                    type: 'DELETE',
                    success: function(response) {
                        if (response.status === 'success') {
                            App.Toast.showToast({
                                title: 'Success!',
                                message: 'Stage deleted successfully',
                                type: 'success',
                                delay: 3000
                            });
                            loadStages(); // Reload stages
                        } else {
                            App.Toast.showToast({
                                title: 'Error!',
                                message: response.message || 'Failed to delete stage',
                                type: 'error',
                                delay: 3000
                            });
                        }
                    },
                    error: function() {
                        App.Toast.showToast({
                            title: 'Error!',
                            message: 'Failed to delete stage',
                            type: 'error',
                            delay: 3000
                        });
                    }
                });
            }
        });
    }

    function setupTicketActions() {
        // Edit ticket button click
        $('.edit-ticket-btn').on('click', function(e) {
            e.preventDefault();
            const ticketId = $(this).data('ticket-id');
            const ticket = tickets.find(t => t.id == ticketId);
            
            if (ticket) {
                populateEditTicketDropdowns();
                
                // Populate form fields
                $('#editTicketId').val(ticket.id);
                $('#editTicketTitle').val(ticket.title);
                $('#editTicketDescription').val(ticket.description || '');
                $('#editTicketLevel').val(ticket.level || '');
                $('#editTicketStage').val(ticket.stage_id);
                $('#editTicketProduct').val(ticket.product_id);
                
                $('#editTicketModal').modal('show');
            }
        });

        // Delete ticket button click
        $('.delete-ticket-btn').on('click', function(e) {
            e.preventDefault();
            const ticketId = $(this).data('ticket-id');
            const ticket = tickets.find(t => t.id == ticketId);
            
            if (ticket && confirm(`Are you sure you want to delete the ticket "${ticket.title}"?`)) {
                $.ajax({
                    url: '{{ route("api.tickets.destroy", ":id") }}'.replace(':id', ticketId),
                    type: 'DELETE',
                    success: function(response) {
                        if (response.status === 'success') {
                            App.Toast.showToast({
                                title: 'Success!',
                                message: 'Ticket deleted successfully',
                                type: 'success',
                                delay: 3000
                            });
                            loadTickets(); // Reload tickets and update display
                            loadStages(); // Reload stages to update ticket counts
                        } else {
                            App.Toast.showToast({
                                title: 'Error!',
                                message: response.message || 'Failed to delete ticket',
                                type: 'error',
                                delay: 3000
                            });
                        }
                    },
                    error: function() {
                        App.Toast.showToast({
                            title: 'Error!',
                            message: 'Failed to delete ticket',
                            type: 'error',
                            delay: 3000
                        });
                    }
                });
            }
        });
    }

    function setupSearchHandler() {
        const searchInput = $('.search-input.search');
        const clearButton = $('#clearSearch');
        
        // Add event listener for search input
        searchInput.on('input', function() {
            searchQuery = $(this).val().toLowerCase().trim();
            
            // Show/hide clear button
            if (searchQuery) {
                clearButton.show();
            } else {
                clearButton.hide();
            }
            
            performSearch();
        });

        // Clear search when input is cleared
        searchInput.on('keyup', function(e) {
            if (e.key === 'Escape') {
                clearSearch();
            }
        });
        
        // Clear button click handler
        clearButton.on('click', function() {
            clearSearch();
        });
        
        function clearSearch() {
            searchInput.val('');
            searchQuery = '';
            clearButton.hide();
            $('#searchResults').hide();
            performSearch();
        }
    }

    function performSearch() {
        if (searchQuery === '') {
            // Show all tickets when search is empty
            filteredTickets = tickets;
            $('#searchResults').hide();
        } else {
            // Filter tickets based on search query
            filteredTickets = tickets.filter(ticket => {
                // Search in ticket title
                if (ticket.title && ticket.title.toLowerCase().includes(searchQuery)) {
                    return true;
                }
                
                // Search in ticket description
                if (ticket.description && ticket.description.toLowerCase().includes(searchQuery)) {
                    return true;
                }
                
                // Search in priority level
                if (ticket.level && ticket.level.toLowerCase().includes(searchQuery)) {
                    return true;
                }
                
                // Search in product name
                if (ticket.product && ticket.product.name && ticket.product.name.toLowerCase().includes(searchQuery)) {
                    return true;
                }
                
                // Search in stage name
                const ticketStage = stages.find(stage => stage.id === ticket.stage_id);
                if (ticketStage && ticketStage.name.toLowerCase().includes(searchQuery)) {
                    return true;
                }
                
                return false;
            });
            
            // Show search results counter
            const resultCount = filteredTickets.length;
            const resultText = resultCount === 1 ? '1 ticket found' : `${resultCount} tickets found`;
            $('#searchResults').text(resultText).show();
        }
        
        // Re-render tickets with filtered results
        renderTicketsInStages();
    }

    // Clear form when modals are hidden
    $('#addStageModal').on('hidden.bs.modal', function() {
        $('#addStageForm')[0].reset();
    });

    $('#editStageModal').on('hidden.bs.modal', function() {
        $('#editStageForm')[0].reset();
    });

    $('#addTicketModal').on('hidden.bs.modal', function() {
        $('#addTicketForm')[0].reset();
    });

    $('#editTicketModal').on('hidden.bs.modal', function() {
        $('#editTicketForm')[0].reset();
    });
</script>
@endsection