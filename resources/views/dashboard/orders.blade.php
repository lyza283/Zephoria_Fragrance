@extends('layouts.base')

@section('body')
@include('layouts.flash-messages')

<div class="card shadow rounded p-4 border-0" style="background: linear-gradient(to right,rgb(255, 255, 255),rgb(255, 255, 255));">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-primary" style="font-family: 'Nunito', sans-serif; letter-spacing: -0.5px;">
                <i class="fas fa-clipboard-list me-2"></i>Order List
            </h2>
            <p class="text-muted small mb-0 mt-1">Manage and track all your orders</p>
        </div>
            <span class="text-muted" style="font-family: 'Nunito', sans-serif;">
                Logged in as: <strong class="text-primary">{{ Auth::user()->name }}</strong>
            </span>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="input-group input-group-merge" style="max-width: 300px;">
                    <span class="input-group-text bg-transparent border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" class="form-control border-start-0" id="orders-search" placeholder="Search orders...">
                </div>
                <div>
                    <button class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <button class="btn btn-primary btn-sm ms-2">
                        <i class="fas fa-download me-1"></i> Export
                    </button>
                </div>
            </div>
            
            <div class="table-responsive">
                {{ $dataTable->table(['class' => 'table table-hover table-striped table-bordered w-100', 'id' => 'orders-table'], true) }}
            </div>
        </div>
    </div>
    
    <div class="d-flex justify-content-end mt-2">
        <small class="text-muted">Last updated: <span id="last-updated">{{ date('Y-m-d H:i') }}</span></small>
    </div>
</div>

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.0.3/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<script src="https://cdn.datatables.net/buttons/1.0.3/js/dataTables.buttons.min.js"></script>
<script src="/vendor/datatables/buttons.server-side.js"></script>
{!! $dataTable->scripts() !!}

<script>
    $(document).ready(function() {
        // Connect search input to datatable
        $('#orders-search').keyup(function() {
            $('#orders-table').DataTable().search($(this).val()).draw();
        });
        
        // Auto-refresh last updated time every minute
        setInterval(function() {
            var now = new Date();
            var formattedDate = now.getFullYear() + '-' + 
                                ('0' + (now.getMonth() + 1)).slice(-2) + '-' + 
                                ('0' + now.getDate()).slice(-2) + ' ' + 
                                ('0' + now.getHours()).slice(-2) + ':' + 
                                ('0' + now.getMinutes()).slice(-2);
            $('#last-updated').text(formattedDate);
        }, 60000);
    });
</script>
@endpush
@endsection