<!DOCTYPE html>

<!--[if IE 8 ]><html class="ie" xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!-->
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<!--<![endif]-->

<head>
    <meta charset="utf-8">
    <meta name="author" content="themesflat.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description"
        content="Themesflat Ochaka - A modern and elegant Multipurpose eCommerce HTML Template, perfect for online stores selling rings, necklaces, watches, and other accessories. SEO-optimized, fast-loading, and fully customizable.">


    <title>{{ $title ?? config('app.name') }}</title>

    <!-- font -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/icon/icomoon/style.css') }}">
    <!-- css -->
    <link rel="stylesheet" href="{{ asset('assets/css/sib-styles.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/styles.css') }}">

    <!-- Favicon and Touch Icons  -->
    <link rel="shortcut icon" href="{{ asset('images/logo/favicon.svg') }}">
    <link rel="apple-touch-icon-precomposed" href="{{ asset('images/logo/favicon.svg') }}">



    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

</head>


<body>

    <!-- Scroll Top -->
    <livewire:parts.scroll-to-top />

    <!-- preload -->
    <livewire:parts.preload />
    <!-- preload -->

    <!-- Top Bar-->
    <livewire:partials.top-bar />
    <!-- /Top Bar -->

    <!-- Header -->
    <livewire:partials.header />
    <!-- /Header -->


    <!-- Market Front -->
    {{ $slot }}
    <!-- Market Front -->


    <!-- Footer -->
    <livewire:partials.footer />
    <!-- /Footer -->

    <!-- Mobile Menu -->
    <livewire:parts.mobile-menu />
    <!-- Mobile Menu -->


    <!-- Toolbar -->
    <livewire:parts.toolbar />
    <!-- /Toolbar -->


    <!-- Size Guide -->
    <livewire:parts.size-guide />
    <!-- /Size Guide -->

    <!-- Compare -->
    <livewire:parts.compare />
    <!-- /Compare -->

    <!-- Quick View -->
    <livewire:parts.quick-view />
    <!-- /Quick View -->

    <!-- Search -->
    <livewire:parts.search />
    <!-- /Search -->

    <!-- Shopping Cart -->
    <livewire:shop.shopping-cart />
    <!-- /Shopping Cart -->



    <!-- Demo -->
    <livewire:parts.demo />
    <!-- /Demo -->


    <!-- Javascript -->
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/carousel.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('assets/js/lazysize.min.js') }}"></script>
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/parallaxie.js') }}"></script>
    <script src="{{ asset('assets/js/count-down.js') }}"></script>
    {{-- ********* shop page *********** --}}
    <script src="{{ asset('assets/js/nouislider.min.js') }}"></script>
    <script src="{{ asset('assets/js/shop.js') }}"></script>
    {{-- ********* end shop page *********** --}}
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <script src="{{ asset('assets/js/drift.min.js') }}"></script>


    <script src="{{ asset('assets/js/sibforms.js') }}"></script>

    <script src="{{ asset('assets/js/photoswipe-lightbox.umd.min.js') }}"></script>
    <script src="{{ asset('assets/js/photoswipe.umd.min.js') }}"></script>
    <script src="{{ asset('assets/js/zoom.js') }}"></script>





    <script>
        window.REQUIRED_CODE_ERROR_MESSAGE = 'Please choose a country code';
        window.LOCALE = 'en';
        window.EMAIL_INVALID_MESSAGE = window.SMS_INVALID_MESSAGE = "The information provided is invalid. Please review the field format and try again.";

        window.REQUIRED_ERROR_MESSAGE = "This field cannot be left blank. ";

        window.GENERIC_INVALID_MESSAGE = "The information provided is invalid. Please review the field format and try again.";

        window.translation = {
            common: {
                selectedList: '{quantity} list selected',
                selectedLists: '{quantity} lists selected'
            }
        };

        var AUTOHIDE = Boolean(0);
    </script>

    @livewireScripts
</body>

</html>