@extends('layouts.app')

@section('content')

    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                        <div class="bz-breadcrumb-content">
                            <h3 class="bz-breadcrumb-content-title">Cart</h3>
                            <span class="bz-breadcrumb-content-subtitle">
                                Fashion is the armor to survive the reality of everyday life.
                            </span>
                        </div>
                        <div class="bz-breadcrumb-list">
                            <a href="{{ route('welcome') }}">Home</a>
                            <span>Cart</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="cart-area pt-60 pb-70">
        <div class="container">
            <div class="row">
                
                <div class="col-xl-8 col-lg-8">
                    <div class="bz-shopping-cart-table cart-page table-full mb-20">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0 @endphp
                                @if(session('cart'))
                                    @foreach(session('cart') as $id => $details)
                                        @php $total += $details['price'] * $details['quantity'] @endphp
                                        <tr>
                                            <td>
                                                <div class="bz-shopping-cart-product-box">
                                                    <div class="action-close">
                                                        <a href="{{ route('cart.remove', ['id' => $id]) }}"><i class="fal fa-times"></i></a>
                                                    </div>
                                                    
                                                    <div class="image">
                                                        <img src="{{ asset('storage/' . $details['image']) }}" alt="{{ $details['name'] }}">
                                                    </div>
                                                    <div class="title-wrap">
                                                        <h4 class="title"><a href="{{ route('product.details', $id) }}">{{ $details['name'] }}</a></h4>
                                                    </div>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="bz-product-cart-price">
                                                    <span>Rs. {{ number_format($details['price']) }}</span>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="bz-shop-details-content-quantity-box">
                                                    <span class="qty-display">{{ $details['quantity'] }}</span>
                                                </div>
                                            </td>
                                            
                                            <td>
                                                <div class="bz-product-cart-price">
                                                    <span>Rs. {{ number_format($details['price'] * $details['quantity']) }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="text-center py-5">
                                            <h4>Your cart is currently empty.</h4>
                                            <a href="{{ route('shop') }}" class="btn btn-dark mt-3">Return to Shop</a>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>

                        @if(session('cart'))
                        <div class="apply-coupon-button mt-30">
                            <form action="#">
                                <input type="text" placeholder="Coupon Code">
                                <button type="submit">Apply Coupon</button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4">
                    <div class="bz-cart-total-box-wrapper ml-30 mb-40">
                        <h4 class="bz-cart-total-box-title">Order Summary</h4>
                        
                        <div class="bz-cart-total-box-inner-box">
                            <ul>
                                <li class="b-bottom">
                                    <span class="cart-total-label">Subtotal</span>
                                    <span class="cart-total-value">Rs. {{ number_format($total ?? 0) }}</span>
                                </li>
                                <li>
                                    <span class="cart-total-label">Shipping Cost</span>
                                    <span class="cart-total-value text-success">Free</span>
                                </li>
                                <li class="b-top">
                                    <span class="cart-total-label">Total</span>
                                    <span class="cart-total-value">Rs. {{ number_format($total ?? 0) }}</span>
                                </li>
                            </ul>
                        </div>

                        @if(session('cart'))
                            <div class="cart-total-button">
                                <a href="{{ route('checkout') }}" class="cart-total-btn">Proceed To Checkout</a>
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="bz-shop-feature pb-70">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-lg-4">
                    <div class="bz-shop-feature-item mb-40">
                        <div class="bz-shop-feature-item-heading">
                            <i class="fal fa-tshirt bz-shop-feature-item-heading-icon"></i>
                            <h5 class="bz-shop-feature-item-heading-title"><a href="{{ route('shop') }}">Quality Materials</a></h5>
                        </div>
                        <p class="bz-shop-feature-item-text">Best quality clothes for your comfort.</p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="bz-shop-feature-item mb-40">
                        <div class="bz-shop-feature-item-heading">
                            <i class="far fa-shopping-bag bz-shop-feature-item-heading-icon"></i>
                            <h5 class="bz-shop-feature-item-heading-title"><a href="#">Free Shipping</a></h5>
                        </div>
                        <p class="bz-shop-feature-item-text">Free shipping on all orders over Rs. 5000.</p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="bz-shop-feature-item mb-40">
                        <div class="bz-shop-feature-item-heading">
                            <i class="fal fa-usd-square bz-shop-feature-item-heading-icon"></i>
                            <h5 class="bz-shop-feature-item-heading-title"><a href="#">Secure Payment</a></h5>
                        </div>
                        <p class="bz-shop-feature-item-text">100% secure payment methods.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .qty-display {
            padding: 10px 15px; 
            border: 1px solid #ddd; 
            display: inline-block;
            font-weight: bold;
            min-width: 40px;
            text-align: center;
        }
    </style>

@endsection