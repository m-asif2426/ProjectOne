@extends('layouts.admin')

@section('content')

{{-- 1. Custom CSS --}}
<style>
    /* Card Styling */
    .custom-card {
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        border: none;
    }
    .custom-header {
        background: linear-gradient(45deg, #198754, #20c997);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 15px 25px;
    }

    /* DataTable Styling */
    table.dataTable thead th {
        background-color: #f8f9fa;
        color: #333;
        font-weight: 700;
        border-bottom: 2px solid #198754;
    }
    table.dataTable tbody tr:hover {
        background-color: #f1fcf5; /* Hover effect */
        cursor: pointer;
    }
    .product-img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #ddd;
    }
    .badge-featured {
        background-color: #ffc107;
        color: #000;
        font-size: 10px;
        padding: 4px 8px;
        border-radius: 20px;
    }
</style>

{{-- 2. HTML Structure --}}
<div class="card custom-card mt-4">
    <div class="card-header custom-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-boxes me-2"></i> Product List</h4>
        <a href="{{ route('admin.products.create') }}" class="btn btn-light btn-sm fw-bold">
            <i class="fas fa-plus"></i> Add New Product
        </a>
    </div>
    <div class="card-body">
        
        <div class="table-responsive">
            <table id="productsTable" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Tags</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    </tbody>
            </table>
        </div>

    </div>
</div>

@endsection

@section('scripts')
{{-- 3. jQuery & DataTables CDN (Agar layout me nahi hai to) --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

{{-- 4. AJAX Script --}}
<script>
    $(document).ready(function() {
        
        // DataTable Initialize
        $('#productsTable').DataTable({
            processing: true, // Show 'Processing...' text
            serverSide: false, // Client side processing (Easy for beginners)
            ajax: "{{ route('admin.products.index') }}", // URL jahan se JSON aayega
            columns: [
                { data: 'id' },
                
                // Image Column Customization
                { 
                    data: 'image',
                    render: function(data, type, row) {
                        return `<img src="/storage/${data}" class="product-img" alt="Product">`;
                    }
                },
                
                { data: 'name' },
                
                // Nested data (Category Name)
                { 
                    data: 'category.name',
                    defaultContent: '<span class="text-muted">No Category</span>' 
                },
                
                { 
                    data: 'price',
                    render: function(data) {
                        return '$' + data;
                    }
                },

                // Tags Column (Featured/Trending)
                {
                    data: null,
                    render: function(data, type, row) {
                        let tags = '';
                        if(row.is_featured == 1) tags += '<span class="badge badge-featured me-1">Featured</span>';
                        if(row.is_trending == 1) tags += '<span class="badge bg-danger">Hot</span>';
                        return tags;
                    }
                },

                // Action Buttons (Edit/Delete)
                {
                    data: 'id',
                    render: function(data, type, row) {
                        return `
                            <a href="/admin/products/edit/${data}" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
                            <button class="btn btn-danger btn-sm delete-btn" data-id="${data}"><i class="fas fa-trash"></i></button>
                        `;
                    }
                }
            ]
        });

    });
</script>
@endsection       