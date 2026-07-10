<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div id="wrapper">

    <!-- Banner Slider -->
    <livewire:parts.banner-slider />
    <!-- /Banner Slider -->

    <!-- Category -->
    <livewire:parts.categories />
    <!-- /Category -->

    <!-- Box Image -->
    <livewire:shop.box-image />
    <!-- /Box Image -->

    <!-- Banner Countdown -->
    <livewire:shop.banner-countdown />
    <!-- /Banner Countdown -->

    <!-- Feature Product -->
    <livewire:shop.feature2 />
    <!-- /Feature Product -->

    <!-- Banner Image -->
    <section class="tf-grid-layout lg-col-2 gap-0">
        <div class="box-image_V01 type-3 hover-img">
            <a href="shop-default.html" class="box-image_image img-style">
                <img src="images/section/box-image-27.jpg" data-src="images/section/box-image-27.jpg" alt="Image"
                    class="lazyload">
            </a>
            <div class="box-image_content">
                <h6 class="sub-title fw-normal text-primary wow fadeInUp">
                    SALE OFF 50%
                </h6>
                <a href="shop-default.html" class="title h2 link wow fadeInUp">
                    Heartfelt dedication in <br class="">
                    every detail
                </a>
                <p class="desc h6 wow fadeInUp">Lorem ipsum dolor sit amet,<br class="d-sm-none"> consectetur adipiscing
                    elit. </p>
                <a href="shop-default.html" class="tf-btn animate-btn wow fadeInUp">
                    Shop now
                    <i class="icon icon-arrow-right"></i>
                </a>
            </div>
        </div>
        <div class="box-image_V01 type-3 hover-img">
            <a href="shop-default.html" class="box-image_image img-style">
                <img src="images/section/box-image-28.jpg" data-src="images/section/box-image-28.jpg" alt="Image"
                    class="lazyload">
            </a>
            <div class="box-image_content">
                <h6 class="sub-title fw-normal text-primary wow fadeInUp">
                    SALE OFF 50%
                </h6>
                <a href="shop-default.html" class="title h2 link wow fadeInUp">
                    Heartfelt dedication in <br class="">
                    every detail
                </a>
                <p class="desc h6 wow fadeInUp">Lorem ipsum dolor sit amet,<br class="d-sm-none"> consectetur adipiscing
                    elit. </p>
                <a href="shop-default.html" class="tf-btn animate-btn wow fadeInUp">
                    Shop now
                    <i class="icon icon-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
    <!-- /Banner Image -->

    <!-- Product On Sale -->
    <livewire:shop.on-sale />
    <!-- /Product On Sale -->

    <!-- Best Seller -->
    <livewire:shop.best-seller2 />
    <!-- /Best Seller -->




    <!-- Voucher -->
    <livewire:shop.voucher />
    <!-- /Voucher -->

    <!-- Feature -->
    <livewire:shop.feature />
    <!-- Feature -->

    <!-- Best Seller -->
    <livewire:shop.best-seller />
    <!-- /Best Seller -->
    <div class="body-lv-2 bg-ghost-white flat-spacing">

        <!-- Best -->
        <section class="bg-cosmic-purple">
            <div class="container">
                <div class="sect-title type-4 wow fadeInUp">
                    <h2 class="s-title fw-normal text-white">Our Best Sellers</h2>
                    <a href="shop-default.html" class="tf-btn-icon style-white h6 fw-medium text-nowrap">
                        View All Product
                        <i class="icon icon-caret-circle-right"></i>
                    </a>
                </div>
                <div class="grid-layout-product">
                    <div class="item-grid-1">
                        <div class="banner-card_product wow fadeInUp">
                            <a href="product-detail.html" class="product-image">
                                <img class="lazyload img-product" src="images/products/accessories/product-25.jpg"
                                    data-src="images/products/accessories/product-25.jpg" alt="">
                            </a>
                            <div class="product-content tf-product-info-list product-detail_info_mini">
                                <div class="product_info">
                                    <span class="info-cate text-small">Smart phone</span>
                                    <h3 class="info-name">
                                        <a href="product-detail.html" class="link">
                                            Magnetic Leather Case for iPhone 16 Pro Max
                                        </a>
                                    </h3>
                                    <div class="infor-rate rate_wrap">
                                        <i class="icon-star text-star"></i>
                                        <i class="icon-star text-star"></i>
                                        <i class="icon-star text-star"></i>
                                        <i class="icon-star text-star"></i>
                                        <i class="icon-star text-star"></i>
                                    </div>
                                </div>
                                <div class="product_count_buy">
                                    <i class="icon icon-shopping-cart-simple"></i>
                                    <p class="h6">
                                        9 people just added this product to their cart
                                    </p>
                                </div>
                                <div class="product_color">
                                    <h6 class="prd-title">Color</h6>
                                    <ul class="product-color_list style-large">
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                            <span class="tooltip color-filter">Brown</span>
                                            <span class="swatch-value bg-light-brown"></span>
                                            <img src="images/products/accessories/product-25.jpg"
                                                data-src="images/products/accessories/product-25.jpg" alt="Image">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Blue</span>
                                            <span class="swatch-value bg-baby-blue"></span>
                                            <img src="images/products/gym/product-31.jpg"
                                                data-src="images/products/gym/product-31.jpg" alt="Image">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Yellow</span>
                                            <span class="swatch-value bg-honey-orange"></span>
                                            <img src="images/products/gym/product-32.jpg"
                                                data-src="images/products/gym/product-32.jpg" alt="Image">
                                        </li>
                                    </ul>
                                </div>
                                <div class="product_price price-wrap style-end">
                                    <span class="price-new h4">$699,00</span>
                                    <span class="price-old h6 fw-normal">$599,00</span>
                                </div>
                                <div class="product-progress_sold">
                                    <div class="progress-sold progress" role="progressbar" aria-valuemin="0"
                                        aria-valuemax="100">
                                        <div class="progress-bar bg-cosmic-purple" style="width: 80%"></div>
                                    </div>
                                    <div class="box-quantity">
                                        <p class="text-avaiable">
                                            Available: <span class="fw-bold text-black">57</span>
                                        </p>
                                        <p class="text-avaiable">
                                            Sold: <span class="fw-bold text-black">72</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="product_action">
                                    <div class="wg-quantity">
                                        <button class="btn-quantity btn-decrease">
                                            <i class="icon icon-minus"></i>
                                        </button>
                                        <input class="quantity-product" type="text" name="number" value="1">
                                        <button class="btn-quantity btn-increase">
                                            <i class="icon icon-plus"></i>
                                        </button>
                                    </div>
                                    <a href="#shoppingCart" data-bs-toggle="offcanvas" class="tf-btn animate-btn w-100">
                                        ADD TO CART
                                        <i class="icon icon-shopping-cart-simple"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item-grid-2">
                        <div dir="ltr" class="swiper tf-swiper wow fadeInUp" data-preview="3" data-tablet="2"
                            data-mobile-sm="1" data-mobile="1" data-space-lg="24" data-space-md="24" data-space="24"
                            data-pagination="1" data-pagination-sm="1" data-pagination-md="2" data-pagination-lg="3">
                            <div class="swiper-wrapper">
                                <!-- item 1 -->
                                <div class="swiper-slide">
                                    <div
                                        class="card-product product-style_list-mini type-2 style-border hover-img bg-white">
                                        <div class="card-product_wrapper aspect-ratio-0 d-flex">
                                            <a href="product-detail.html" class="product-img img-style">
                                                <img class="img-product lazyload"
                                                    src="images/products/accessories/product-26.jpg"
                                                    data-src="images/products/accessories/product-26.jpg" alt="Product">
                                            </a>
                                        </div>
                                        <div class="card-product_info">
                                            <div class="rate_wrap mb-12 fs-12">
                                                <i class="icon-star text-star"></i>
                                                <i class="icon-star text-star"></i>
                                                <i class="icon-star text-star"></i>
                                                <i class="icon-star text-star"></i>
                                                <i class="icon-star text-star"></i>
                                            </div>
                                            <a href="product-detail.html" class="name-product h5 link">
                                                Tangy and Refreshing Fruits, Full of Vitamin C
                                            </a>
                                            <div class="group-action">
                                                <div class="price-wrap mb-0">
                                                    <span class="price-new h6">$78,00</span>
                                                    <span class="price-old h6">$95,00</span>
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
                                                        <a href="#compare" data-bs-toggle="offcanvas"
                                                            class="hover-tooltip box-icon ">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Compare</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip box-icon">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick view</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- item 2 -->
                                <div class="swiper-slide">
                                    <div
                                        class="card-product product-style_list-mini type-2 style-border hover-img bg-white">
                                        <div class="card-product_wrapper aspect-ratio-0 d-flex">
                                            <a href="product-detail.html" class="product-img img-style">
                                                <img class="img-product lazyload"
                                                    src="images/products/accessories/product-27.jpg"
                                                    data-src="images/products/accessories/product-27.jpg" alt="Product">
                                            </a>
                                        </div>
                                        <div class="card-product_info">
                                            <div class="rate_wrap mb-12 fs-12">
                                                <i class="icon-star text-star"></i>
                                                <i class="icon-star text-star"></i>
                                                <i class="icon-star text-star"></i>
                                                <i class="icon-star text-star"></i>
                                                <i class="icon-star text-star"></i>
                                            </div>
                                            <a href="product-detail.html" class="name-product h5 link">
                                                Case for iPad 11 inch (A16) 2025, for iPad 10.9 inch 10th Gen
                                            </a>
                                            <div class="group-action">
                                                <div class="price-wrap mb-0">
                                                    <span class="price-new h6">$75,00</span>
                                                    <span class="price-old h6">$87,00</span>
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
                                                        <a href="#compare" data-bs-toggle="offcanvas"
                                                            class="hover-tooltip box-icon ">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Compare</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip box-icon">
                                                            <span class="icon icon-view"></span>
                                                            <span class="tooltip">Quick view</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- item 3 -->
                                <div class="swiper-slide">
                                    <div
                                        class="card-product product-style_list-mini type-2 style-border hover-img bg-white">
                                        <div class="card-product_wrapper aspect-ratio-0 d-flex">
                                            <a href="product-detail.html" class="product-img img-style">
                                                <img class="img-product lazyload"
                                                    src="images/products/accessories/product-28.jpg"
                                                    data-src="images/products/accessories/product-28.jpg" alt="Product">
                                            </a>
                                        </div>
                                        <div class="card-product_info">
                                            <div class="rate_wrap mb-12 fs-12">
                                                <i class="icon-star text-star"></i>
                                                <i class="icon-star text-star"></i>
                                                <i class="icon-star text-star"></i>
                                                <i class="icon-star text-star"></i>
                                                <i class="icon-star text-star"></i>
                                            </div>
                                            <a href="product-detail.html" class="name-product h5 link">
                                                Compact iPhone 15 Pro Max Wild Squill Flower Case
                                            </a>
                                            <div class="group-action">
                                                <div class="price-wrap mb-0">
                                                    <span class="price-new h6">$48,00</span>
                                                    <span class="price-old h6">$67,00</span>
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
                                                        <a href="#compare" data-bs-toggle="offcanvas"
                                                            class="hover-tooltip box-icon ">
                                                            <span class="icon icon-compare"></span>
                                                            <span class="tooltip">Compare</span>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="#quickView" data-bs-toggle="modal"
                                                            class="hover-tooltip box-icon">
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
                            <div class="sw-dot-default style-white d-xl-none tf-sw-pagination"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Best -->
    </div>
    <!-- Blog -->
    {{--
    <livewire:parts.blog /> --}}
    <!-- /Blog -->

    <!-- Box Icon -->
    <livewire:parts.box-icon />
    <!-- /Box Icon -->
</div>