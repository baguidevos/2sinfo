<?php

use Livewire\Component;

new class extends Component {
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
                                    <img id="imgDash" class="lazyload" src="images/avatar/avatar-4.jpg"
                                        data-src="images/avatar/avatar-4.jpg" alt="Avatar">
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
                                <a href="{{ route('my-order') }}" class="my-account-nav_item h5">
                                    <i class="icon icon-box-arrow-down"></i>
                                    Oders
                                </a>
                            </li>
                            <li>
                                <p class="my-account-nav_item h5 active">
                                    <i class="icon icon-address-book"></i>
                                    My address
                                </p>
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
                    <div class="my-account-content">
                        <h2 class="account-title type-semibold">My Address</h2>
                        <div class="account-my_address">
                            <div class="account-address-item file-delete">
                                <div class="address-item_content">
                                    <h4 class="address-title">Default</h4>
                                    <div class="address-info">
                                        <h5 class="fw-semibold">My home</h5>
                                        <p class="h6">2972 Westheimer Rd. Santa Ana, Illinois 85486 </p>
                                    </div>
                                    <div class="address-info">
                                        <h5 class="fw-semibold">Phone</h5>
                                        <p class="h6">+8(800) 123 4567 </p>
                                    </div>
                                </div>
                                <div class="address-item_action">
                                    <a href="#editAddress" data-bs-toggle="modal" class="tf-btn animate-btn">
                                        Edit
                                    </a>
                                    <a href="#" class="tf-btn style-line remove">
                                        Delete
                                    </a>
                                </div>
                            </div>
                            <div class="account-address-item file-delete">
                                <div class="address-item_content">
                                    <h4 class="address-title">Default</h4>
                                    <div class="address-info">
                                        <h5 class="fw-semibold">Company</h5>
                                        <p class="h6">8500 Sunset Blvd. Los Angeles, California 90069 </p>
                                    </div>
                                    <div class="address-info">
                                        <h5 class="fw-semibold">Phone</h5>
                                        <p class="h6">+1 (800) 987 6543</p>
                                    </div>
                                </div>
                                <div class="address-item_action">
                                    <a href="#editAddress" data-bs-toggle="modal" class="tf-btn animate-btn">
                                        Edit
                                    </a>
                                    <a href="#" class="tf-btn style-line remove">
                                        Delete
                                    </a>
                                </div>
                            </div>
                            <div class="wd-full wg-pagination orther-del">
                                <a href="#" class="pagination-item h6 direct"><i class="icon icon-caret-left"></i></a>
                                <a href="#" class="pagination-item h6">1</a>
                                <span class="pagination-item h6 active">2</span>
                                <a href="#" class="pagination-item h6">3</a>
                                <a href="#" class="pagination-item h6">4</a>
                                <a href="#" class="pagination-item h6">5</a>
                                <a href="#" class="pagination-item h6 direct"><i class="icon icon-caret-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Account -->
</div>