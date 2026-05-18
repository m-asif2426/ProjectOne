@extends('layouts.app')

@section('content')

<section class="slider-area">
    <div class="bz-single-slider mt-0">
        <div class="container-fluid p-0">
            <div class="swiper-container bz-main-slider-active">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="bz-single-slider-main-bg" style="position: relative;">
                            <a href="{{ route('shop') }}">
                                <img src="{{ asset('assets/img/slider/slider-1.png') }}" alt="Collection" style="width: 100%; height: auto; object-fit: cover;">
                            </a>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="bz-single-slider-main-bg" style="position: relative;">
                            <a href="{{ route('shop') }}">
                                <img src="{{ asset('assets/img/slider/slider-2.png') }}" alt="Collection" style="width: 100%; height: auto; object-fit: cover;">
                            </a>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="bz-single-slider-main-bg" style="position: relative;">
                            <a href="{{ route('shop') }}">
                                <img src="{{ asset('assets/img/slider/slider-bg.png') }}" alt="Collection" style="width: 100%; height: auto; object-fit: cover;">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
    </div>
</section>

<section class="category-area pt-80 pb-80">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="section-title text-center mb-50">
                    <h2 style="font-weight: 700; letter-spacing: 2px; text-transform: uppercase;">SHOP BY CATEGORY</h2>
                    <img src="{{ asset('assets/img/icon/title-icon.png') }}" alt="">
                </div>
            </div>
        </div>

        <div class="bz-category-active swiper-container">
            <div class="swiper-wrapper">
                
                <div class="swiper-slide">
                    <div class="category-item text-center">
                        <a href="{{ route('category.women') }}" class="d-block">
                            <div class="category-img mb-3" style="overflow: hidden; border-radius: 10px;">
                                <img src="{{ asset('assets/img/trending/1.jpg') }}" alt="Women" loading="lazy" style="width: 100%; height: 350px; object-fit: cover; transition: transform 0.5s;">
                            </div>
                            <h5 class="category-title text-uppercase fw-bold text-dark">WOMEN</h5>
                        </a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="category-item text-center">
                        <a href="{{ route('category.men') }}" class="d-block">
                            <div class="category-img mb-3" style="overflow: hidden; border-radius: 10px;">
                                <img src="{{ asset('assets/img/trending/2.jpg') }}" alt="Men" loading="lazy" style="width: 100%; height: 350px; object-fit: cover; transition: transform 0.5s;">
                            </div>
                            <h5 class="category-title text-uppercase fw-bold text-dark">MEN</h5>
                        </a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="category-item text-center">
                        <a href="{{ route('shop') }}" class="d-block">
                            <div class="category-img mb-3" style="overflow: hidden; border-radius: 10px;">
                                <img src="{{ asset('assets/img/trending/3.jpg') }}" alt="Kids" loading="lazy" style="width: 100%; height: 350px; object-fit: cover; transition: transform 0.5s;">
                            </div>
                            <h5 class="category-title text-uppercase fw-bold text-dark">KIDS</h5>
                        </a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="category-item text-center">
                        <a href="{{ route('shop') }}" class="d-block">
                            <div class="category-img mb-3" style="overflow: hidden; border-radius: 10px;">
                                <img src="{{ asset('assets/img/trending/4.jpg') }}" alt="Luxury" loading="lazy" style="width: 100%; height: 350px; object-fit: cover; transition: transform 0.5s;">
                            </div>
                            <h5 class="category-title text-uppercase fw-bold text-dark">LUXURY</h5>
                        </a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="category-item text-center">
                        <a href="{{ route('shop') }}" class="d-block">
                            <div class="category-img mb-3" style="overflow: hidden; border-radius: 10px;">
                                <img src="{{ asset('assets/img/trending/5.jpg') }}" alt="New In" loading="lazy" style="width: 100%; height: 350px; object-fit: cover; transition: transform 0.5s;">
                            </div>
                            <h5 class="category-title text-uppercase fw-bold text-dark">NEW IN</h5>
                        </a>
                    </div>
                </div>

            </div>
            <div class="swiper-pagination mt-4"></div>
        </div>
    </div>
</section>

<section class="season-area pt-50 pb-100 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="section-title text-center mb-50">
                    <h3 style="font-weight: bold;">TRENDING NOW</h3>
                    <p class="text-muted">Top picks for this season</p>
                </div>
            </div>
        </div>

        <div class="bz-product-active swiper-container">
            <div class="swiper-wrapper">
                @foreach($newArrivals as $product)
                <div class="swiper-slide">
                    <div class="bz-season-item bg-white p-2 shadow-sm" style="border-radius: 10px;">
                        <div class="bz-season-item-wrapper position-relative">
                            <div class="bz-season-item-img w_img">
                                <a href="{{ route('product.details', $product->id) }}">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy" style="height: 350px; object-fit: cover; border-radius: 5px;">
                                </a>
                                @if($product->is_trending)
                                    <span class="trend bg-danger text-white px-2 py-1" style="font-size: 12px; position: absolute; top: 10px; left: 10px;">Trending</span>
                                @endif
                            </div>
                            <div class="bz-season-item-hover-wrapper">
                                <div class="bz-season-item-hover">
                                    <div class="bz-season-item-hover-cart">
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" style="background: white; color: black; border: none; font-weight: bold; padding: 10px 20px; cursor: pointer;">Add to Cart</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bz-season-item-content pt-3 text-center">
                            <h5 class="bz-season-item-content-title">
                                <a href="{{ route('product.details', $product->id) }}" class="text-dark">{{ $product->name }}</a>
                            </h5>
                            <span class="price-bottom text-warning fw-bold">Rs. {{ number_format($product->price) }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination mt-4"></div>
        </div>
    </div>
</section>

<section class="info-bar-area py-5 border-top border-bottom">
    <div class="container">
        <div class="row text-center">
            <div class="col-lg-3 col-6 mb-3 mb-lg-0 border-end">
                <a href="#0" class="d-block text-dark text-decoration-none">
                    <i class="fal fa-shipping-fast fa-2x mb-2 text-warning"></i>
                    <h6 class="mb-0">Track Your Order</h6>
                    <small class="text-muted">Quick update</small>
                </a>
            </div>
            <div class="col-lg-3 col-6 mb-3 mb-lg-0 border-end">
                <a href="{{ route('contact') }}" class="d-block text-dark text-decoration-none">
                    <i class="fal fa-map-marker-alt fa-2x mb-2 text-warning"></i>
                    <h6 class="mb-0">Store Locator</h6> <small class="text-muted">Find nearby store</small>
                </a>
            </div>
            <div class="col-lg-3 col-6 border-end">
                <a href=" {{ route('contact') }} " class="d-block text-dark text-decoration-none">
                    <i class="fal fa-headset fa-2x mb-2 text-warning"></i>
                    <h6 class="mb-0">Support 24/7</h6>
                    <small class="text-muted">Contact us anytime</small>
                </a>
            </div>
            <div class="col-lg-3 col-6">
                <div class="d-block">
                    <i class="fal fa-money-bill-wave fa-2x mb-2 text-warning"></i>
                    <h6 class="mb-0">Payment Methods</h6>
                    <small class="text-muted">COD, Visa, Master</small>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="brand-area pt-70 pb-70">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8">
                <div class="section-title text-center mb-40">
                    <h4 style="font-weight: bold; color: #555;">OUR PARTNERS</h4>
                </div>
            </div>
        </div>
        <div class="bz-brand-active swiper-container">
            <div class="swiper-wrapper align-items-center">
                <div class="swiper-slide"><div class="bz-brand-img text-center"><img src="{{ asset('assets/img/brand/brand-1.png') }}" alt="Brand 1"></div></div>
                <div class="swiper-slide"><div class="bz-brand-img text-center"><img src="{{ asset('assets/img/brand/brand-2.png') }}" alt="Brand 2"></div></div>
                <div class="swiper-slide"><div class="bz-brand-img text-center"><img src="{{ asset('assets/img/brand/brand-3.png') }}" alt="Brand 3"></div></div>
                <div class="swiper-slide"><div class="bz-brand-img text-center"><img src="{{ asset('assets/img/brand/brand-4.png') }}" alt="Brand 4"></div></div>
                <div class="swiper-slide"><div class="bz-brand-img text-center"><img src="{{ asset('assets/img/brand/brand-5.png') }}" alt="Brand 5"></div></div>
                <div class="swiper-slide"><div class="bz-brand-img text-center"><img src="{{ asset('assets/img/brand/brand-1.png') }}" alt="Brand 6"></div></div>
            </div>
        </div>
    </div>
</section>

<section class="apps-area" style="background-image: url('{{ asset('assets/img/apps/appsBg.png') }}'); background-size: cover;">
    <div class="bz-apps pt-80 pb-80">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6 col-lg-6">
                    <div class="bz-apps-content text-white">
                        <h2 class="mb-3">Download Our Mobile App</h2>
                        <p class="mb-4">Shop faster and easier with our exclusive app. Get notified about sales and new arrivals instantly.</p>
                        <div class="bz-apps-content-download d-flex gap-3">
                            <a href="#"><img src="{{ asset('assets/img/apps/download-1.png') }}" alt="Google Play"></a>
                            <a href="#"><img src="{{ asset('assets/img/apps/download-2.png') }}" alt="App Store"></a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 d-none d-lg-block text-end">
                    <img src="{{ asset('assets/img/apps/mobile.png') }}" alt="Mobile App" style="max-height: 400px;">
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .category-item:hover .category-img img {
        transform: scale(1.1);
    }
    .category-item:hover .category-title {
        color: #c5a982 !important; /* Gold Color */
    }
    .info-bar-area { background-color: #ffffff; }
    .info-bar-area i { color: #333; }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Main Slider
        new Swiper('.bz-main-slider-active', {
            loop: true,
            autoplay: { delay: 4000, disableOnInteraction: false },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            pagination: { el: '.swiper-pagination', clickable: true },
        });

        // 2. Category Slider (NEW STATIC SLIDER)
        new Swiper('.bz-category-active', {
            slidesPerView: 4, 
            spaceBetween: 30,
            loop: true,
            autoplay: { delay: 3500, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
            breakpoints: {
                320: { slidesPerView: 1 },
                576: { slidesPerView: 2 },
                992: { slidesPerView: 3 },
                1200: { slidesPerView: 4 },
            }
        });

        // 3. Trending Products Slider
        new Swiper('.bz-product-active', {
            slidesPerView: 4,
            spaceBetween: 30,
            loop: true,
            autoplay: { delay: 3000, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
            breakpoints: {
                320: { slidesPerView: 1 },
                576: { slidesPerView: 2 },
                768: { slidesPerView: 3 },
                1200: { slidesPerView: 4 },
            }
        });

        // 4. Brand Slider
        new Swiper('.bz-brand-active', {
            slidesPerView: 5,
            spaceBetween: 30,
            loop: true,
            autoplay: { delay: 2500, disableOnInteraction: false },
            breakpoints: {
                320: { slidesPerView: 2 },
                576: { slidesPerView: 3 },
                768: { slidesPerView: 4 },
                1200: { slidesPerView: 5 },
            }
        });
    });
</script>

@stop