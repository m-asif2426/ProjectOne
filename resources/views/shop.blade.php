@extends('layouts.app')

@section('content')

    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                        <div class="bz-breadcrumb-content">
                            <h3 class="bz-breadcrumb-content-title">Shop</h3>
                            <span class="bz-breadcrumb-content-subtitle">
                                Fashion is the armor to survive the reality of everyday life.
                            </span>
                        </div>
                        <div class="bz-breadcrumb-list">
                            <a href="{{ route('welcome') }}">Home</a>
                            <span>Shop</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="shop-area">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    
                    <div class="shop-filter-visibilit-hidden">
                        <div class="bz-shop-filter-summary mb-40 pt-55 pb-55 pl-60 pr-60 bz-shop-border">
                            <div class="bz-shop-sidebar">
                                <div class="row">
                                    <div class="col-xl-7 col-lg-7">
                                        <div class="bz-shop-filter-summary-wrap">
                                            <div class="bz-shop-filter-summery-inner-wrap">
                                                <div class="bz-shop-filter-summary-wrap-top d-flex justify-content-between align-items-center">
                                                    
                                                    <div class="bz-shop-sidebar-search mb-30 w-100" style="max-width: 300px;">
                                                        <h3 class="bz-shop-sidebar-categories-title d-inline-block">Search</h3>
                                                        <form action="{{ route('shop') }}" method="GET">
                                                            <div class="input-group">
                                                                <input type="text" name="search" class="form-control" placeholder="Search..." value="{{ request('search') }}">
                                                                <button type="submit" class="btn btn-dark"><i class="far fa-search"></i></button>
                                                            </div>
                                                        </form>
                                                    </div>

                                                    <div class="bz-shop-sidebar-categories mb-30">
                                                        <h3 class="bz-shop-sidebar-categories-title d-inline-block">Categories</h3>
                                                        <div class="bz-shop-sidebar-categories-list">
                                                            <ul>
                                                                @foreach($categories as $category)
                                                                    <li>
                                                                        <a href="{{ route('category.view', $category->slug) }}">
                                                                            {{ $category->name }} 
                                                                            <span>({{ $category->products_count }})</span>
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content" id="nav-product-tabContent">
                        
                        <div class="tab-pane fade show active" id="nav-grid" role="tabpanel">
                            <div class="shop-grid-product-tab-wrapper">
                                <div class="row">
                                    @forelse($products as $product)
                                    <div class="col-xl-4 col-lg-6 col-md-6">
                                        <div class="bz-season-item mb-40">
                                            <div class="bz-season-item-wrapper position-relative">
                                                
                                                <div class="bz-season-item-img w_img">
                                                    <a href="{{ route('product.details', $product->id) }}"> 
                                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-img-custom">
                                                    </a>
                                                    
                                                    @if($product->sale_price)
                                                        <span class="sale">Sale</span>
                                                    @elseif($product->is_trending)
                                                        <span class="trend">Trending</span>
                                                    @endif
                                                </div>
                                                
                                                <div class="bz-season-item-hover-wrapper">
                                                    <div class="bz-season-item-hover">
                                                        <div class="bz-season-item-hover-cart d-flex justify-content-center align-items-center gap-2">
                                                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                                                @csrf
                                                                <input type="hidden" name="quantity" value="1">
                                                                <button type="submit" class="btn-text-only:#000">Add to Cart</button>
                                                            </form>
                                                            <a href="{{ route('wishlist.add', $product->id) }}" class="icon-btn-text:#dc3545">
                                                                <i class="far fa-heart"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="bz-season-item-content pt-20">
                                                <h4 class="bz-season-item-content-title">
                                                    <a href="{{ route('product.details', $product->id) }}">{{ $product->name }}</a>
                                                </h4>
                                                
                                                <div class="bz-season-item-content-rating">
                                                    <span>Stock: {{ $product->stock_quantity }}</span>
                                                </div>

                                                <span class="price-bottom">
                                                    @if($product->sale_price)
                                                        <del class="text-muted mr-2">Rs. {{ number_format($product->price) }}</del>
                                                        Rs. {{ number_format($product->sale_price) }}
                                                    @else
                                                        Rs. {{ number_format($product->price) }}
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                        <div class="col-12 text-center py-5">
                                            <h3>No Products Found</h3>
                                            @if(request('search'))
                                                <p>No results found for "{{ request('search') }}"</p>
                                                <a href="{{ route('shop') }}" class="btn btn-dark mt-2">Clear Search</a>
                                            @endif
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="nav-list" role="tabpanel">
                             </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bz-shop-feature pt-110 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-lg-4">
                    <div class="bz-shop-feature-item mb-40">
                        <div class="bz-shop-feature-item-heading">
                            <i class="fal fa-tshirt bz-shop-feature-item-heading-icon"></i>
                            <h5 class="bz-shop-feature-item-heading-title">Quality Materials</h5>
                        </div>
                        <p class="bz-shop-feature-item-text">Best quality clothes for your comfort.</p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="bz-shop-feature-item mb-40">
                        <div class="bz-shop-feature-item-heading">
                            <i class="far fa-shopping-bag bz-shop-feature-item-heading-icon"></i>
                            <h5 class="bz-shop-feature-item-heading-title">Free Shipping</h5>
                        </div>
                        <p class="bz-shop-feature-item-text">Free shipping on all orders over Rs. 5000.</p>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="bz-shop-feature-item mb-40">
                        <div class="bz-shop-feature-item-heading">
                            <i class="fal fa-usd-square bz-shop-feature-item-heading-icon"></i>
                            <h5 class="bz-shop-feature-item-heading-title">Secure Payment</h5>
                        </div>
                        <p class="bz-shop-feature-item-text">100% secure payment methods.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .product-img-custom {
            height: 380px; 
            width: 100%; 
            object-fit: cover;
        }
        .btn-text-only {
            background: none; 
            border: none; 
            color: white; 
            font-weight: bold; 
            cursor: pointer;
        }
        .icon-btn-text {
            color: white; 
            font-size: 18px; 
            margin-left: 10px;
        }
    </style>

@stop