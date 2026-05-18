<!Doctype html>
<html class="no-js" lang="zxx">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Fashion Clothes</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
		<link rel="shortcut icon" type="image/png" href="assets/logo/logo-1.jpg">

        <!-- Place favicon.ico in the root directory -->

		<!-- CSS here -->
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/fontawesome-all.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/odometer.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/nice-select.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/cross2.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/meanmenu.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/swipper.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/ui-range-slider.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/datepicker.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">

    </head>
    
    <body>
    
    
    @include('layouts.header')

            <main>
                @yield('content')
            </main>
    @include('layouts.footer')


        <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/swipper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.meanmenu.min.js') }}"></script>
<script src="{{ asset('assets/js/wow.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.scrollUp.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/js/odometer.min.js') }}"></script>
<script src="{{ asset('assets/js/appear.min.js') }}"></script>
<script src="{{ asset('assets/js/datepicker.min.js') }}"></script>
<script src="{{ asset('assets/js/select2.min.js') }}"></script>
<script src="{{ asset('assets/js/cross2.min.js') }}"></script>
<script src="{{ asset('assets/js/countdown.js') }}"></script>
<script src="{{ asset('assets/js/jquery-ui-slider-range.js') }}"></script>
<script src="{{ asset('assets/js/back-to-top.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>


<a href="https://wa.me/923145025152?text=Hello%20Riyyan%20Collection,%20I%20need%20more%20info." 
   class="whatsapp-sticky" 
   target="_blank" 
   title="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<style>
    /* WhatsApp Button Design */
    .whatsapp-sticky {
        position: fixed;
        bottom: 30px;       /* Neeche se 30px upar */
        left: 30px;         /* Left side par (Right par Back-to-top button hota hai aksar) */
        width: 60px;
        height: 60px;
        background-color: #25D366; /* WhatsApp Official Green */
        color: #fff;
        border-radius: 50%; /* Gol (Circle) banane ke liye */
        text-align: center;
        font-size: 35px;
        line-height: 60px;  /* Icon ko center karne ke liye */
        box-shadow: 2px 2px 10px rgba(0,0,0,0.2); /* Thoda shadow */
        z-index: 10000;     /* Sabse upar dikhe */
        transition: all 0.3s ease;
    }

    /* Hover Effect */
    .whatsapp-sticky:hover {
        background-color: #128C7E; /* Darker Green on Hover */
        transform: scale(1.1);     /* Thoda bada ho jaye */
        color: #fff;
    }
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // 1. Check karein ke SUCCESS message hai? (Login/Register/Order Success)
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Great!',
                text: "{{ session('success') }}", // Controller se aya hua message
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#fff',
                color: '#333'
            });
        @endif

        // 2. Check karein ke ERROR message hai? (Login Fail/Cart Empty)
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ session('error') }}",
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                background: '#fff',
                color: '#333'
            });
        @endif

    });
</script>

<style>
    /* --- 1. DARK MODE VARIABLES --- */
    :root {
        --bg-color-light: #ffffff;
        --text-color-light: #212529;
        
        --bg-color-dark: #121212;
        --text-color-dark: #e0e0e0;
        --card-bg-dark: #1e1e1e;
        --border-color-dark: #333;
    }

    /* Jab Dark Mode Active ho */
    [data-theme="dark"] body {
        background-color: var(--bg-color-dark) !important;
        color: var(--text-color-dark) !important;
    }

    /* Elements ko Dark karna */
    [data-theme="dark"] .bg-white, 
    [data-theme="dark"] .header-area,
    [data-theme="dark"] .bz-middle-area,
    [data-theme="dark"] .bz-header-main,
    [data-theme="dark"] .submenu,
    [data-theme="dark"] .card,
    [data-theme="dark"] .auth-card {
        background-color: var(--card-bg-dark) !important;
        color: var(--text-color-dark) !important;
        border-color: var(--border-color-dark) !important;
    }

    /* Links aur Text Colors */
    [data-theme="dark"] a, 
    [data-theme="dark"] h1, [data-theme="dark"] h2, [data-theme="dark"] h3, 
    [data-theme="dark"] h4, [data-theme="dark"] h5, [data-theme="dark"] h6,
    [data-theme="dark"] .bz-main-menu ul li a {
        color: var(--text-color-dark) !important;
    }
    
    [data-theme="dark"] input, 
    [data-theme="dark"] textarea, 
    [data-theme="dark"] select {
        background-color: #2d2d2d !important;
        border: 1px solid #444 !important;
        color: #fff !important;
    }

    [data-theme="dark"] .bz-main-menu ul li a:hover {
        color: #c5a982 !important;
    }

    /* --- 2. STICKY HEADER CSS --- */
    .sticky {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 9999;
        background-color: #ffffff;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        animation: slideDown 0.35s ease-out;
        border-top: none !important;
    }

    /* Dark Mode mein Sticky Header ka color */
    [data-theme="dark"] .sticky {
        background-color: #1e1e1e !important;
        border-bottom: 1px solid #333;
    }

    @keyframes slideDown {
        from { transform: translateY(-100%); }
        to { transform: translateY(0); }
    }
</style>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // ==========================
        // 1. DARK MODE LOGIC
        // ==========================
        const toggleBtn = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');
        const html = document.documentElement;

        // Saved Theme Load karein
        const savedTheme = localStorage.getItem('theme') || 'light';
        html.setAttribute('data-theme', savedTheme);
        if(themeIcon) updateIcon(savedTheme);

        // Click Event
        if(toggleBtn){
            toggleBtn.addEventListener('click', (e) => {
                e.preventDefault(); // Click ko block hone se bachaye
                const currentTheme = html.getAttribute('data-theme');
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';

                html.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateIcon(newTheme);
            });
        }

        function updateIcon(theme) {
            if(!themeIcon) return;
            if(theme === 'dark') {
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
                themeIcon.style.color = '#ffc107';
            } else {
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
                themeIcon.style.color = '';
            }
        }

        // ==========================
        // 2. STICKY HEADER LOGIC
        // ==========================
        const header = document.getElementById("sticky-header");

        // Sirf tab chalao agar header element maujood ho (Crash se bachne ke liye)
        if (header) {
            const sticky = header.offsetTop;

            window.onscroll = function() {
                if (window.pageYOffset > sticky) {
                    header.classList.add("sticky");
                } else {
                    header.classList.remove("sticky");
                }
            };
        } else {
            console.error("Error: ID 'sticky-header' not found in header.blade.php");
        }
    });
</script>
    </body>


</html>