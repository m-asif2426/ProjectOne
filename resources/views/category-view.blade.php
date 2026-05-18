@extends('layouts.app')

@section('content')

<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                    <div class="bz-breadcrumb-content">
                        <h3 class="bz-breadcrumb-content-title">{{ $category->name }} Collection</h3>
                        <span class="bz-breadcrumb-content-subtitle">
                            Explore our latest designs in {{ $category->name }}.
                        </span>
                    </div>
                    <div class="bz-breadcrumb-list">
                        <a href="{{ route('welcome') }}">Home</a>
                        <span>{{ $category->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="shop-area pt-60 pb-60">
    <div class="container">
        <div class="row">
            
            <div class="col-xl-3 col-lg-4">
                <div class="bz-shop-sidebar mb-40">
                    
                    <div class="bz-shop-sidebar-categories mb-30">
                        <h3 class="bz-shop-sidebar-categories-title d-inline-block">Browse Categories</h3>
                        <div class="bz-shop-sidebar-categories-list">
                            <ul>
                                @foreach($globalCategories as $cat)
                                    <li>
                                        <a href="{{ route('category.view', $cat->slug) }}" 
                                           class="{{ $cat->id == $category->id ? 'text-danger fw-bold' : '' }}">
                                            {{ $cat->name }}
                                        </a>
                                        
                                        @if($cat->children->count() > 0)
                                            <ul style="padding-left: 15px; margin-bottom: 10px;">
                                                @foreach($cat->children as $child)
                                                    <li>
                                                        <a href="{{ route('category.view', $child->slug) }}" style="font-size: 13px; color: #666;">
                                                            - {{ $child->name }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="bz-shop-sidebar-price mb-30">
                        <h3 class="bz-shop-sidebar-price-title d-inline-block mb-30">Price Filter</h3>
                        <div class="slider-range-amount">
                            <input type="range" class="form-range" min="0" max="10000" id="customRange">
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-xl-9 col-lg-8">
                
                <div class="bz-shop-topbar-filter-wrapper mb-40">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <span class="bz-shop-topbar-left-text">Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} results</span>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <select class="form-select w-auto d-inline-block">
                                <option>Default Sorting</option>
                                <option>Price: Low to High</option>
                                <option>Price: High to Low</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="shop-grid-product-tab-wrapper">
                    <div class="row">
                        
                        @forelse($products as $product)
                        <div class="col-xl-4 col-lg-6 col-md-6">
                            <div class="bz-season-item mb-40">
                                <div class="bz-season-item-wrapper position-relative">
                                    
                                    <div class="bz-season-item-img w_img">
                                        <a href="{{ route('shopdetails', $product->id) }}">
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="height: 300px; width: 100%; object-fit: cover;">
                                        </a>
                                        
                                        @if($product->sale_price)
                                            <span class="sale">Sale</span>
                                        @elseif($product->is_trending)
                                            <span class="trend">Trending</span>
                                        @endif
                                    </div>
                                    
                                    <div class="bz-season-item-hover-wrapper">
                                        <div class="bz-season-item-hover">
                                            <div class="bz-season-item-hover-cart">
                                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" style="background:none; border:none; color:white; font-weight:bold; cursor:pointer;">
                                                        Add to Cart
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bz-season-item-content pt-20">
                                    <h4 class="bz-season-item-content-title">
                                        <a href="{{ route('shopdetails', $product->id) }}">{{ $product->name }}</a>
                                    </h4>
                                    
                                    <span class="price-bottom">
                                        @if($product->sale_price)
                                            <del class="text-muted mr-2">${{ $product->price }}</del>
                                            <span class="text-danger">${{ $product->sale_price }}</span>
                                        @else
                                            ${{ $product->price }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <h3>No products found in this category.</h3>
                                <p>Try checking other categories.</p>
                                <a href="{{ route('shop') }}" class="btn btn-dark mt-3">View All Products</a>
                            </div>
                        @endforelse

                    </div>

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="bz-shop-paginate mt-15 text-center">
                                {{ $products->links() }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection