<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<section>
    <div class="container">
        <div class="sect-title type-3 type-2 wow fadeInUp">
            <h2 class="s-title type-semibold text-nowrap">Our Blog</h2>
            <a href="blog-grid.html" class="tf-btn-icon h6 fw-medium text-nowrap">
                View All Blog
                <i class="icon icon-caret-circle-right"></i>
            </a>
        </div>
        <div dir="ltr" class="swiper tf-swiper" data-preview="3" data-tablet="3" data-mobile-sm="2" data-mobile="1"
            data-space-lg="48" data-space-md="32" data-space="12" data-pagination="1" data-pagination-sm="2"
            data-pagination-md="3" data-pagination-lg="3">
            <div class="swiper-wrapper">
                <!-- item 1 -->
                <div class="swiper-slide">
                    <div class="article-blog type-space-2 hover-img4 wow fadeInLeft">
                        <a href="blog-detail.html" class="entry_image img-style4">
                            <img src="images/blog/blog-14.jpg" data-src="images/blog/blog-14.jpg" alt="Blog"
                                class="lazyload aspect-ratio-0">
                        </a>
                        <div class="entry_tag">
                            <a href="blog-grid.html" class="name-tag h6 link">March 2, 2025</a>
                        </div>

                        <div class="blog-content">
                            <a href="blog-detail.html" class="entry_name link h4">
                                The Latest Sound Technology Is Applied
                            </a>
                            <p class="text h6">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit in malesuada magna faucibus.
                                Pellentesque eget finibus
                                nunc.
                            </p>
                            <a href="blog-detail.html" class="tf-btn-line">
                                Read more
                            </a>
                        </div>
                    </div>
                </div>
                <!-- item 2 -->
                <div class="swiper-slide">
                    <div class="article-blog type-space-2 hover-img4 wow fadeInLeft" data-wow-delay="0.1s">
                        <a href="blog-detail.html" class="entry_image img-style4">
                            <img src="images/blog/blog-15.jpg" data-src="images/blog/blog-15.jpg" alt="Blog"
                                class="lazyload aspect-ratio-0">
                        </a>
                        <div class="entry_tag">
                            <a href="blog-grid.html" class="name-tag h6 link">March 2, 2025</a>
                        </div>

                        <div class="blog-content">
                            <a href="blog-detail.html" class="entry_name link h4">
                                Motion controlled smart tv device
                            </a>
                            <p class="text h6">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit in malesuada magna faucibus.
                                Pellentesque eget finibus
                                nunc.
                            </p>
                            <a href="blog-detail.html" class="tf-btn-line">
                                Read more
                            </a>
                        </div>
                    </div>
                </div>
                <!-- item 3 -->
                <div class="swiper-slide">
                    <div class="article-blog type-space-2 hover-img4 wow fadeInLeft" data-wow-delay="0.2s">
                        <a href="blog-detail.html" class="entry_image img-style4">
                            <img src="images/blog/blog-16.jpg" data-src="images/blog/blog-16.jpg" alt="Blog"
                                class="lazyload aspect-ratio-0">
                        </a>
                        <div class="entry_tag">
                            <a href="blog-grid.html" class="name-tag h6 link">March 2, 2025</a>
                        </div>

                        <div class="blog-content">
                            <a href="blog-detail.html" class="entry_name link h4">
                                Increase Productivity With Mobile Screens
                            </a>
                            <p class="text h6">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit in malesuada magna faucibus.
                                Pellentesque eget finibus
                                nunc.
                            </p>
                            <a href="blog-detail.html" class="tf-btn-line">
                                Read more
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sw-dot-default tf-sw-pagination"></div>
        </div>
    </div>
</section>