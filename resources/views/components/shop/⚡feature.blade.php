<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<section class="flat-spacing">
    <div class="container">
        <div class="sect-title type-3 type-2 wow fadeInUp">
            <h2 class="s-title type-semibold">Featured Products</h2>
            <a href="{{ route('shop-page') }}" class="tf-btn-icon h6 fw-medium">
                View All Product
                <i class="icon icon-caret-circle-right"></i>
            </a>
        </div>
        <div dir="ltr" class="swiper tf-swiper wrap-sw-over wow fadeInUp" data-preview="3" data-tablet="2"
            data-mobile-sm="1" data-mobile="1" data-space-lg="48" data-space-md="24" data-space="12" data-pagination="1"
            data-pagination-sm="1" data-pagination-md="2" data-pagination-lg="3" data-grid="2">
            <div class="swiper-wrapper">
                <!-- Product 1 -->
                <div class="swiper-slide">
                    <div class="card-product product-style_list-mini type-2 hover-img">
                        <div class="card-product_wrapper">
                            <a href="{{ route('product-detail') }}" class="product-img img-style">
                                <img class="img-product lazyload" src="images/products/electronic/product-23.jpg"
                                    data-src="images/products/electronic/product-23.jpg" alt="Product">
                            </a>
                        </div>
                        <div class="card-product_info">
                            <p class="tag-product text-small">Smart watch</p>
                            <h6 class="name-product">
                                <a href="{{ route('product-detail') }}" class="text-line-clamp-2 link">Smartwatch for Men
                                    Women, Alexa Built-in, 1.8"
                                    Fitness
                                    Tracker</a>
                            </h6>
                            <div class="group-action">
                                <div class="price-wrap mb-0">
                                    <h4 class="price-new">$299.00</h4>
                                    <span class="price-old h6">$349.00</span>
                                </div>
                                <ul class="product-action_list style-row">
                                    <li>
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                            class="hover-tooltip box-icon">
                                            <span class="icon icon-shopping-cart-simple"></span>
                                            <span class="tooltip">Add to cart</span>
                                        </a>
                                    </li>
                                    <li class="wishlist">
                                        <a href="javascript:void(0);" class="hover-tooltip box-icon">
                                            <span class="icon icon-heart"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li class="compare">
                                        <a href="#compare" data-bs-toggle="offcanvas" class="hover-tooltip box-icon ">
                                            <span class="icon icon-compare"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="modal" class="hover-tooltip box-icon">
                                            <span class="icon icon-view"></span>
                                            <span class="tooltip">Quick view</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product 2 -->
                <div class="swiper-slide">
                    <div class="card-product product-style_list-mini type-2 hover-img">
                        <div class="card-product_wrapper">
                            <a href="{{ route('product-detail') }}" class="product-img img-style">
                                <img class="img-product lazyload" src="images/products/electronic/product-24.jpg"
                                    data-src="images/products/electronic/product-24.jpg" alt="Product">
                            </a>
                        </div>
                        <div class="card-product_info">
                            <p class="tag-product text-small">Wireless</p>
                            <h6 class="name-product">
                                <a href="{{ route('product-detail') }}" class="text-line-clamp-2 link">Kids Headphones - noot
                                    K11 foldable, anti-tangle
                                    product</a>
                            </h6>
                            <div class="group-action">
                                <div class="price-wrap mb-0">
                                    <h4 class="price-new">$599.00</h4>
                                    <span class="price-old h6">$499.00</span>
                                </div>
                                <ul class="product-action_list style-row">
                                    <li>
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                            class="hover-tooltip box-icon">
                                            <span class="icon icon-shopping-cart-simple"></span>
                                            <span class="tooltip">Add to cart</span>
                                        </a>
                                    </li>
                                    <li class="wishlist">
                                        <a href="javascript:void(0);" class="hover-tooltip box-icon">
                                            <span class="icon icon-heart"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li class="compare">
                                        <a href="#compare" data-bs-toggle="offcanvas" class="hover-tooltip box-icon ">
                                            <span class="icon icon-compare"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="modal" class="hover-tooltip box-icon">
                                            <span class="icon icon-view"></span>
                                            <span class="tooltip">Quick view</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product 3 -->
                <div class="swiper-slide">
                    <div class="card-product product-style_list-mini type-2 hover-img">
                        <div class="card-product_wrapper">
                            <a href="{{ route('product-detail') }}" class="product-img img-style">
                                <img class="img-product lazyload" src="images/products/electronic/product-25.jpg"
                                    data-src="images/products/electronic/product-25.jpg" alt="Product">
                            </a>
                        </div>
                        <div class="card-product_info">
                            <p class="tag-product text-small">Wireless</p>
                            <h6 class="name-product">
                                <a href="{{ route('product-detail') }}" class="text-line-clamp-2 link">JBL Tune 520BT -
                                    Wireless On-Ear Headphones, Up
                                    to 57H Battery</a>
                            </h6>
                            <div class="group-action">
                                <div class="price-wrap mb-0">
                                    <h4 class="price-new">$189.00</h4>
                                    <span class="price-old h6">$249.00</span>
                                </div>
                                <ul class="product-action_list style-row">
                                    <li>
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                            class="hover-tooltip box-icon">
                                            <span class="icon icon-shopping-cart-simple"></span>
                                            <span class="tooltip">Add to cart</span>
                                        </a>
                                    </li>
                                    <li class="wishlist">
                                        <a href="javascript:void(0);" class="hover-tooltip box-icon">
                                            <span class="icon icon-heart"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li class="compare">
                                        <a href="#compare" data-bs-toggle="offcanvas" class="hover-tooltip box-icon ">
                                            <span class="icon icon-compare"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="modal" class="hover-tooltip box-icon">
                                            <span class="icon icon-view"></span>
                                            <span class="tooltip">Quick view</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product 4 -->
                <div class="swiper-slide">
                    <div class="card-product product-style_list-mini type-2 hover-img">
                        <div class="card-product_wrapper">
                            <a href="{{ route('product-detail') }}" class="product-img img-style">
                                <img class="img-product lazyload" src="images/products/electronic/product-26.jpg"
                                    data-src="images/products/electronic/product-26.jpg" alt="Product">
                            </a>
                        </div>
                        <div class="card-product_info">
                            <p class="tag-product text-small">Essential Utensils</p>
                            <h6 class="name-product">
                                <a href="{{ route('product-detail') }}" class="text-line-clamp-2 link">Upgraded 15L large
                                    capacity folding washing
                                    machine</a>
                            </h6>
                            <div class="group-action">
                                <div class="price-wrap mb-0">
                                    <h4 class="price-new">$379.00</h4>
                                    <span class="price-old h6">$429.00</span>
                                </div>
                                <ul class="product-action_list style-row">
                                    <li>
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                            class="hover-tooltip box-icon">
                                            <span class="icon icon-shopping-cart-simple"></span>
                                            <span class="tooltip">Add to cart</span>
                                        </a>
                                    </li>
                                    <li class="wishlist">
                                        <a href="javascript:void(0);" class="hover-tooltip box-icon">
                                            <span class="icon icon-heart"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li class="compare">
                                        <a href="#compare" data-bs-toggle="offcanvas" class="hover-tooltip box-icon ">
                                            <span class="icon icon-compare"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="modal" class="hover-tooltip box-icon">
                                            <span class="icon icon-view"></span>
                                            <span class="tooltip">Quick view</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product 5 -->
                <div class="swiper-slide">
                    <div class="card-product product-style_list-mini type-2 hover-img">
                        <div class="card-product_wrapper">
                            <a href="{{ route('product-detail') }}" class="product-img img-style">
                                <img class="img-product lazyload" src="images/products/electronic/product-27.jpg"
                                    data-src="images/products/electronic/product-27.jpg" alt="Product">
                            </a>
                        </div>
                        <div class="card-product_info">
                            <p class="tag-product text-small">Fan</p>
                            <h6 class="name-product">
                                <a href="{{ route('product-detail') }}" class="text-line-clamp-2 link">Double tub capacity
                                    26lbs wash, 18lbs 8lbs w/
                                    spinner</a>
                            </h6>
                            <div class="group-action">
                                <div class="price-wrap mb-0">
                                    <h4 class="price-new">$539.00</h4>
                                    <span class="price-old h6">$599.00</span>
                                </div>
                                <ul class="product-action_list style-row">
                                    <li>
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                            class="hover-tooltip box-icon">
                                            <span class="icon icon-shopping-cart-simple"></span>
                                            <span class="tooltip">Add to cart</span>
                                        </a>
                                    </li>
                                    <li class="wishlist">
                                        <a href="javascript:void(0);" class="hover-tooltip box-icon">
                                            <span class="icon icon-heart"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li class="compare">
                                        <a href="#compare" data-bs-toggle="offcanvas" class="hover-tooltip box-icon ">
                                            <span class="icon icon-compare"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="modal" class="hover-tooltip box-icon">
                                            <span class="icon icon-view"></span>
                                            <span class="tooltip">Quick view</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product 6 -->
                <div class="swiper-slide">
                    <div class="card-product product-style_list-mini type-2 hover-img">
                        <div class="card-product_wrapper">
                            <a href="{{ route('product-detail') }}" class="product-img img-style">
                                <img class="img-product lazyload" src="images/products/electronic/product-28.jpg"
                                    data-src="images/products/electronic/product-28.jpg" alt="Product">
                            </a>
                        </div>
                        <div class="card-product_info">
                            <p class="tag-product text-small">Smartwatch</p>
                            <h6 class="name-product">
                                <a href="{{ route('product-detail') }}" class="text-line-clamp-2 link">Samsung Galaxy S10+,
                                    128GB, Ceramic Black -
                                    Unlocked</a>
                            </h6>
                            <div class="group-action">
                                <div class="price-wrap mb-0">
                                    <h4 class="price-new">$629.00</h4>
                                    <span class="price-old h6">$699.00</span>
                                </div>
                                <ul class="product-action_list style-row">
                                    <li>
                                        <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                            class="hover-tooltip box-icon">
                                            <span class="icon icon-shopping-cart-simple"></span>
                                            <span class="tooltip">Add to cart</span>
                                        </a>
                                    </li>
                                    <li class="wishlist">
                                        <a href="javascript:void(0);" class="hover-tooltip box-icon">
                                            <span class="icon icon-heart"></span>
                                            <span class="tooltip">Add to Wishlist</span>
                                        </a>
                                    </li>
                                    <li class="compare">
                                        <a href="#compare" data-bs-toggle="offcanvas" class="hover-tooltip box-icon ">
                                            <span class="icon icon-compare"></span>
                                            <span class="tooltip">Compare</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#quickView" data-bs-toggle="modal" class="hover-tooltip box-icon">
                                            <span class="icon icon-view"></span>
                                            <span class="tooltip">Quick view</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sw-dot-default tf-sw-pagination"></div>
        </div>
    </div>
</section>