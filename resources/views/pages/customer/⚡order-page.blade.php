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
                        <div class="my-account-content">
                            <h2 class="account-title type-semibold">My Order</h2>
                            <div class="overflow-auto">
                                <table class="table-my_order">
                                    <thead>
                                        <tr>
                                            <th>Order</th>
                                            <th>Products</th>
                                            <th>Pricing</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="tb-order-item">
                                            <td class="tb-order_code">#12840629</td>
                                            <td>
                                                <div class="tb-order_product">
                                                    <a href="product-detail.html" class="img-prd">
                                                        <img class="lazyload" src="images/products/product-10.jpg"
                                                            data-src="images/products/product-10.jpg" alt="T Shirt">
                                                    </a>
                                                    <div class="infor-prd">
                                                        <h6>
                                                            <a href="product-detail.html" class="prd_name link">
                                                                Short Sleeve Office Shirt
                                                            </a>
                                                        </h6>
                                                        <p class="prd_select text-small">
                                                            Clothing <span>Size: XS</span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="tb-order_price">$22.99</td>
                                            <td>
                                                <div class="tb-order_status stt-complete">
                                                    Completed
                                                </div>
                                            </td>
                                            <td class="tb-order_action">
                                                <a href="account-orders-detail.html" class="link fw-semibold">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                        <tr class="tb-order-item">
                                            <td class="tb-order_code">#12870127</td>
                                            <td>
                                                <div class="tb-order_product">
                                                    <a href="product-detail.html" class="img-prd">
                                                        <img class="lazyload" src="images/products/product-33.jpg"
                                                            data-src="images/products/product-33.jpg" alt="T Shirt">
                                                    </a>
                                                    <div class="infor-prd">
                                                        <h6>
                                                            <a href="product-detail.html" class="prd_name link">
                                                                Nike Sportswear Tee Shirts
                                                            </a>
                                                        </h6>
                                                        <p class="prd_select text-small">
                                                            Clothing <span>Size: L</span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="tb-order_price">$55.89</td>
                                            <td>
                                                <div class="tb-order_status stt-pending">
                                                    Pending
                                                </div>
                                            </td>
                                            <td class="tb-order_action">
                                                <a href="account-orders-detail.html" class="link fw-semibold">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                        <tr class="tb-order-item">
                                            <td class="tb-order_code">#12870345</td>
                                            <td>
                                                <div class="tb-order_product">
                                                    <a href="product-detail.html" class="img-prd">
                                                        <img class="lazyload" src="images/products/product-36.jpg"
                                                            data-src="images/products/product-36.jpg" alt="T Shirt">
                                                    </a>
                                                    <div class="infor-prd">
                                                        <h6>
                                                            <a href="product-detail.html" class="prd_name link">
                                                                Women's straight leg pants
                                                            </a>
                                                        </h6>
                                                        <p class="prd_select text-small">
                                                            Clothing <span>Size: XL</span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="tb-order_price">$25.79</td>
                                            <td>
                                                <div class="tb-order_status stt-delivery">
                                                    Delivery
                                                </div>
                                            </td>
                                            <td class="tb-order_action">
                                                <a href="account-orders-detail.html" class="link fw-semibold">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                        <tr class="tb-order-item">
                                            <td class="tb-order_code">#12870789</td>
                                            <td>
                                                <div class="tb-order_product">
                                                    <a href="product-detail.html" class="img-prd">
                                                        <img class="lazyload" src="images/products/underwear/product-15.jpg"
                                                            data-src="images/products/underwear/product-15.jpg" alt="Bikini">
                                                    </a>
                                                    <div class="infor-prd">
                                                        <h6>
                                                            <a href="product-detail.html" class="prd_name link">
                                                                Short sleeve office shirt
                                                            </a>
                                                        </h6>
                                                        <p class="prd_select text-small">
                                                            Clothing <span>Size: M</span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="tb-order_price">$99.99</td>
                                            <td>
                                                <div class="tb-order_status stt-cancel">
                                                    Canceled
                                                </div>
                                            </td>
                                            <td class="tb-order_action">
                                                <a href="account-orders-detail.html" class="link fw-semibold">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                        <tr class="tb-order-item">
                                            <td class="tb-order_code">#12870808</td>
                                            <td>
                                                <div class="tb-order_product">
                                                    <a href="product-detail.html" class="img-prd">
                                                        <img class="lazyload" src="images/products/product-55.jpg"
                                                            data-src="images/products/product-55.jpg" alt="T Shirt">
                                                    </a>
                                                    <div class="infor-prd">
                                                        <h6>
                                                            <a href="product-detail.html" class="prd_name link">
                                                                Loose V-neck T-shirt
                                                            </a>
                                                        </h6>
                                                        <p class="prd_select text-small">
                                                            Clothing <span>Size: XL</span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="tb-order_price">$52.99</td>
                                            <td>
                                                <div class="tb-order_status stt-complete">
                                                    Completed
                                                </div>
                                            </td>
                                            <td class="tb-order_action">
                                                <a href="account-orders-detail.html" class="link fw-semibold">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                        <tr class="tb-order-item">
                                            <td class="tb-order_code">#12870231</td>
                                            <td>
                                                <div class="tb-order_product">
                                                    <a href="product-detail.html" class="img-prd">
                                                        <img class="lazyload" src="images/products/underwear/product-50.jpg"
                                                            data-src="images/products/underwear/product-50.jpg" alt="Bikini">
                                                    </a>
                                                    <div class="infor-prd">
                                                        <h6>
                                                            <a href="product-detail.html" class="prd_name link">
                                                                Fashionable workout tops
                                                            </a>
                                                        </h6>
                                                        <p class="prd_select text-small">
                                                            Clothing <span>Size: XS</span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="tb-order_price">$89.99</td>
                                            <td>
                                                <div class="tb-order_status stt-cancel">
                                                    Canceled
                                                </div>
                                            </td>
                                            <td class="tb-order_action">
                                                <a href="account-orders-detail.html" class="link fw-semibold">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="wd-full wg-pagination">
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
        </section>
        <!-- /Account -->
</div>