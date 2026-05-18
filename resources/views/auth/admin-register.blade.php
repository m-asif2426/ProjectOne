@extends('layouts.app')

@section('content')
<style>
    /* Styling for Admin Registration */
    .auth-wrapper {
        min-height: 80vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #f8f9fa;
        padding: 40px 0;
    }
    .auth-card {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 650px; /* Wider for 2-column layout */
    }
    .auth-title {
        font-weight: 700;
        color: #333;
        text-align: center;
        margin-bottom: 30px;
    }
    .auth-btn {
        width: 100%;
        padding: 12px;
        font-weight: 600;
        border-radius: 8px;
    }
    .switch-link {
        text-align: center;
        margin-top: 20px;
        font-size: 14px;
    }
</style>

<div class="auth-wrapper">
    <div class="auth-card">
        <h3 class="auth-title">Register as Admin</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.register.post') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <!-- Left Column -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Enter full name" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" placeholder="Choose a username" value="{{ old('username') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control" placeholder="Enter phone number" value="{{ old('phone') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Create password (min 6 chars)" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Re-enter password" required>
                </div>

                <!-- Right Column -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" class="form-control" required>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="super_admin" {{ old('role') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">CNIC / ID Number (Optional)</label>
                    <input type="text" name="cnic" class="form-control" placeholder="e.g. 12345-6789012-3" value="{{ old('cnic') }}">
                </div>

                <div class="col-md-12 mb-4">
                    <label class="form-label">Profile Image (Optional)</label>
                    <input type="file" name="profile_image" class="form-control" accept="image/*">
                </div>

                <div class="col-md-12 mb-3">
                    <button type="submit" class="btn btn-dark auth-btn">Complete Admin Registration</button>
                </div>
            </div>
        </form>

        <div class="switch-link">
            Already have an account? 
            <a href="{{ route('login') }}" class="text-dark fw-bold">Login Here</a>
        </div>
    </div>
</div>
@endsection
