@extends('layouts.app')
@section('content')

<!-- bz-contact-area-start -->
<div class="bz-contact-area pt-60 pb-60">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-6">
                <div class="bz-contant-wrapper mb-50">
                    <h4 class="bz-contact-title mb-30">Get in Touch</h4>
                    <div class="bz-contact-input-wrapp">
                        <form action="#">
                            <div class="bz-contact-input-single">
                                <label>Your Name</label>
                                <input type="text" placeholder="Enter your name">
                            </div>
                            <div class="bz-contact-input-single">
                                <label>Your Email</label>
                                <input type="email" placeholder="Enter your email">
                            </div>
                            <div class="bz-contact-input-single">
                                <label>Phone Number</label>
                                <input type="number" placeholder="Enter your number">
                            </div>
                            <div class="bz-contact-input-single">
                                <label>Leave Message</label>
                                <textarea placeholder="Leave your message"></textarea>
                            </div>
                            <div class="bz-contact-submit-button mt-30">
                                <button type="submit">Send Message</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6">
                <div class="bz-contact-map-wrapper mb-50">
                    <h4 class="bz-contact-title mb-30">Contact Information</h4>
                    <div class="bz-contact-map mb-40">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d116834.00977778276!2d90.3492857456473!3d23.780777744622405!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8b087026b81%3A0x8fa563bbdd5904c2!2z4Kai4Ka-4KaV4Ka-!5e0!3m2!1sbn!2sbd!4v1658741387092!5m2!1sbn!2sbd"></iframe>
                    </div>
                    <div class="bz-contact-information mb-15">
                        <div class="row">
                            <div class="col-xl-6 col-lg-12 col-md-6">
                                <div class="bz-contact-information-single mb-25">
                                    <span class="bz-contact-information-icon"><i class="fas fa-map-marker-alt"></i></span>
                                    <div class="bz-contact-information-text">Themeforest, Envanto HQ 24 Fifth st., Los Angeles, USA</div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-12 col-md-6">
                                <div class="bz-contact-information-single mb-25">
                                    <span class="bz-contact-information-icon"><i class="fas fa-phone-alt"></i></span>
                                    <div class="bz-contact-information-text">
                                        <a href="tel:+00(00)123456789">+00 (00) 123 456 789</a> <br>
                                        <a href="tel:+00(00)123456799">+00 (00) 123 456 799</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bz-contact-open-hour">
                        <div class="bz-contact-opent-hour-item">
                            <span class="bz-contact-open-hour-item-text">
                                <span class="bz-contact-day">Everyday</span>
                                <span class="bz-contact-line"></span>
                                <span class="bz-contact-opent-text">Open</span>
                            </span>
                            <span class="bz-contact-open-hour-period">10AM - 6PM</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- bz-contact-area-end -->

<!-- Apps download area start -->
<section class="apps-area">
    <div class="bz-apps">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-xl-5 col-lg-6 col-md-9">
                    <div class="bz-apps-content text-center pt-60 pb-70">
                        <h3 class="bz-apps-content-title">
                            Make your online shop easier with our mobile app
                        </h3>
                        <p class="bz-apps-content-text">
                            We offer high-quality films and the best documentary selection, and the ability to browse alphabetically and by genre
                        </p>
                        <div class="bz-apps-content-download">
                            <img src="assets/img/apps/download-1.png" alt="img">
                            <img src="assets/img/apps/download-2.png" alt="img">
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 offset-xl-1 col-lg-6 d-none d-lg-block">
                    <div class="bz-apps-img w_img">
                        <img src="assets/img/apps/appsBg.png" alt="img">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Apps download area end -->
@stop