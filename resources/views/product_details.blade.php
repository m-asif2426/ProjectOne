@extends('layouts.app')

@section('content')

<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                    <div class="bz-breadcrumb-content">
                        <h3 class="bz-breadcrumb-content-title">{{ $product->name }}</h3>
                        <span class="bz-breadcrumb-content-subtitle">Product Details</span>
                    </div>
                    <div class="bz-breadcrumb-list">
                        <a href="{{ route('welcome') }}">Home</a>
                        <a href="{{ route('shop') }}">Shop</a>
                        <span>{{ $product->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="product-details-area pt-100 pb-70">
    <div class="container">
        <div class="row">
            
            <div class="col-xl-6 col-lg-6 mb-30">
                <div class="product-details-img-wrap">
                    <div class="product-details-img-active">
                        <div class="product-details-img-item">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; border-radius: 10px;">
                            
                            @if($product->sale_price)
                                <span class="sale-badge" style="position: absolute; top: 20px; left: 20px; background: red; color: white; padding: 5px 10px; border-radius: 5px;">Sale</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 mb-30">
                <div class="product-details-content">
                    
                    <h2 class="title">{{ $product->name }}</h2>
                    
                    <div class="price-wrap mt-20 mb-20">
                        @if($product->sale_price)
                            <span class="new-price text-danger fs-3 fw-bold">Rs. {{ number_format($product->sale_price) }}</span>
                            <span class="old-price text-muted text-decoration-line-through ms-2">Rs. {{ number_format($product->price) }}</span>
                        @else
                            <span class="new-price fs-3 fw-bold">Rs. {{ number_format($product->price) }}</span>
                        @endif
                    </div>

                    <div class="product-stock mb-20">
                        @if($product->stock_quantity > 0)
                            <span class="badge bg-success">In Stock ({{ $product->stock_quantity }} Available)</span>
                        @else
                            <span class="badge bg-danger">Out of Stock</span>
                        @endif
                    </div>

                    <p class="desc mb-30">{{ $product->description }}</p>

                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        
                        <div class="product-quantity-cart-action d-flex align-items-center gap-3 mb-30">
                            
                            <div class="product-quantity-box">
                                <label for="qty" class="fw-bold me-2">Qty:</label>
                                <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $product->stock_quantity }}" class="form-control d-inline-block" style="width: 80px;">
                            </div>

                            @if($product->stock_quantity > 0)
                                <button type="submit" class="btn btn-dark btn-lg">Add to Cart</button>
                            @else
                                <button type="button" class="btn btn-secondary btn-lg" disabled>Out of Stock</button>
                            @endif

                            <a href="{{ route('wishlist.add', $product->id) }}" class="btn btn-outline-danger btn-lg" title="Add to Wishlist">
                                <i class="far fa-heart"></i>
                            </a>
                        </div>
                    </form>

                    <div class="product-meta mt-30 pt-30 border-top">
                        <ul style="list-style: none; padding: 0;">
                            <li class="mb-2"><strong>SKU:</strong> {{ $product->sku ?? 'N/A' }}</li>
                            <li class="mb-2"><strong>Category:</strong> {{ $product->category->name ?? 'Uncategorized' }}</li>
                            @if($product->is_featured)
                                <li class="text-warning"><i class="fas fa-star"></i> Featured Product</li>
                            @endif
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

@endsection