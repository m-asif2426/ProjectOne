@extends('layouts.app')

@section('content')

<div class="container pt-100 pb-100">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0">Order #{{ $order->id }} Details</h5>
                    <a href="{{ route('my.orders') }}" class="btn btn-sm btn-light border">Back</a>
                </div>
                <div class="card-body">
                    
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <h6 class="text-muted">Status:</h6>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending Approval</span>
                            @elseif($order->status == 'processing')
                                <span class="badge bg-info">Processing</span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success">Delivered</span>
                            @else
                                <span class="badge bg-danger">Cancelled</span>
                            @endif
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <h6 class="text-muted">Date:</h6>
                            <p class="fw-bold">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                        </div>
                    </div>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>Rs. {{ number_format($item->price) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-end">Rs. {{ number_format($item->price * $item->quantity) }}</td>
                            </tr>
                            @endforeach
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Grand Total</td>
                                <td class="text-end fw-bold text-success">Rs. {{ number_format($order->total_amount) }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="alert alert-secondary mt-3">
                        <strong>Shipping Address:</strong> <br>
                        {{ $order->address }}, {{ $order->city }} - {{ $order->postal_code }} <br>
                        Phone: {{ $order->phone }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection