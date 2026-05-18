<footer class="bz-footer">
        <div class="container">
            <div class="bz-footer-top pt-60 pb-20">
                <div class="row justify-content-between">
                    
                    <div class="col-xl-4 col-lg-4 col-md-7 col-sm-7">
                        <div class="bz-footer-widget mb-40">
                            <div class="bz-footer-logo mb-25">
                                <a href="{{ route('welcome') }}">
                                    <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Logo">
                                </a>
                            </div>
                            <p class="bz-footer-widget-address mb-20">
                                Riyyan Collection HQ <br>
                                Lahore, Pakistan
                            </p>
                            <div class="bz-footer-widget-phone mb-40">
                                <a href="tel:+923145025152">+92 314 5025152</a>
                            </div>
                            <div class="bz-footer-widget-payment">
                                <h4 class="bz-footer-widget-payment-title mb-25">Secure online payment</h4>
                                <img src="{{ asset('assets/img/footer/payment.png') }}" alt="Payments">
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-2 col-md-5 col-sm-5">
                        <div class="bz-footer-widget mb-40">
                            <h4 class="bz-footer-widget-title mb-25">Products</h4>
                            <div class="bz-footer-widget-list">
                                <ul>
                                    <li><a href="{{ route('shop') }}">New Arrivals</a></li>
                                    <li><a href="{{ route('shop') }}">Best Sales</a></li>
                                    <li><a href="{{ route('category.women') }}">Women Collection</a></li>
                                    <li><a href="{{ route('category.men') }}">Men Collection</a></li>
                                    <li><a href="{{ route('category.kids') }}">Kids Collection</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-2 col-md-7 col-sm-7">
                        <div class="bz-footer-widget mb-40">
                            <h4 class="bz-footer-widget-title mb-25">About Riyyan</h4>
                            <div class="bz-footer-widget-list">
                                <ul>
                                    <li><a href="{{ route('contact') }}">About us</a></li>
                                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                                    <li><a href="{{ route('contact') }}">Privacy Policy</a></li>
                                    <li><a href="{{ route('contact') }}">Terms & Conditions</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-3 col-md-5 col-sm-5">
                        <div class="bz-footer-widget mb-40">
                            <h4 class="bz-footer-widget-title mb-25">Information</h4>
                            <div class="bz-footer-widget-list">
                                <ul>
                                    <li><a href="{{ route('wishlist') }}">My Wishlist</a></li>
                                    <li><a href="{{ route('cart') }}">Shopping Cart</a></li>
                                    <li><a href="{{ route('my.orders') }}">Track Order</a></li>
                                    <li><a href="{{ route('login') }}">Login / Register</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="bz-footer-copyright">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-6 col-sm-7">
                        <p class="bz-footer-copyright-text text-center text-sm-start">
                            &copy; 2025 All Rights Reserved by <a href="#">Riyyan Collection</a>
                        </p>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-5">
                        <div class="bz-footer-copyright-social text-sm-end text-center">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>