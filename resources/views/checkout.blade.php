@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Billing Details</h2>
    
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('place.order') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-7">
                <div class="card p-4 shadow-sm">
                    <h4>Shipping Information</h4>
                    <hr>
                    
                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" class="form-control" value="{{ Auth::user()->name ?? '' }}" readonly style="background-color: #e9ecef;">
                        <small class="text-muted">Logged in as {{ Auth::user()->email ?? '' }}</small>
                    </div>

                    <div class="mb-3">
                        <label>Phone Number <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="phone" 
                               class="form-control @error('phone') is-invalid @enderror" 
                               placeholder="0300-1234567" 
                               value="{{ old('phone') }}" 
                               required>
                        @error('phone')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label>City <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="city" 
                               class="form-control @error('city') is-invalid @enderror" 
                               placeholder="Lahore, Karachi..." 
                               value="{{ old('city') }}" 
                               required>
                        @error('city')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label>Complete Address <span class="text-danger">*</span></label>
                        <textarea name="address" 
                                  class="form-control @error('address') is-invalid @enderror" 
                                  rows="3" 
                                  placeholder="House No, Street, Area..." 
                                  required>{{ old('address') }}</textarea>
                        @error('address')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label>Postal Code <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="postal_code" 
                               class="form-control @error('postal_code') is-invalid @enderror" 
                               placeholder="Zip Code" 
                               value="{{ old('postal_code') }}" 
                               required>
                        @error('postal_code')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card p-4 shadow-sm bg-light">
                    <h4>Order Summary</h4>
                    <hr>
                    <ul class="list-group mb-3">
                        @php $total = 0; @endphp
                        @if(session('cart'))
                            @foreach(session('cart') as $id => $details)
                                @php $total += $details['price'] * $details['quantity'] @endphp
                                <li class="list-group-item d-flex justify-content-between lh-sm">
                                    <div>
                                        <h6 class="my-0">{{ $details['name'] }}</h6>
                                        <small class="text-muted">Qty: {{ $details['quantity'] }}</small>
                                    </div>
                                    <span class="text-muted">Rs. {{ number_format($details['price'] * $details['quantity']) }}</span>
                                </li>
                            @endforeach
                        @else
                            <li class="list-group-item text-center">Your cart is empty!</li>
                        @endif
                        
                        <li class="list-group-item d-flex justify-content-between bg-white mt-2">
                            <span>Total (PKR)</span>
                            <strong>Rs. {{ number_format($total) }}</strong>
                        </li>
                    </ul>

                    @if(session('cart') && count(session('cart')) > 0)
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold">PLACE ORDER</button>
                    @else
                        <a href="{{ route('shop') }}" class="btn btn-primary w-100">Go to Shop</a>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>
@endsection