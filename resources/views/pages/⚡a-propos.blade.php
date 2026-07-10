<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div>
    <!-- Page Title -->
    <section class="page-title-image">
        <div class="page_image overflow-hidden">
            <img class="lazyload ani-zoom" src="images/section/about-us.jpg" data-src="images/section/about-us.jpg"
                alt="Banner">
        </div>
        <div class="page_content">
            <div class="container">
                <div class="content">
                    <h1 class="heading fw-bold">
                        NOTRE OBJECTIFS EST DE VOUS OFFRIR <br class="d-none d-sm-block"> DES PRODUITS DE QUALITES<br class="d-none d-sm-block">
                        TOUT EN GARATISSANT UN MEILLEUR <br class="d-none d-sm-block">
                        SERVICE APRES VENTE
                    </h1>
                    <a href="{{ route('home') }}" class="tf-btn animate-btn">
                        Notre Boutique
                        <i class="icon icon-caret-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- /Page Title -->

    <!-- Hero Section -->
    <section class="s-intro flat-spacing">
        <div class="container">
            <p class="brand-name">2SInfo.</p>
            <div class="box-intro">
                <h4 class="slogan fw-normal">MAISON DES PROFESSIONNELS</h4>
                <p class="intro-text">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Mauris magna augue, interdum et placerat
                    in, pharetra nec massa.
                    Nulla
                    facilisis nisi tellus, ut porttitor lacus rutrum et. Nam fermentum est sit amet nisl ornare
                    pellentesque. Cras cursus aliquet
                    ex
                    iaculis dignissim. Vestibulum suscipit vel lacus in rhoncus.
                </p>
            </div>
        </div>
    </section>
    <!-- /Hero Section -->

    <!-- Our Store -->
    <section class="flat-spacing s-our-store">
        {{-- <div class="container">
            <div class="heading flat-spacing pt-0">
                <div class="wg-curve-text">
                    <span class="icon">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M25.0001 8V21C25.0001 21.2652 24.8947 21.5196 24.7072 21.7071C24.5196 21.8946 24.2653 22 24.0001 22C23.7349 22 23.4805 21.8946 23.293 21.7071C23.1054 21.5196 23.0001 21.2652 23.0001 21V10.4137L8.70757 24.7075C8.51993 24.8951 8.26543 25.0006 8.00007 25.0006C7.7347 25.0006 7.48021 24.8951 7.29257 24.7075C7.10493 24.5199 6.99951 24.2654 6.99951 24C6.99951 23.7346 7.10493 23.4801 7.29257 23.2925L21.5863 9H11.0001C10.7349 9 10.4805 8.89464 10.293 8.70711C10.1054 8.51957 10.0001 8.26522 10.0001 8C10.0001 7.73478 10.1054 7.48043 10.293 7.29289C10.4805 7.10536 10.7349 7 11.0001 7H24.0001C24.2653 7 24.5196 7.10536 24.7072 7.29289C24.8947 7.48043 25.0001 7.73478 25.0001 8Z"
                                fill="black" />
                        </svg>

                    </span>
                    <div class="text-rotate" data-text="2SInfo. Maison des professionnels">
                        <div class="circle">
                            <div class="text" id="circularText"></div>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <h1 class="s-title mb-8">2SInfo. Maison des professionnels</h1>
                    <p class="s-subtitle h6-text">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec porta purus scelerisque felis
                        condimentum, a lobortis
                        mauris viverra. Sed et nisl maximus, gravida purus et, condimentum libero
                    </p>
                </div>
            </div>
        </div> --}}
        <div class="store-list">
            <div class="store-item">
                <div class="image">
                    <img class="lazyload ani-zoom" src="images/section/store-1.jpg"
                        data-src="images/section/store-1.jpg" alt="">
                </div>
                <div class="content type-right">
                    <h2 class="name-store type-semibold">New York</h2>
                    <ul class="infor-store">
                        <li>
                            <h5 class="caption fw-semibold">Address</h5>
                            <p class="h6 mb-12">2972 Westheimer Rd. Santa Ana, Illinois 85486 </p>
                            <a href="https://www.google.com/maps?q=2972+Westheimer+Rd.+Santa+Ana,Illinois+85486"
                                target="_blank" class="tf-btn-line">
                                <span class="h6 text-capitalize fw-semibold">
                                    Get Direction
                                </span>
                                <i class="icon icon-arrow-top-right fs-20"></i>
                            </a>
                        </li>
                        <li>
                            <h5 class="caption fw-semibold">Contact Us</h5>
                            <ul class="store-contact list-ver">
                                <li>
                                    <i class="icon icon-phone"></i>
                                    <span class="br-line type-vertical"></span>
                                    <a href="tel:+88001234567" class="h6 link">+8(800) 123 4567</a>
                                </li>
                                <li>
                                    <i class="icon icon-envelope-simple"></i>
                                    <span class="br-line type-vertical"></span>
                                    <a href="mailto:themesflat@support.com" class="h6 link">themesflat@support.com</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <h5 class="caption fw-semibold">We're Open</h5>
                            <p class="h6">Our store has reopened for shopping, exchanges Every day 8AM to 7PM</p>
                        </li>
                        <li>
                            <h5 class="caption fw-semibold">Social Media</h5>
                            <ul class="tf-social-icon">
                                <li>
                                    <a href="https://www.facebook.com/" target="_blank" class="social-facebook">
                                        <span class="icon"><i class="icon-fb"></i></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.instagram.com/" target="_blank" class="social-instagram">
                                        <span class="icon"><i class="icon-instagram-logo"></i></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://x.com/" target="_blank" class="social-x">
                                        <span class="icon"><i class="icon-x"></i></span>
                                    </a>
                                </li>
                                <li>
                                    <a href="https://www.tiktok.com/" target="_blank" class="social-tiktok">
                                        <span class="icon"><i class="icon-tiktok"></i></span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>