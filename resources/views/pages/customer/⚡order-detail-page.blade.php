<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
     <!-- Page Title -->
        <section class="s-page-title">
            <div class="container">
                <div class="content">
                    <h1 class="title-page">My Account</h1>
                    <ul class="breadcrumbs-page">
                        <li><a href="{{ route('home') }}" class="h6 link">Accueil</a></li>
                        <li class="d-flex"><i class="icon icon-caret-right"></i></li>
                        <li>
                            <h6 class="current-page fw-normal">My account</h6>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- /Page Title -->
        <!-- Account -->
        <section class="flat-spacing">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 d-none d-xl-block">
                        <div class="sidebar-account sidebar-content-wrap sticky-top">
                            <div class="account-author">
                                <div class="author_avatar">
                                    <div class="image">
                                        <img id="imgDash" class="lazyload" src="images/avatar/avatar-4.jpg" data-src="images/avatar/avatar-4.jpg"
                                            alt="Avatar">
                                    </div>
                                    <input type="file" id="fileInputDash" accept="image/*" style="display: none;">
                                    <div class="btn-change_img box-icon" id="changeImgDash">
                                        <i class="icon icon-camera"></i>
                                    </div>
                                </div>
                                <h4 class="author_name">Themesflat</h4>
                                <p class="author_email h6">support@ochaka.com</p>
                            </div>
                            <ul class="my-account-nav">
                                <li>
                                    <a href="{{ route('my-account') }}" class="my-account-nav_item h5">
                                        <i class="icon icon-circle-four"></i>
                                        Dashboard
                                    </a>
                                </li>
                                <li>
                                    <p class="my-account-nav_item h5 active">
                                        <i class="icon icon-box-arrow-down"></i>
                                        Oders
                                    </p>
                                </li>
                                <li>
                                    <a href="{{ route('my-address') }}" class="my-account-nav_item h5">
                                        <i class="icon icon-address-book"></i>
                                        My address
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('my-settings') }}" class="my-account-nav_item h5">
                                        <i class="icon icon-setting"></i>
                                        Setting
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('home') }}" class="my-account-nav_item h5">
                                        <i class="icon icon-sign-out"></i>
                                        Log out
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-9">
                        <div class="my-account-content flat-animate-tab">
                            <div class="account-order_detail">
                                <div class="order-detail_image">
                                    <img class="lazyload" src="images/products/product-21.jpg" data-src="images/products/product-21.jpg" alt="">
                                </div>
                                <div class="order-detail_content tf-grid-layout">
                                    <div class="detail-content_info">
                                        <div class="detail-info_status bg-primary h6">
                                            In Progress
                                        </div>
                                        <div class="detail-info_prd">
                                            <p class="prd_name h4 text-black">Fashionable workout tops</p>
                                            <div class="price-wrap">
                                                <span class="price-old h6 fw-normal">$99,99</span>
                                                <span class="price-new h6 text-main fw-semibold">$69,99</span>
                                            </div>
                                        </div>
                                        <div class="detail-info_item">
                                            <p class="info-item_label">Item</p>
                                            <p class="info-item_value">Fashion</p>
                                        </div>
                                        <div class="detail-info_item">
                                            <p class="info-item_label">Order date</p>
                                            <p class="info-item_value">April 1, 2025 - 09:40</p>
                                        </div>
                                        <div class="detail-info_item">
                                            <p class="info-item_label">Shipping carrier</p>
                                            <p class="info-item_value">Themesflat</p>
                                        </div>
                                        <div class="detail-info_item">
                                            <p class="info-item_label">Address</p>
                                            <p class="info-item_value">1901 Thornridge Cir. Shiloh, Hawaii 81063</p>
                                        </div>
                                    </div>
                                    <span class="br-line d-flex"></span>
                                    <div>
                                        <a href="{{ route('shop-page') }}" class="tf-btn style-line">
                                            View Store
                                            <i class="icon icon-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="account-order_tab">
                                <ul class="tab-order_detail" role="tablist">
                                    <li class="nav-tab-item" role="presentation">
                                        <a href="#order-history" data-bs-toggle="tab" class="tf-btn-line tf-btn-tab active">
                                            <span class="h4">
                                                Order history
                                            </span>
                                        </a>
                                    </li>
                                    <li class="nav-tab-item" role="presentation">
                                        <a href="#item-detail" data-bs-toggle="tab" class="tf-btn-line tf-btn-tab">
                                            <span class="h4">
                                                Item details
                                            </span>
                                        </a>
                                    </li>
                                    <li class="nav-tab-item" role="presentation">
                                        <a href="#courier" data-bs-toggle="tab" class="tf-btn-line tf-btn-tab">
                                            <span class="h4">
                                                Courier
                                            </span>
                                        </a>
                                    </li>
                                    <li class="nav-tab-item" role="presentation">
                                        <a href="#receiver" data-bs-toggle="tab" class="tf-btn-line tf-btn-tab">
                                            <span class="h4">
                                                Receiver
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content overflow-hidden">
                                    <div class="tab-pane active show" id="order-history" role="tabpanel">
                                        <div class="order-timeline">
                                            <div class="timeline-step completed">
                                                <div class="timeline_icon">
                                                    <span class="icon">
                                                        <i class="icon-check-1"></i>
                                                    </span>
                                                </div>
                                                <div class="timeline_content">
                                                    <h5 class="step-title fw-semibold">Product shipped</h5>
                                                    <h6 class="step-date fw-normal">April 3, 2025 - 10:52</h6>
                                                    <p class="step-detail h6">
                                                        <span class="fw-semibold text-black">Shipping carrier:</span> DHL Home - Logistics
                                                    </p>
                                                    <p class="step-detail h6">
                                                        <span class="fw-semibold text-black">Estimated delivery date:</span> April 6, 2025 - 06:42
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="timeline-step completed">
                                                <div class="timeline_icon">
                                                    <span class="icon">
                                                        <i class="icon-truck"></i>
                                                    </span>
                                                </div>
                                                <div class="timeline_content">
                                                    <h5 class="step-title fw-semibold">Product returned</h5>
                                                    <h6 class="step-date fw-normal">April 4, 2025 - 14:30</h6>
                                                    <p class="step-detail h6">Return method: UPS Pickup</p>
                                                    <p class="step-detail h6">Return authorization: RA987654</p>
                                                </div>
                                            </div>
                                            <div class="timeline-step">
                                                <div class="timeline_icon">
                                                    <span class="icon">
                                                        <i class="icon-check-1"></i>
                                                    </span>
                                                </div>
                                                <div class="timeline_content">
                                                    <h5 class="step-title fw-semibold">Product delivered</h5>
                                                    <h6 class="step-date fw-normal mb-0">April 6, 2025 - 07:15</h6>
                                                </div>
                                            </div>
                                            <div class="timeline-step">
                                                <div class="timeline_icon">
                                                    <span class="icon">
                                                        <i class="icon-check-1"></i>
                                                    </span>
                                                </div>
                                                <div class="timeline_content">
                                                    <h5 class="step-title fw-semibold">Order placed</h5>
                                                    <h6 class="step-date fw-normal mb-0">April 6, 2025 - 07:15</h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="item-detail" role="tabpanel">
                                        <div class="order-item_detail">
                                            <div class="prd-info">
                                                <div class="info_image">
                                                    <img class="lazyload" src="images/products/product-21.jpg"
                                                        data-src="images/products/product-21.jpg" alt="Product">
                                                </div>
                                                <div class="info_detail">
                                                    <a href="shop-default.html" class="link info-name h4">Summer Linen Pants</a>
                                                    <p class="info-price">Price: <span class="fw-semibold h6 text-black">$32,00</span></p>
                                                    <p class="info-variant">Size: <span class="fw-semibold h6 text-black">XL</span></p>
                                                </div>
                                            </div>
                                            <div class="prd-price">
                                                <div class="price_total">
                                                    <span>Total price:</span>
                                                    <span class="fw-semibold h6 text-black">$32,00</span>
                                                </div>
                                                <p class="price_dis">
                                                    <span>Total discounts:</span>
                                                    <span class="fw-semibold h6 text-black">$32,00</span>
                                                </p>
                                            </div>
                                            <div class="prd-order_total">
                                                <span>Order total</span>
                                                <span class="fw-semibold h6 text-black">$32,00</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="courier" role="tabpanel">
                                        <p class="h6 text-courier h6">
                                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer convallis velit erat, at bibendum leo
                                            lacinia faucibus. Donec quis eleifend enim. Phasellus hendrerit pellentesque augue ac scelerisque. Nunc
                                            tristique maximus dignissim. Sed porta facilisis augue, iaculis ullamcorper magna fringilla nec. In hac
                                            habitasse platea dictumst. Aenean quam lectus, vulputate non ultrices nec, ornare a velit. Vestibulum
                                            lobortis felis non fringilla cursus. Suspendisse odio est, fermentum quis sodales ut, hendrerit ut velit.
                                            Pellentesque pellentesque ligula et elit placerat, quis finibus quam consequat.
                                        </p>
                                    </div>
                                    <div class="tab-pane" id="receiver" role="tabpanel">
                                        <div class="order-receiver">
                                            <div class="recerver_text h6">
                                                <span class="text">Order Number:</span>
                                                <span class="text_info">#19204</span>
                                            </div>
                                            <div class="recerver_text h6">
                                                <span class="text">Date:</span>
                                                <span class="text_info">April 1, 2025 - 09:40</span>
                                            </div>
                                            <div class="recerver_text h6">
                                                <span class="text">Total:</span>
                                                <span class="text_info">$32,00</span>
                                            </div>
                                            <div class="recerver_text h6">
                                                <span class="text">Payment Methods:</span>
                                                <span class="text_info">Cash on Delivery</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Account -->
</div>