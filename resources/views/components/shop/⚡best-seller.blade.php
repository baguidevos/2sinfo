<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<section class="flat-spacing pt-0">
    <div class="container">
        <div class="sect-title type-3 type-2 wow fadeInUp">
            <h2 class="s-title type-semibold text-nowrap">Voucher & Promotional</h2>
            <a href="{{ route('shop-page') }}" class="tf-btn-icon h6 fw-medium text-nowrap">
                View All Product
                <i class="icon icon-caret-circle-right"></i>
            </a>
        </div>
        <div dir="ltr" class="swiper tf-swiper wow fadeInUp" data-preview="4" data-tablet="3" data-mobile-sm="2"
            data-mobile="2" data-space-lg="48" data-space-md="24" data-space="12" data-pagination="2"
            data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
            <div class="swiper-wrapper">
                <!-- Product 1 -->
                <div class="swiper-slide">
                    <div class="card-product style-5">
                        <div class="card-product_wrapper aspect-ratio-0 d-flex">
                            <a href="{{ route('product-detail') }}" class="product-img">
                                <img class="lazyload img-product" src="images/products/electronic/product-29.jpg"
                                    data-src="images/products/electronic/product-29.jpg" alt="Product">
                                <img class="lazyload img-hover" src="images/products/electronic/product-30.jpg"
                                    data-src="images/products/electronic/product-30.jpg" alt="Product">
                            </a>
                            <ul class="product-action_list">
                                <li>
                                    <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                        class="hover-tooltip tooltip-left box-icon">
                                        <span class="icon icon-shopping-cart-simple"></span>
                                        <span class="tooltip">Add to cart</span>
                                    </a>
                                </li>
                                <li class="wishlist">
                                    <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                        <span class="icon icon-heart"></span>
                                        <span class="tooltip">Add to Wishlist</span>
                                    </a>
                                </li>
                                <li class="compare">
                                    <a href="#compare" data-bs-toggle="offcanvas"
                                        class="hover-tooltip tooltip-left box-icon ">
                                        <span class="icon icon-compare"></span>
                                        <span class="tooltip">Compare</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#quickView" data-bs-toggle="modal"
                                        class="hover-tooltip tooltip-left box-icon">
                                        <span class="icon icon-view"></span>
                                        <span class="tooltip">Quick view</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="product-badge_list">
                                <li class="product-badge_item h6 sale">-29 %</li>
                            </ul>
                        </div>
                        <div class="card-product_info d-grid">
                            <p class="tag-product text-small">Ipad</p>
                            <h6 class="name-product">
                                <a href="{{ route('product-detail') }}" class="link">8BitDo SN30 Pro Bluetooth Controller,
                                    Hall Effect Joystick
                                    Update</a>
                            </h6>
                            <div class="rate_wrap w-100">
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                            </div>
                            <div class="price-wrap mb-0">
                                <h4 class="price-new">$599.00</h4>
                                <span class="price-old h6">$699.00</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product 2 -->
                <div class="swiper-slide">
                    <div class="card-product style-5">
                        <div class="card-product_wrapper aspect-ratio-0 d-flex">
                            <a href="{{ route('product-detail') }}" class="product-img">
                                <img class="lazyload img-product" src="images/products/electronic/product-31.jpg"
                                    data-src="images/products/electronic/product-31.jpg" alt="Product">
                                <img class="lazyload img-hover" src="images/products/electronic/product-32.jpg"
                                    data-src="images/products/electronic/product-32.jpg" alt="Product">
                            </a>
                            <ul class="product-action_list">
                                <li>
                                    <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                        class="hover-tooltip tooltip-left box-icon">
                                        <span class="icon icon-shopping-cart-simple"></span>
                                        <span class="tooltip">Add to cart</span>
                                    </a>
                                </li>
                                <li class="wishlist">
                                    <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                        <span class="icon icon-heart"></span>
                                        <span class="tooltip">Add to Wishlist</span>
                                    </a>
                                </li>
                                <li class="compare">
                                    <a href="#compare" data-bs-toggle="offcanvas"
                                        class="hover-tooltip tooltip-left box-icon ">
                                        <span class="icon icon-compare"></span>
                                        <span class="tooltip">Compare</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#quickView" data-bs-toggle="modal"
                                        class="hover-tooltip tooltip-left box-icon">
                                        <span class="icon icon-view"></span>
                                        <span class="tooltip">Quick view</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-product_info d-grid">
                            <p class="tag-product text-small">Smartwatch</p>
                            <h6 class="name-product">
                                <a href="{{ route('product-detail') }}" class="link">Smart Watch for Men Women, Alexa Built-in
                                    Fitness Tracker</a>
                            </h6>
                            <div class="rate_wrap w-100">
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                            </div>
                            <div class="price-wrap mb-0">
                                <h4 class="price-new">$399.00</h4>
                                <span class="price-old h6">$479.00</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product 3 -->
                <div class="swiper-slide">
                    <div class="card-product style-5">
                        <div class="card-product_wrapper aspect-ratio-0 d-flex">
                            <a href="{{ route('product-detail') }}" class="product-img">
                                <img class="lazyload img-product" src="images/products/electronic/product-33.jpg"
                                    data-src="images/products/electronic/product-33.jpg" alt="Product">
                                <img class="lazyload img-hover" src="images/products/electronic/product-34.jpg"
                                    data-src="images/products/electronic/product-34.jpg" alt="Product">
                            </a>
                            <ul class="product-action_list">
                                <li>
                                    <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                        class="hover-tooltip tooltip-left box-icon">
                                        <span class="icon icon-shopping-cart-simple"></span>
                                        <span class="tooltip">Add to cart</span>
                                    </a>
                                </li>
                                <li class="wishlist">
                                    <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                        <span class="icon icon-heart"></span>
                                        <span class="tooltip">Add to Wishlist</span>
                                    </a>
                                </li>
                                <li class="compare">
                                    <a href="#compare" data-bs-toggle="offcanvas"
                                        class="hover-tooltip tooltip-left box-icon ">
                                        <span class="icon icon-compare"></span>
                                        <span class="tooltip">Compare</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#quickView" data-bs-toggle="modal"
                                        class="hover-tooltip tooltip-left box-icon">
                                        <span class="icon icon-view"></span>
                                        <span class="tooltip">Quick view</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="product-badge_list">
                                <li class="product-badge_item h6 sale">-25 %</li>
                            </ul>
                        </div>
                        <div class="card-product_info d-grid">
                            <p class="tag-product text-small">Game Controller</p>
                            <h6 class="name-product">
                                <a href="{{ route('product-detail') }}" class="link">Wireless Switch Controller for Nintendo
                                    Switch/Lite/OLED</a>
                            </h6>
                            <div class="rate_wrap w-100">
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                            </div>
                            <div class="price-wrap mb-0">
                                <h4 class="price-new">$999.00</h4>
                                <span class="price-old h6">$1,299.00</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product 4 -->
                <div class="swiper-slide">
                    <div class="card-product style-5">
                        <div class="card-product_wrapper aspect-ratio-0 d-flex">
                            <a href="{{ route('product-detail') }}" class="product-img">
                                <img class="lazyload img-product" src="images/products/electronic/product-35.jpg"
                                    data-src="images/products/electronic/product-35.jpg" alt="Product">
                                <img class="lazyload img-hover" src="images/products/electronic/product-36.jpg"
                                    data-src="images/products/electronic/product-36.jpg" alt="Product">
                            </a>
                            <ul class="product-action_list">
                                <li>
                                    <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                        class="hover-tooltip tooltip-left box-icon">
                                        <span class="icon icon-shopping-cart-simple"></span>
                                        <span class="tooltip">Add to cart</span>
                                    </a>
                                </li>
                                <li class="wishlist">
                                    <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                        <span class="icon icon-heart"></span>
                                        <span class="tooltip">Add to Wishlist</span>
                                    </a>
                                </li>
                                <li class="compare">
                                    <a href="#compare" data-bs-toggle="offcanvas"
                                        class="hover-tooltip tooltip-left box-icon ">
                                        <span class="icon icon-compare"></span>
                                        <span class="tooltip">Compare</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#quickView" data-bs-toggle="modal"
                                        class="hover-tooltip tooltip-left box-icon">
                                        <span class="icon icon-view"></span>
                                        <span class="tooltip">Quick view</span>
                                    </a>
                                </li>
                            </ul>
                            <ul class="product-badge_list">
                                <li class="product-badge_item h6 sale">-35 %</li>
                                <li class="product-badge_item h6 new">New arrival</li>
                            </ul>
                        </div>
                        <div class="card-product_info d-grid">
                            <p class="tag-product text-small">Smartphone</p>
                            <h6 class="name-product">
                                <a href="{{ route('product-detail') }}" class="link">Samsung Galaxy S10+, 128GB, Ceramic Black
                                    - Unlocked</a>
                            </h6>
                            <div class="rate_wrap w-100">
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                                <i class="icon-star text-star"></i>
                            </div>
                            <div class="price-wrap mb-0">
                                <h4 class="price-new">$299.00</h4>
                                <span class="price-old h6">$350.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sw-dot-default tf-sw-pagination d-xl-none"></div>
        </div>
    </div>
</section>