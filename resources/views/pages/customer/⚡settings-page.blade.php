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
                                <a href="{{ route('my-address') }}" class="my-account-nav_item h5">
                                    <i class="icon icon-address-book"></i>
                                    My address
                                </a>
                            </li>
                            <li>
                                <p class="my-account-nav_item h5 active">
                                    <i class="icon icon-setting"></i>
                                    Setting
                                </p>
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
                        <form class="form-change_pass">
                            <div class="">
                                <h2 class="account-title type-semibold">Account Setting</h2>
                                <div class="form_content">
                                    <div class="cols tf-grid-layout sm-col-2">
                                        <fieldset>
                                            <input type="text" placeholder="First name *" required>
                                        </fieldset>
                                        <fieldset>
                                            <input type="text" placeholder="Last name *" required>
                                        </fieldset>
                                    </div>
                                    <fieldset>
                                        <input type="email" placeholder="Email *" required>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="">
                                <h2 class="account-title type-semibold">Change Password</h2>
                                <div class="form_content site-change">
                                    <fieldset class="password-wrapper">
                                        <input class="password-field" type="password" placeholder="Current password *"
                                            required>
                                        <span class="toggle-pass icon-show-password"></span>
                                    </fieldset>
                                    <fieldset class="password-wrapper">
                                        <input class="password-field" type="password" placeholder="New password *"
                                            required>
                                        <span class="toggle-pass icon-show-password"></span>
                                    </fieldset>
                                    <fieldset class="password-wrapper">
                                        <input class="password-field" type="password" placeholder="Confirm password *"
                                            required>
                                        <span class="toggle-pass icon-show-password"></span>
                                    </fieldset>
                                </div>
                                <button type="submit" class="btn-submit_form tf-btn animate-btn w-100 fw-bold">
                                    Save change
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Account -->
</div>