<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div class="flat-spacing pt-0">
    <div class="container">
        <div dir="ltr" class="swiper tf-swiper" data-preview="3" data-tablet="2" data-mobile-sm="1" data-mobile="1"
            data-space-lg="48" data-space-md="32" data-space="12" data-pagination="1" data-pagination-sm="1"
            data-pagination-md="2" data-pagination-lg="3">
            <div class="swiper-wrapper">
                <!-- item 1 -->
                <div class="swiper-slide">
                    <div class="box-image_V05 type-space-2 hover-img wow fadeInLeft">
                        <a href="{{ route('shop-page') }}" class="box-image_image img-style">
                            <img src="images/section/box-image-10.jpg" data-src="images/section/box-image-10.jpg" alt=""
                                class="lazyload">
                        </a>
                        <div class="box-image_content">
                            <p class="sub-title text-primary h6 fw-semibold">SALE upto 50%</p>
                            <h4 class="title">
                                <a href="{{ route('shop-page') }}" class="link">
                                    Apple Watch SE 2022
                                </a>
                            </h4>
                            <a href="{{ route('shop-page') }}" class="tf-btn-line fw-bold letter-space-0">
                                Shop now
                            </a>
                        </div>
                    </div>
                </div>
                <!-- item 2 -->
                <div class="swiper-slide">
                    <div class="box-image_V05 type-space-2 hover-img wow fadeInLeft" data-wow-delay="0.1s">
                        <a href="{{ route('shop-page') }}" class="box-image_image img-style">
                            <img src="images/section/box-image-11.jpg" data-src="images/section/box-image-11.jpg" alt=""
                                class="lazyload">
                        </a>
                        <div class="box-image_content">
                            <p class="sub-title text-primary h6 fw-semibold">SALE upto 50%</p>
                            <h4 class="title">
                                <a href="{{ route('shop-page') }}" class="link">
                                    Retro Speaker Wireless
                                </a>
                            </h4>
                            <a href="{{ route('shop-page') }}" class="tf-btn-line fw-bold letter-space-0">
                                Shop now
                            </a>
                        </div>
                    </div>
                </div>
                <!-- item 3 -->
                <div class="swiper-slide">
                    <div class="box-image_V05 type-space-2 hover-img wow fadeInLeft" data-wow-delay="0.2s">
                        <a href="{{ route('shop-page') }}" class="box-image_image img-style">
                            <img src="images/section/box-image-12.jpg" data-src="images/section/box-image-12.jpg" alt=""
                                class="lazyload">
                        </a>
                        <div class="box-image_content">
                            <p class="sub-title text-primary h6 fw-semibold">SALE upto 50%</p>
                            <h4 class="title">
                                <a href="{{ route('shop-page') }}" class="link">
                                    Apple Watch SE 2022
                                </a>
                            </h4>
                            <a href="{{ route('shop-page') }}" class="tf-btn-line fw-bold letter-space-0">
                                Shop now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sw-dot-default tf-sw-pagination"></div>
        </div>
    </div>
</div>