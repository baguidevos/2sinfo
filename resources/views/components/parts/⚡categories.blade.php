<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<section class="flat-spacing">
    <div class="container">
        <h1 class="sect-title text-center title wow fadeInUp">Product Category</h1>
        <div dir="ltr" class="swiper tf-swiper wow fadeInUp" data-preview="6" data-tablet="4" data-mobile-sm="3"
            data-mobile="2" data-space-lg="48" data-space-md="32" data-space="12" data-pagination="2"
            data-pagination-sm="3" data-pagination-md="4" data-pagination-lg="6">
            <div class="swiper-wrapper">
                <!-- item 1 -->
                <div class="swiper-slide">
                    <a href="{{ route('shop-page') }}" class="widget-collection style-circle hover-img">
                        <div class="collection_image img-style">
                            <img class="lazyload" src="images/category/cate-29.jpg"
                                data-src="images/category/cate-29.jpg" alt="">
                        </div>
                        <p class="collection_name h4 link">
                            Furniture <span class="count text-main-2">(24)</span>
                        </p>
                    </a>
                </div>
                <!-- item 2 -->
                <div class="swiper-slide">
                    <a href="{{ route('shop-page') }}" class="widget-collection style-circle hover-img">
                        <div class="collection_image img-style">
                            <img class="lazyload" src="images/category/cate-30.jpg"
                                data-src="images/category/cate-30.jpg" alt="">
                        </div>
                        <p class="collection_name h4 link">
                            Accessories <span class="count text-main-2">(30)</span>
                        </p>
                    </a>
                </div>
                <!-- item 3 -->
                <div class="swiper-slide">
                    <a href="{{ route('shop-page') }}" class="widget-collection style-circle hover-img">
                        <div class="collection_image img-style">
                            <img class="lazyload" src="images/category/cate-31.jpg"
                                data-src="images/category/cate-31.jpg" alt="">
                        </div>
                        <p class="collection_name h4 link">
                            Fashion <span class="count text-main-2">(18)</span>
                        </p>
                    </a>
                </div>
                <!-- item 4 -->
                <div class="swiper-slide">
                    <a href="{{ route('shop-page') }}" class="widget-collection style-circle hover-img">
                        <div class="collection_image img-style">
                            <img class="lazyload" src="images/category/cate-32.jpg"
                                data-src="images/category/cate-32.jpg" alt="">
                        </div>
                        <p class="collection_name h4 link">
                            New Home <span class="count text-main-2">(47)</span>
                        </p>
                    </a>
                </div>
                <!-- item 5 -->
                <div class="swiper-slide">
                    <a href="{{ route('shop-page') }}" class="widget-collection style-circle hover-img">
                        <div class="collection_image img-style">
                            <img class="lazyload" src="images/category/cate-33.jpg"
                                data-src="images/category/cate-33.jpg" alt="">
                        </div>
                        <p class="collection_name h4 link">
                            Kitchen <span class="count text-main-2">(90)</span>
                        </p>
                    </a>
                </div>
                <!-- item 6 -->
                <div class="swiper-slide">
                    <a href="{{ route('shop-page') }}" class="widget-collection style-circle hover-img">
                        <div class="collection_image img-style">
                            <img class="lazyload" src="images/category/cate-34.jpg"
                                data-src="images/category/cate-34.jpg" alt="">
                        </div>
                        <p class="collection_name h4 link">
                            Essentials <span class="count text-main-2">(86)</span>
                        </p>
                    </a>
                </div>
            </div>
            <div class="sw-dot-default tf-sw-pagination"></div>
        </div>
    </div>
</section>