<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<section>
    <div class="container">
        <div class="banner-V02 hover-img wow fadeInUp">
            <div class="banner_img img-style">
                <img src="images/banner/bannerV02.jpg" data-src="images/banner/bannerV02.jpg" alt="Banner"
                    class="lazyload">
            </div>
            <div class="banner_content">
                <div class="box-text">
                    <h2 class="title type-semibold">
                        <a href="{{ route('product-detail') }}" class="text-primary">Voucher Today</a>
                    </h2>
                    <h4 class="sub-title fw-bold">Get a voucher for any order over <span
                            class="text-primary">$150</span></h4>
                </div>
                <div class="group-btn">
                    <a href="{{ route('shop-page') }}" class="tf-btn animate-btn type-small-3">
                        Get a voucher
                        <i class="icon icon-arrow-right"></i>
                    </a>
                    <a href="{{ route('shop-page') }}" class="tf-btn btn-white animate-btn animate-dark type-small-3">
                        Discover more
                        <i class="icon icon-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>