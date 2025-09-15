@extends('pages.page')
@section('page-content')
<div class="dashboard">
    <h1>Tickets Management</h1>
    <p>Manage your tickets and stages!</p>
</div>
<div>
    <div class="px-4 px-lg-6">
        <h2 class="mb-5">Tickets</h2>
        <div class="d-xl-flex justify-content-between">
            <div class="mb-3">
                <button class="btn btn-primary me-4" type="button" data-bs-toggle="modal" data-bs-target="#addTicketModal" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                    <span class="fas fa-plus me-2"></span>Add Ticket
                </button>
                <button class="btn btn-success me-4" type="button" data-bs-toggle="modal" data-bs-target="#addStageModal" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                    <span class="fas fa-plus me-2"></span>Add Stage
                </button>
                <button class="btn btn-link text-body px-0">
                    <span class="fa-solid fa-file-export fs-9 me-2"></span>Export
                </button>
            </div>
            <div class="d-flex mb-4">
                <div class="search-box">
                    <form class="position-relative">
                        <input class="form-control search-input search" type="search" placeholder="Search by name" aria-label="Search" />
                        <span class="fas fa-search search-box-icon"></span>
                    </form>
                </div>
                <select class="form-select w-auto mx-2" id="select-tickets">
                    <option>All Tickets</option>
                </select>
                <button class="btn px-3 btn-phoenix-secondary" type="button" data-bs-toggle="modal" data-bs-target="#reportsFilterModal" aria-haspopup="true" aria-expanded="false" data-bs-reference="parent">
                    <span class="fa-solid fa-filter text-primary" data-fa-transform="down-3"></span>
                </button>
            </div>
        </div>
    </div>
    <div class="px-4 px-lg-6 scrollbar">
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
            <form method="POST" action="#" id="addTicketForm" data-route="#">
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
                                <label for="ticketPriority" class="form-label">Priority</label>
                                <select class="form-select" id="ticketPriority" name="priority">
                                    <option value="low">Low</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="high">High</option>
                                    <option value="urgent">Urgent</option>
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
                                <label for="ticketStage" class="form-label">Stage</label>
                                <select class="form-select" id="ticketStage" name="stage_id">
                                    <!-- Stages will be loaded dynamically -->
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ticketAssignee" class="form-label">Assignee</label>
                                <input type="text" class="form-control" id="ticketAssignee" name="assignee">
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

<script>
    let stages = [];
    
    // Set up CSRF token for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function () {
        loadStages();
        setupFormHandlers();
    });

    function loadStages() {
        $.ajax({
            url: '{{ route("api.stages.datatable") }}',
            type: 'POST',
            success: function(response) {
                if (response.success) {
                    stages = response.data;
                    renderStages();
                    populateStageDropdown();
                } else {
                    App.Toast.showToast({
                        title: 'Error!',
                        message: 'Failed to load stages',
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

    function renderStages() {
        const container = $('#stagesContainer');
        container.empty();

        stages.forEach(stage => {
            const stageHtml = `
                <div class="deals-col me-4" data-stage-id="${stage.id}">
                    <div class="d-flex align-items-center justify-content-between position-sticky top-0 z-1 bg-body">
                        <div>
                            <h5 class="mb-2">${stage.name}</h5>
                            <p class="fs-9 text-body-tertiary mb-1">Tickets Count:</p>
                            <h4 class="mb-3">0</h4>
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
                    <div class="scrollbar deals-items-container">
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
    }

    function populateStageDropdown() {
        const dropdown = $('#ticketStage');
        dropdown.empty();
        
        stages.forEach(stage => {
            dropdown.append(`<option value="${stage.id}">${stage.name}</option>`);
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
                        if (response.success) {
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

    // Clear form when modals are hidden
    $('#addStageModal').on('hidden.bs.modal', function() {
        $('#addStageForm')[0].reset();
    });

    $('#editStageModal').on('hidden.bs.modal', function() {
        $('#editStageForm')[0].reset();
    });
</script>
@endsection