<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<section class="flat-spacing flat-animate-tab">
        <div class="container">
            <div class="sect-title type-3 type-2 flex-wrap wow fadeInUp">
                <h2 class="s-title text-nowrap">Deal of the day</h2>
                <ul class="tab-product_list-2" role="tablist">
                    <li class="nav-tab-item" role="presentation">
                        <a href="#all-product" data-bs-toggle="tab" class="tf-btn-tab-2 h6 active">
                            All Product
                        </a>
                    </li>
                    <li class="nav-tab-item" role="presentation">
                        <a href="#headphone" data-bs-toggle="tab" class="tf-btn-tab-2 h6">
                            Headphone
                        </a>
                    </li>
                    <li class="nav-tab-item" role="presentation">
                        <a href="#laptop" data-bs-toggle="tab" class="tf-btn-tab-2 h6">
                            Laptop
                        </a>
                    </li>
                    <li class="nav-tab-item" role="presentation">
                        <a href="#speaker" data-bs-toggle="tab" class="tf-btn-tab-2 h6">
                            Loudspeaker
                        </a>
                    </li>
                </ul>
                <a href="{{ route('shop-page') }}" class="tf-btn-icon h6 fw-medium text-nowrap">
                    View All Product
                    <i class="icon icon-caret-circle-right"></i>
                </a>
            </div>
            <div class="tab-content">
                <div class="tab-pane active show" id="all-product" role="tabpanel">
                    <div dir="ltr" class="swiper tf-swiper wow fadeInUp" data-preview="4" data-tablet="3"
                        data-mobile-sm="2" data-mobile="2" data-space-lg="48" data-space-md="24" data-space="12"
                        data-pagination="2" data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                        <div class="swiper-wrapper">
                            <!-- Product 1 -->
                            <div class="swiper-slide">
                                <div class="card-product style-5">
                                    <div class="card-product_wrapper aspect-ratio-0 d-flex">
                                        <a href="{{ route('product-detail') }}" class="product-img">
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-1.jpg"
                                                data-src="images/products/electronic/product-1.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-2.jpg"
                                                data-src="images/products/electronic/product-2.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                        <div class="product-countdown">
                                            <div class="js-countdown cd-has-zero" data-timer="25472"
                                                data-labels="d : ,h : ,m : ,s"></div>
                                        </div>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Smart phone</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">Samsung Galaxy S10+, 128GB,
                                                Ceramic Black - Unlocked</a>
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
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-3.jpg"
                                                data-src="images/products/electronic/product-3.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-4.jpg"
                                                data-src="images/products/electronic/product-4.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                            <li class="product-badge_item h6 sale">-19 %</li>
                                            <li class="product-badge_item h6 hot">Hot</li>
                                        </ul>
                                        <div class="product-countdown">
                                            <div class="js-countdown cd-has-zero" data-timer="25472"
                                                data-labels="d : ,h : ,m : ,s"></div>
                                        </div>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Headphone</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">LC30Pro Hybrid Active Noise
                                                Cancelling Headphones Over
                                                Ear</a>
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
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-5.jpg"
                                                data-src="images/products/electronic/product-5.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-6.jpg"
                                                data-src="images/products/electronic/product-6.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                            <li class="product-badge_item h6 limit">Limited</li>
                                        </ul>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Camera</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">Digital Camera, FHD 1080P Camera,
                                                Compact Small Camera</a>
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
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-7.jpg"
                                                data-src="images/products/electronic/product-7.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-8.jpg"
                                                data-src="images/products/electronic/product-8.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                            <li class="product-badge_item flash-sale d-none d-sm-flex"><i
                                                    class="icon icon-thunder"></i> Flash
                                                sale</li>
                                        </ul>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Game Controller</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">AceGamer Aurora Generation 2.4G
                                                Wireless Bluetooth
                                                Controller</a>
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
                <div class="tab-pane" id="headphone" role="tabpanel">
                    <div dir="ltr" class="swiper tf-swiper" data-preview="4" data-tablet="3" data-mobile-sm="2"
                        data-mobile="2" data-space-lg="48" data-space-md="24" data-space="12" data-pagination="2"
                        data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                        <div class="swiper-wrapper">
                            <!-- Product 1 -->
                            <div class="swiper-slide">
                                <div class="card-product style-5">
                                    <div class="card-product_wrapper aspect-ratio-0 d-flex">
                                        <a href="{{ route('product-detail') }}" class="product-img">
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-15.jpg"
                                                data-src="images/products/electronic/product-15.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-16.jpg"
                                                data-src="images/products/electronic/product-16.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                        <div class="product-countdown">
                                            <div class="js-countdown cd-has-zero" data-timer="25472"
                                                data-labels="d : ,h : ,m : ,s"></div>
                                        </div>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Smart watch</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">Fitbit Versa 4 Fitness Smartwatch
                                                with Daily Readiness,
                                                GPS, 24/7 Heart Rate</a>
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
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-17.jpg"
                                                data-src="images/products/electronic/product-17.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-18.jpg"
                                                data-src="images/products/electronic/product-18.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                            <li class="product-badge_item h6 sale">-19 %</li>
                                            <li class="product-badge_item h6 trend">Trendy</li>
                                        </ul>
                                        <div class="product-countdown">
                                            <div class="js-countdown cd-has-zero" data-timer="25472"
                                                data-labels="d : ,h : ,m : ,s"></div>
                                        </div>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Headphone</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">Apple iPhone 13, 128GB, Green -
                                                Unlocked</a>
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
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-19.jpg"
                                                data-src="images/products/electronic/product-19.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-20.jpg"
                                                data-src="images/products/electronic/product-20.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                            <li class="product-badge_item flash-sale d-none d-sm-flex"><i
                                                    class="icon icon-thunder"></i> Flash
                                                sale</li>
                                        </ul>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Headphone</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">JBL Tune 510BT - Bluetooth
                                                headphones with up to 40 hours
                                                battery</a>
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
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-21.jpg"
                                                data-src="images/products/electronic/product-21.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-22.jpg"
                                                data-src="images/products/electronic/product-22.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                        <p class="tag-product text-small">Ipad</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">New Apple iPad 11-inch: A16 chip,
                                                11-inch Model, Liquid
                                                Retina Display</a>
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
                <div class="tab-pane" id="laptop" role="tabpanel">
                    <div dir="ltr" class="swiper tf-swiper" data-preview="4" data-tablet="3" data-mobile-sm="2"
                        data-mobile="2" data-space-lg="48" data-space-md="24" data-space="12" data-pagination="2"
                        data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                        <div class="swiper-wrapper">
                            <!-- Product 3 -->
                            <div class="swiper-slide">
                                <div class="card-product style-5">
                                    <div class="card-product_wrapper aspect-ratio-0 d-flex">
                                        <a href="{{ route('product-detail') }}" class="product-img">
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-5.jpg"
                                                data-src="images/products/electronic/product-5.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-6.jpg"
                                                data-src="images/products/electronic/product-6.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                            <li class="product-badge_item h6 limit">Limited</li>
                                        </ul>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Camera</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">Digital Camera, FHD 1080P Camera,
                                                Compact Small Camera</a>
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
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-7.jpg"
                                                data-src="images/products/electronic/product-7.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-8.jpg"
                                                data-src="images/products/electronic/product-8.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                            <li class="product-badge_item flash-sale d-none d-sm-flex"><i
                                                    class="icon icon-thunder"></i> Flash
                                                sale</li>
                                        </ul>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Game Controller</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">AceGamer Aurora Generation 2.4G
                                                Wireless Bluetooth
                                                Controller</a>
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
                            <!-- Product 1 -->
                            <div class="swiper-slide">
                                <div class="card-product style-5">
                                    <div class="card-product_wrapper aspect-ratio-0 d-flex">
                                        <a href="{{ route('product-detail') }}" class="product-img">
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-1.jpg"
                                                data-src="images/products/electronic/product-1.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-2.jpg"
                                                data-src="images/products/electronic/product-2.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                        <div class="product-countdown">
                                            <div class="js-countdown cd-has-zero" data-timer="25472"
                                                data-labels="d : ,h : ,m : ,s"></div>
                                        </div>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Smart phone</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">Samsung Galaxy S10+, 128GB,
                                                Ceramic Black - Unlocked</a>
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
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-3.jpg"
                                                data-src="images/products/electronic/product-3.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-4.jpg"
                                                data-src="images/products/electronic/product-4.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                            <li class="product-badge_item h6 sale">-19 %</li>
                                            <li class="product-badge_item h6 hot">Hot</li>
                                        </ul>
                                        <div class="product-countdown">
                                            <div class="js-countdown cd-has-zero" data-timer="25472"
                                                data-labels="d : ,h : ,m : ,s"></div>
                                        </div>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Headphone</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">LC30Pro Hybrid Active Noise
                                                Cancelling Headphones Over
                                                Ear</a>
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
                        </div>
                        <div class="sw-dot-default tf-sw-pagination d-xl-none"></div>
                    </div>
                </div>
                <div class="tab-pane" id="speaker" role="tabpanel">
                    <div dir="ltr" class="swiper tf-swiper" data-preview="4" data-tablet="3" data-mobile-sm="2"
                        data-mobile="2" data-space-lg="48" data-space-md="24" data-space="12" data-pagination="2"
                        data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                        <div class="swiper-wrapper">
                            <!-- Product 3 -->
                            <div class="swiper-slide">
                                <div class="card-product style-5">
                                    <div class="card-product_wrapper aspect-ratio-0 d-flex">
                                        <a href="{{ route('product-detail') }}" class="product-img">
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-19.jpg"
                                                data-src="images/products/electronic/product-19.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-20.jpg"
                                                data-src="images/products/electronic/product-20.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                            <li class="product-badge_item flash-sale d-none d-sm-flex"><i
                                                    class="icon icon-thunder"></i> Flash
                                                sale</li>
                                        </ul>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Headphone</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">JBL Tune 510BT - Bluetooth
                                                headphones with up to 40 hours
                                                battery</a>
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
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-21.jpg"
                                                data-src="images/products/electronic/product-21.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-22.jpg"
                                                data-src="images/products/electronic/product-22.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                        <p class="tag-product text-small">Ipad</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">New Apple iPad 11-inch: A16 chip,
                                                11-inch Model, Liquid
                                                Retina Display</a>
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
                            <!-- Product 1 -->
                            <div class="swiper-slide">
                                <div class="card-product style-5">
                                    <div class="card-product_wrapper aspect-ratio-0 d-flex">
                                        <a href="{{ route('product-detail') }}" class="product-img">
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-15.jpg"
                                                data-src="images/products/electronic/product-15.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-16.jpg"
                                                data-src="images/products/electronic/product-16.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                        <div class="product-countdown">
                                            <div class="js-countdown cd-has-zero" data-timer="25472"
                                                data-labels="d : ,h : ,m : ,s"></div>
                                        </div>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Smart watch</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">Fitbit Versa 4 Fitness Smartwatch
                                                with Daily Readiness,
                                                GPS, 24/7 Heart Rate</a>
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
                                            <img class="lazyload img-product"
                                                src="images/products/electronic/product-17.jpg"
                                                data-src="images/products/electronic/product-17.jpg" alt="Product">
                                            <img class="lazyload img-hover"
                                                src="images/products/electronic/product-18.jpg"
                                                data-src="images/products/electronic/product-18.jpg" alt="Product">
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
                                                <a href="javascript:void(0);"
                                                    class="hover-tooltip tooltip-left box-icon">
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
                                            <li class="product-badge_item h6 sale">-19 %</li>
                                            <li class="product-badge_item h6 trend">Trendy</li>
                                        </ul>
                                        <div class="product-countdown">
                                            <div class="js-countdown cd-has-zero" data-timer="25472"
                                                data-labels="d : ,h : ,m : ,s"></div>
                                        </div>
                                    </div>
                                    <div class="card-product_info d-grid">
                                        <p class="tag-product text-small">Headphone</p>
                                        <h6 class="name-product">
                                            <a href="{{ route('product-detail') }}" class="link">Apple iPhone 13, 128GB, Green -
                                                Unlocked</a>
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
                        </div>
                        <div class="sw-dot-default tf-sw-pagination d-xl-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>