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
                <h1 class="title-page">Notre Boutique</h1>
                <ul class="breadcrumbs-page">
                    <li><a href="{{ route('home') }}" class="h6 link">Accueil</a></li>
                    <li class="d-flex"><i class="icon icon-caret-right"></i></li>
                    <li>
                        <h6 class="current-page fw-normal">La Boutique</h6>
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <!-- /Page Title -->
    <!-- Section Product -->
    <div class="flat-spacing">
        <div class="container">
            <div class="row">
                <div class="col-xl-3">
                    <div class="canvas-sidebar sidebar-filter canvas-filter left">
                        <div class="canvas-wrapper">
                            <div class="canvas-header d-xl-none">
                                <span class="title h3 fw-medium">Filter</span>
                                <span class="icon-close link icon-close-popup fs-24 close-filter"></span>
                            </div>
                            <div class="canvas-body">
                                <div class="widget-facet">
                                    <div class="facet-title" data-bs-target="#category" role="button"
                                        data-bs-toggle="collapse" aria-expanded="true" aria-controls="category">
                                        <span class="h4 fw-semibold">Category</span>
                                        <span class="icon icon-caret-down fs-20"></span>
                                    </div>
                                    <div id="category" class="collapse show">
                                        <ul class="collapse-body filter-group-check group-category">
                                            <li class="list-item">
                                                <a href="{{ route('shop-page') }}" class="link h6">T-shirts<span
                                                        class="count">23</span></a>
                                            </li>
                                            <li class="list-item">
                                                <a href="{{ route('shop-page') }}" class="link h6">Footwear<span
                                                        class="count">44</span></a>
                                            </li>
                                            <li class="list-item">
                                                <a href="{{ route('shop-page') }}" class="link h6">Shirts<span
                                                        class="count">75</span></a>
                                            </li>
                                            <li class="list-item">
                                                <a href="{{ route('shop-page') }}" class="link h6">Dresses<span
                                                        class="count">33</span></a>
                                            </li>
                                            <li class="list-item">
                                                <a href="{{ route('shop-page') }}" class="link h6">Underwear<span
                                                        class="count">45</span></a>
                                            </li>
                                            <li class="list-item">
                                                <a href="{{ route('shop-page') }}" class="link h6">Accessories<span
                                                        class="count">32</span></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="widget-facet">
                                    <div class="facet-title" data-bs-target="#availability" role="button"
                                        data-bs-toggle="collapse" aria-expanded="true" aria-controls="availability">
                                        <span class="h4 fw-semibold">Availability</span>
                                        <span class="icon icon-caret-down fs-20"></span>
                                    </div>
                                    <div id="availability" class="collapse show">
                                        <ul class="collapse-body filter-group-check current-scrollbar">
                                            <li class="list-item">
                                                <input type="radio" name="availability" class="tf-check" id="inStock">
                                                <label for="inStock" class="label">
                                                    <span>In Stock</span><span class="count">23</span>
                                                </label>
                                            </li>
                                            <li class="list-item disabled">
                                                <input type="radio" name="availability" class="tf-check" id="outStock">
                                                <label for="outStock" class="label">
                                                    <span>Out of Stock</span><span class="count">34</span>
                                                </label>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="widget-facet">
                                    <div class="facet-title" data-bs-target="#price" role="button"
                                        data-bs-toggle="collapse" aria-expanded="true" aria-controls="price">
                                        <span class="h4 fw-semibold">Price</span>
                                        <span class="icon icon-caret-down fs-20"></span>
                                    </div>
                                    <div id="price" class="collapse show">
                                        <div class="collapse-body widget-price filter-price">
                                            <div class="price-val-range" id="price-value-range" data-min="0"
                                                data-max="500"></div>
                                            <div class="box-value-price">
                                                <span class="h6 text-main">Price:</span>
                                                <div class="price-box">
                                                    <div class="price-val" id="price-min-value" data-currency="$"></div>
                                                    <span>-</span>
                                                    <div class="price-val" id="price-max-value" data-currency="$"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="widget-facet">
                                    <div class="facet-title" data-bs-target="#brand" role="button"
                                        data-bs-toggle="collapse" aria-expanded="true" aria-controls="brand">
                                        <span class="h4 fw-semibold">Brand</span>
                                        <span class="icon icon-caret-down fs-20"></span>
                                    </div>
                                    <div id="brand" class="collapse show">
                                        <ul class="collapse-body filter-group-check current-scrollbar">
                                            <li class="list-item">
                                                <input type="checkbox" name="brand" class="tf-check" id="automet">
                                                <label for="automet" class="label">AUTOMET</label>
                                            </li>
                                            <li class="list-item">
                                                <input type="checkbox" name="brand" class="tf-check" id="trendy-queen">
                                                <label for="trendy-queen" class="label">Trendy Queen</label>
                                            </li>
                                            <li class="list-item">
                                                <input type="checkbox" name="brand" class="tf-check" id="wiholl">
                                                <label for="wiholl" class="label">WIHOLL</label>
                                            </li>
                                            <li class="list-item">
                                                <input type="checkbox" name="brand" class="tf-check"
                                                    id="real-essentials">
                                                <label for="real-essentials" class="label">Real Essentials</label>
                                            </li>
                                            <li class="list-item">
                                                <input type="checkbox" name="brand" class="tf-check" id="dokotoo">
                                                <label for="dokotoo" class="label">Dokotoo</label>
                                            </li>
                                            <li class="list-item">
                                                <input type="checkbox" name="brand" class="tf-check" id="hanes">
                                                <label for="hanes" class="label">Hanes</label>
                                            </li>
                                            <li class="list-item">
                                                <input type="checkbox" name="brand" class="tf-check" id="zeagoo">
                                                <label for="zeagoo" class="label">Zeagoo</label>
                                            </li>
                                            <li class="list-item">
                                                <input type="checkbox" name="brand" class="tf-check" id="shewin">
                                                <label for="shewin" class="label">SHEWIN</label>
                                            </li>
                                            <li class="list-item">
                                                <input type="checkbox" name="brand" class="tf-check"
                                                    id="blooming-jelly">
                                                <label for="blooming-jelly" class="label">Blooming Jelly</label>
                                            </li>
                                            <li class="list-item">
                                                <input type="checkbox" name="brand" class="tf-check" id="fisoew">
                                                <label for="fisoew" class="label">Fisoew</label>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="widget-facet">
                                    <div class="facet-title" data-bs-target="#size" role="button"
                                        data-bs-toggle="collapse" aria-expanded="true" aria-controls="size">
                                        <span class="h4 fw-semibold">Size</span>
                                        <span class="icon icon-caret-down fs-20"></span>
                                    </div>
                                    <div id="size" class="collapse show">
                                        <div class="collapse-body filter-size-box flat-check-list">
                                            <div class="check-item size-item size-check"><span class="size h6">XS</span>
                                            </div>
                                            <div class="check-item size-item size-check"><span class="size h6">S</span>
                                            </div>
                                            <div class="check-item size-item size-check"><span class="size h6">L</span>
                                            </div>
                                            <div class="check-item size-item size-check"><span class="size h6">M</span>
                                            </div>
                                            <div class="check-item size-item size-check"><span class="size h6">XL</span>
                                            </div>
                                            <div class="check-item size-item size-check"><span
                                                    class="size h6">2XL</span></div>
                                            <div class="check-item size-item size-check over-size"><span
                                                    class="size h6">Over size</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="widget-facet">
                                    <div class="facet-title" data-bs-target="#color" role="button"
                                        data-bs-toggle="collapse" aria-expanded="true" aria-controls="size">
                                        <span class="h4 fw-semibold">Color</span>
                                        <span class="icon icon-caret-down fs-20"></span>
                                    </div>
                                    <div id="color" class="collapse show">
                                        <div class="collapse-body filter-color-box flat-check-list">
                                            <div class="check-item color-item color-check">
                                                <span class="color bg-light-purple"></span>
                                                <span class="color-text">Purple</span>
                                            </div>
                                            <div class="check-item color-item color-check">
                                                <span class="color bg-dark-charcoal"></span>
                                                <span class="color-text">Dark</span>
                                            </div>
                                            <div class="check-item color-item color-check line">
                                                <span class="color bg-dark-jade"></span>
                                                <span class="color-text">Green</span>
                                            </div>
                                            <div class="check-item color-item color-check">
                                                <span class="color bg-light-beige"></span>
                                                <span class="color-text">Beige</span>
                                            </div>
                                            <div class="check-item color-item color-check">
                                                <span class="color bg-sage-green"></span>
                                                <span class="color-text">Sage Green</span>
                                            </div>
                                            <div class="check-item color-item color-check">
                                                <span class="color bg-tomato"></span>
                                                <span class="color-text">Light Orange</span>
                                            </div>
                                            <div class="check-item color-item color-check">
                                                <span class="color bg-honey-orange"></span>
                                                <span class="color-text">Orange</span>
                                            </div>
                                            <div class="check-item color-item color-check">
                                                <span class="color bg-dark-olive"></span>
                                                <span class="color-text">Dark Olive</span>
                                            </div>
                                            <div class="check-item color-item color-check">
                                                <span class="color bg-hot-pink"></span>
                                                <span class="color-text">Pink</span>
                                            </div>
                                            <div class="check-item color-item color-check">
                                                <span class="color bg-muted-violet"></span>
                                                <span class="color-text">Dark Violet</span>
                                            </div>
                                            <div class="check-item color-item color-check">
                                                <span class="color bg-dusty-olive"></span>
                                                <span class="color-text">Dusty Olive</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="sb-banner hover-img">
                                    <a href="blog-detail.html" class="image img-style d-inline-flex">
                                        <img src="images/blog/side-banner.jpg" data-src="images/blog/side-banner.jpg"
                                            alt="" class="lazyload">
                                    </a>
                                    <div class="content">
                                        <h5 class="sub-title text-primary">Sale Upto 45%</h5>
                                        <h2 class="fw-semibold title">
                                            <a href="#" class="text-white link">
                                                Fall winter collection
                                            </a>
                                        </h2>
                                        <a href="{{ route('shop-page') }}" class="tf-btn btn-white animate-btn animate-dark">
                                            Shop now
                                            <i class="icon icon-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="canvas-bottom d-xl-none">
                                <button id="reset-filter" class="tf-btn btn-reset">Reset Filters</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9">
                    <div class="tf-shop-control">
                        <div class="shop-sale-text d-none d-xl-flex">
                            <input type="checkbox" name="sale" class="tf-check" id="sale">
                            <label for="sale" class="label">Show only products on sale</label>
                        </div>
                        <div class="tf-control-filter d-xl-none">
                            <button type="button" id="filterShop" class="tf-btn-filter">
                                <span class="icon icon-filter"></span><span class="text">Filter</span>
                            </button>
                        </div>
                        <ul class="tf-control-layout">
                            <li class="tf-view-layout-switch sw-layout-2" data-value-layout="tf-col-2">
                                <i class="icon-grid-2"></i>
                            </li>
                            <li class="tf-view-layout-switch sw-layout-3 active d-none d-md-flex"
                                data-value-layout="tf-col-3">
                                <i class="icon-grid-3"></i>
                            </li>
                            <li class="br-line type-vertical"></li>
                            <li class="tf-view-layout-switch sw-layout-list list-layout" data-value-layout="list">
                                <i class="icon-list"></i>
                            </li>
                        </ul>
                        <div class="tf-control-sorting">
                            <p class="h6 d-none d-lg-block">Sort by:</p>
                            <div class="tf-dropdown-sort" data-bs-toggle="dropdown">
                                <div class="btn-select">
                                    <span class="text-sort-value">Best Selling</span>
                                    <span class="icon icon-caret-down"></span>
                                </div>
                                <div class="dropdown-menu">
                                    <div class="select-item active remove-all-filters" data-sort-value="best-selling">
                                        <span class="text-value-item">Best Selling</span>
                                    </div>
                                    <div class="select-item" data-sort-value="a-z">
                                        <span class="text-value-item">Alphabetically, A-Z</span>
                                    </div>
                                    <div class="select-item" data-sort-value="z-a">
                                        <span class="text-value-item">Alphabetically, Z-A</span>
                                    </div>
                                    <div class="select-item" data-sort-value="price-low-high">
                                        <span class="text-value-item">Price, low to high</span>
                                    </div>
                                    <div class="select-item" data-sort-value="price-high-low">
                                        <span class="text-value-item">Price, high to low</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="wrapper-control-shop gridLayout-wrapper">
                        <div class="meta-filter-shop">
                            <div id="product-count-grid" class="count-text"></div>
                            <div id="product-count-list" class="count-text"></div>
                            <div id="applied-filters"></div>
                            <button id="remove-all" class="remove-all-filters" style="display: none;">
                                <i class="icon icon-close"></i>
                                Clear all</button>
                        </div>
                        <div class="tf-list-layout wrapper-shop" id="listLayout" style="display: none;">
                            <!-- Product 1 -->
                            <div class="card-product product-style_list" data-availability="In stock"
                                data-brand="automet">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-21.jpg"
                                            data-src="images/products/product-21.jpg" alt="Product">
                                        <img class=" lazyload img-hover" src="images/products/product-22.jpg"
                                            data-src="images/products/product-22.jpg" alt="Product">
                                    </a>
                                    <ul class="product-action_list">
                                        <li class="">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="product-countdown">
                                        <div class="js-countdown cd-has-zero" data-timer="25472"
                                            data-labels="d : ,h : ,m : ,s"></div>
                                    </div>
                                    <ul class="product-badge_list">
                                        <li class="product-badge_item h6 hot">Hot</li>
                                    </ul>
                                </div>
                                <div class="card-product_info">
                                    <div class="product-info_list">
                                        <a href="{{ route('product-detail') }}" class="name-product h3 link">Summer two piece
                                            set</a>
                                        <div class="price-wrap">
                                            <span class="price-old h6 fw-normal">$99,99</span>
                                            <span class="price-new h6">$69,99</span>
                                        </div>
                                        <ul class="product-color_list">
                                            <li
                                                class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                                <span class="tooltip color-filter">Dark</span>
                                                <span class="swatch-value bg-dark-charcoal"></span>
                                                <img src="images/products/product-21.jpg"
                                                    data-src="images/products/product-21.jpg" alt="Product">

                                            </li>
                                        </ul>
                                        <div class="product-desc_list d-none d-sm-grid">
                                            <p class="product-desc">
                                                <span class="headline fw-bold">Contents:</span> Super soft and comfy
                                                fabric, skin-friendly and
                                                breathable.
                                                Womens
                                                tops dressy casual,
                                                round neck
                                                cute lightweight tops，loose fit basic tees
                                            </p>
                                            <p class="product-desc d-none d-md-block">
                                                <span class="headline fw-bold">Details:</span> Warm up or cool down with
                                                this essential 3/4 sleeve
                                                t
                                                shirts,
                                                featured
                                                in an loose fit
                                                and Pleated sleeve design with sew seaming front for a lived-in look.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="product-action_list">
                                        <span class="h6">To buy, select <span
                                                class="fw-bold text-black">size</span></span>
                                        <div class="group-btn">
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="tf-btn animate-btn">
                                                Add to Cart
                                                <i class="icon icon-shopping-cart-simple"></i>
                                            </a>
                                            <a href="#" class="tf-btn style-line btn-add-wishlist2">
                                                <span class="text">Add to List</span>
                                                <i class="icon icon-heart"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Product 2 -->
                            <div class="card-product product-style_list" data-availability="Out of Stock"
                                data-brand="hanes" data-sale="sale">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-33.jpg"
                                            data-src="images/products/product-33.jpg" alt="Product">
                                        <img class=" lazyload img-hover" src="images/products/product-34.jpg"
                                            data-src="images/products/product-34.jpg" alt="Product">
                                    </a>
                                    <ul class="product-action_list">
                                        <li class="">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <ul class="product-badge_list">
                                        <li class="product-badge_item flash-sale"><i class="icon icon-thunder"></i>
                                            Flash sale</li>
                                    </ul>
                                    <div class="product-marquee_sale">
                                        <div class="marquee-wrapper">
                                            <div class="initial-child-container">
                                                <!-- 1 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 2 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 3 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 4 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 5 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-product_info">
                                    <div class="product-info_list">
                                        <a href="{{ route('product-detail') }}" class="name-product h3 link">The North Face Trail
                                            Jacket</a>
                                        <div class="price-wrap">
                                            <span class="price-old h6 fw-normal">$199,99</span>
                                            <span class="price-new h6">$169,99</span>
                                        </div>
                                        <ul class="product-color_list">
                                            <li
                                                class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                                <span class="tooltip color-filter">Dark</span>
                                                <span class="swatch-value bg-dark-charcoal"></span>
                                                <img src="images/products/product-33.jpg"
                                                    data-src="images/products/product-33.jpg" alt="Product">
                                            </li>
                                            <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                                <span class="tooltip color-filter">Beige</span>
                                                <span class="swatch-value bg-light-beige"></span>
                                                <img src="images/products/product-35.jpg"
                                                    data-src="images/products/product-35.jpg" alt="Product">

                                            </li>
                                            <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                                <span class="tooltip color-filter">Jade</span>
                                                <span class="swatch-value bg-dark-jade"></span>
                                                <img src="images/products/product-36.jpg"
                                                    data-src="images/products/product-36.jpg" alt="Product">
                                            </li>
                                        </ul>
                                        <div class="product-desc_list d-none d-sm-grid">
                                            <p class="product-desc">
                                                <span class="headline fw-bold">Contents:</span> Super soft and comfy
                                                fabric, skin-friendly and
                                                breathable.
                                                Womens
                                                tops dressy casual,
                                                round neck
                                                cute lightweight tops，loose fit basic tees
                                            </p>
                                            <p class="product-desc d-none d-md-block">
                                                <span class="headline fw-bold">Details:</span> Warm up or cool down with
                                                this essential 3/4 sleeve
                                                t
                                                shirts,
                                                featured
                                                in an loose fit
                                                and Pleated sleeve design with sew seaming front for a lived-in look.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="product-action_list">
                                        <span class="h6">To buy, select <span
                                                class="fw-bold text-black">size</span></span>
                                        <div class="group-btn">
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="tf-btn animate-btn">
                                                Add to Cart
                                                <i class="icon icon-shopping-cart-simple"></i>
                                            </a>
                                            <a href="#" class="tf-btn style-line btn-add-wishlist2">
                                                <span class="text">Add to List</span>
                                                <i class="icon icon-heart"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Product 3 -->
                            <div class="card-product product-style_list" data-availability="In stock"
                                data-brand="trendy-queen">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-37.jpg"
                                            data-src="images/products/product-37.jpg" alt="Product">
                                        <img class=" lazyload img-hover" src="images/products/product-38.jpg"
                                            data-src="images/products/product-38.jpg" alt="Product">
                                    </a>
                                    <ul class="product-action_list">
                                        <li class="">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="product-marquee_sale">
                                        <div class="marquee-wrapper">
                                            <div class="initial-child-container">
                                                <!-- 1 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 2 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 3 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 4 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 5 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-product_info">
                                    <div class="product-info_list">
                                        <a href="{{ route('product-detail') }}" class="name-product h3 link">Women's straight leg
                                            pants</a>
                                        <div class="price-wrap">
                                            <span class="price-old h6 fw-normal">$29,99</span>
                                            <span class="price-new h6">$14,99</span>
                                        </div>
                                        <ul class="product-color_list">
                                            <li
                                                class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                                <span class="tooltip color-filter">White</span>
                                                <span class="swatch-value bg-white"></span>
                                                <img src="images/products/product-37.jpg"
                                                    data-src="images/products/product-37.jpg" alt="Product">
                                            </li>
                                            <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                                <span class="tooltip color-filter">Pink</span>
                                                <span class="swatch-value bg-hot-pink"></span>
                                                <img src="images/products/product-39.jpg"
                                                    data-src="images/products/product-39.jpg" alt="Product">

                                            </li>
                                            <li class="product-color-item color-swatch hover-tooltip tooltip-bot ">
                                                <span class="tooltip color-filter">Beige</span>
                                                <span class="swatch-value bg-light-beige"></span>
                                                <img src="images/products/product-40.jpg"
                                                    data-src="images/products/product-40.jpg" alt="Product">
                                            </li>
                                        </ul>
                                        <div class="product-desc_list d-none d-sm-grid">
                                            <p class="product-desc">
                                                <span class="headline fw-bold">Contents:</span> Super soft and comfy
                                                fabric, skin-friendly and
                                                breathable.
                                                Womens
                                                tops dressy casual,
                                                round neck
                                                cute lightweight tops，loose fit basic tees
                                            </p>
                                            <p class="product-desc d-none d-md-block">
                                                <span class="headline fw-bold">Details:</span> Warm up or cool down with
                                                this essential 3/4 sleeve
                                                t
                                                shirts,
                                                featured
                                                in an loose fit
                                                and Pleated sleeve design with sew seaming front for a lived-in look.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="product-action_list">
                                        <span class="h6">To buy, select <span
                                                class="fw-bold text-black">size</span></span>
                                        <div class="group-btn">
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="tf-btn animate-btn">
                                                Add to Cart
                                                <i class="icon icon-shopping-cart-simple"></i>
                                            </a>
                                            <a href="#" class="tf-btn style-line btn-add-wishlist2">
                                                <span class="text">Add to List</span>
                                                <i class="icon icon-heart"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Product 4 -->
                            <div class="card-product product-style_list" data-availability="In stock"
                                data-brand="automet">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-41.jpg"
                                            data-src="images/products/product-41.jpg" alt="Product">
                                        <img class=" lazyload img-hover" src="images/products/product-42.jpg"
                                            data-src="images/products/product-42.jpg" alt="Product">
                                    </a>
                                    <ul class="product-action_list">
                                        <li class="">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="product-countdown">
                                        <div class="js-countdown cd-has-zero" data-timer="25472"
                                            data-labels="d : ,h : ,m : ,s"></div>
                                    </div>
                                    <ul class="product-badge_list">
                                        <li class="product-badge_item h6 hot">Hot</li>
                                    </ul>
                                </div>
                                <div class="card-product_info">
                                    <div class="product-info_list">
                                        <a href="{{ route('product-detail') }}" class="name-product h3 link">Short sleeve office
                                            shirt</a>
                                        <div class="price-wrap">
                                            <span class="price-old h6 fw-normal">$99,99</span>
                                            <span class="price-new h6">$69,99</span>
                                        </div>
                                        <ul class="product-color_list">
                                            <li
                                                class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                                <span class="tooltip color-filter">Beige</span>
                                                <span class="swatch-value bg-light-beige"></span>
                                                <img class=" lazyload" src="images/products/product-41.jpg"
                                                    data-src="images/products/product-41.jpg" alt="Product">
                                            </li>
                                            <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                                <span class="tooltip color-filter">Black</span>
                                                <span class="swatch-value bg-black"></span>
                                                <img class=" lazyload" src="images/products/product-43.jpg"
                                                    data-src="images/products/product-43.jpg" alt="Product">

                                            </li>
                                            <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                                <span class="tooltip color-filter">Violet</span>
                                                <span class="swatch-value bg-muted-violet"></span>
                                                <img class=" lazyload" src="images/products/product-44.jpg"
                                                    data-src="images/products/product-44.jpg" alt="Product">
                                            </li>
                                        </ul>
                                        <div class="product-desc_list d-none d-sm-grid">
                                            <p class="product-desc">
                                                <span class="headline fw-bold">Contents:</span> Super soft and comfy
                                                fabric, skin-friendly and
                                                breathable.
                                                Womens
                                                tops dressy casual,
                                                round neck
                                                cute lightweight tops，loose fit basic tees
                                            </p>
                                            <p class="product-desc d-none d-md-block">
                                                <span class="headline fw-bold">Details:</span> Warm up or cool down with
                                                this essential 3/4 sleeve
                                                t
                                                shirts,
                                                featured
                                                in an loose fit
                                                and Pleated sleeve design with sew seaming front for a lived-in look.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="product-action_list">
                                        <span class="h6">To buy, select <span
                                                class="fw-bold text-black">size</span></span>
                                        <div class="group-btn">
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="tf-btn animate-btn">
                                                Add to Cart
                                                <i class="icon icon-shopping-cart-simple"></i>
                                            </a>
                                            <a href="#" class="tf-btn style-line btn-add-wishlist2">
                                                <span class="text">Add to List</span>
                                                <i class="icon icon-heart"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Product 5 -->
                            <div class="card-product product-style_list" data-availability="In stock"
                                data-brand="fisoew">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-45.jpg"
                                            data-src="images/products/product-45.jpg" alt="Product">
                                        <img class=" lazyload img-hover" src="images/products/product-46.jpg"
                                            data-src="images/products/product-46.jpg" alt="Product">
                                    </a>
                                    <ul class="product-action_list">
                                        <li class="">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-product_info">
                                    <div class="product-info_list">
                                        <a href="{{ route('product-detail') }}" class="name-product h3 link">Loose V-neck
                                            T-shirt</a>
                                        <div class="price-wrap">
                                            <span class="price-old h6 fw-normal">$99,99</span>
                                            <span class="price-new h6">$69,99</span>
                                        </div>
                                        <ul class="product-color_list">
                                            <li
                                                class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                                <span class="tooltip color-filter">White</span>
                                                <span class="swatch-value bg-white"></span>
                                                <img class=" lazyload" src="images/products/product-45.jpg"
                                                    data-src="images/products/product-45.jpg" alt="Product">
                                            </li>
                                            <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                                <span class="tooltip color-filter">Black</span>
                                                <span class="swatch-value bg-black"></span>
                                                <img class=" lazyload" src="images/products/product-43.jpg"
                                                    data-src="images/products/product-43.jpg" alt="Product">

                                            </li>
                                            <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                                <span class="tooltip color-filter">Violet</span>
                                                <span class="swatch-value bg-muted-violet"></span>
                                                <img class=" lazyload" src="images/products/product-44.jpg"
                                                    data-src="images/products/product-44.jpg" alt="Product">
                                            </li>
                                        </ul>
                                        <div class="product-desc_list d-none d-sm-grid">
                                            <p class="product-desc">
                                                <span class="headline fw-bold">Contents:</span> Super soft and comfy
                                                fabric, skin-friendly and
                                                breathable.
                                                Womens
                                                tops dressy casual,
                                                round neck
                                                cute lightweight tops，loose fit basic tees
                                            </p>
                                            <p class="product-desc d-none d-md-block">
                                                <span class="headline fw-bold">Details:</span> Warm up or cool down with
                                                this essential 3/4 sleeve
                                                t
                                                shirts,
                                                featured
                                                in an loose fit
                                                and Pleated sleeve design with sew seaming front for a lived-in look.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="product-action_list">
                                        <span class="h6">To buy, select <span
                                                class="fw-bold text-black">size</span></span>
                                        <div class="group-btn">
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="tf-btn animate-btn">
                                                Add to Cart
                                                <i class="icon icon-shopping-cart-simple"></i>
                                            </a>
                                            <a href="#" class="tf-btn style-line btn-add-wishlist2">
                                                <span class="text">Add to List</span>
                                                <i class="icon icon-heart"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Product 6 -->
                            <!-- Pagination -->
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
                        <div class="wrapper-shop tf-grid-layout tf-col-3" id="gridLayout">
                            <!-- Product 1 -->
                            <div class="card-product grid" data-availability="In stock" data-brand="fisoew">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-23.jpg"
                                            data-src="images/products/product-23.jpg" alt="Product">
                                        <img class="lazyload img-hover" src="images/products/product-24.jpg"
                                            data-src="images/products/product-24.jpg" alt="Product">
                                    </a>
                                    <ul class="product-action_list">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-shopping-cart-simple"></span>
                                                <span class="tooltip">Add to cart</span>
                                            </a>
                                        </li>
                                        <li class="wishlist">
                                            <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li class="compare">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <ul class="product-badge_list">
                                        <li class="product-badge_item h6 hot">Hot</li>
                                    </ul>
                                    <div class="product-countdown">
                                        <div class="js-countdown cd-has-zero" data-timer="25472"
                                            data-labels="d : ,h : ,m : ,s"></div>
                                    </div>
                                </div>
                                <div class="card-product_info">
                                    <a href="{{ route('product-detail') }}" class="name-product h4 link">V-neck button down
                                        vest</a>
                                    <div class="price-wrap">
                                        <span class="price-old h6 fw-normal">$99,99</span>
                                        <span class="price-new h6">$69,99</span>
                                    </div>
                                    <ul class="product-color_list">
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                            <span class="tooltip color-filter">Beige</span>
                                            <span class="swatch-value bg-light-beige"></span>
                                            <img class="lazyload" src="images/products/product-23.jpg"
                                                data-src="images/products/product-23.jpg" alt="Product">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Dark</span>
                                            <span class="swatch-value bg-dark-charcoal"></span>
                                            <img class="lazyload" src="images/products/product-25.jpg"
                                                data-src="images/products/product-25.jpg" alt="Product">

                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Sage Green</span>
                                            <span class="swatch-value bg-sage-green"></span>
                                            <img class="lazyload" src="images/products/product-26.jpg"
                                                data-src="images/products/product-26.jpg" alt="Product">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Product 2 -->
                            <div class="card-product grid" data-availability="In stock" data-brand="zeagoo"
                                data-sale="sale">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-27.jpg"
                                            data-src="images/products/product-27.jpg" alt="Product">
                                        <img class="lazyload img-hover" src="images/products/product-28.jpg"
                                            data-src="images/products/product-28.jpg" alt="Product">
                                    </a>
                                    <ul class="product-action_list">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-shopping-cart-simple"></span>
                                                <span class="tooltip">Add to cart</span>
                                            </a>
                                        </li>
                                        <li class="wishlist">
                                            <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li class="compare">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <ul class="product-badge_list">
                                        <li class="product-badge_item flash-sale"><i class="icon icon-thunder"></i>
                                            Flash sale</li>
                                    </ul>
                                    <div class="product-countdown">
                                        <div class="js-countdown cd-has-zero" data-timer="25472"
                                            data-labels="d : ,h : ,m : ,s"></div>
                                    </div>
                                </div>
                                <div class="card-product_info">
                                    <a href="{{ route('product-detail') }}" class="name-product h4 link">Nike Sportswear Tee
                                        Shirts</a>
                                    <div class="price-wrap">
                                        <span class="price-old h6 fw-normal"> $89,99</span>
                                        <span class="price-new h6">$59,99</span>
                                    </div>
                                    <ul class="product-color_list">
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                            <span class="tooltip color-filter">Beige</span>
                                            <span class="swatch-value bg-light-beige"></span>
                                            <img class="lazyload" src="images/products/product-27.jpg"
                                                data-src="images/products/product-27.jpg" alt="Product">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Violet</span>
                                            <span class="swatch-value bg-muted-violet"></span>
                                            <img class="lazyload" src="images/products/product-29.jpg"
                                                data-src="images/products/product-29.jpg" alt="Product">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Product 3 -->
                            <div class="card-product grid" data-availability="Out of stock" data-brand="shewin">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-30.jpg"
                                            data-src="images/products/product-30.jpg" alt="Product">
                                        <img class="lazyload img-hover" src="images/products/product-31.jpg"
                                            data-src="images/products/product-31.jpg" alt="Product">
                                    </a>
                                    <div class="variant-box">
                                        <ul class="product-size_list">
                                            <li class="size-item h6">XS</li>
                                            <li class="size-item h6">S</li>
                                            <li class="size-item h6">M</li>
                                        </ul>
                                    </div>
                                    <ul class="product-action_list">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-shopping-cart-simple"></span>
                                                <span class="tooltip">Add to cart</span>
                                            </a>
                                        </li>
                                        <li class="wishlist">
                                            <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li class="compare">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <ul class="product-badge_list">
                                        <li class="product-badge_item h6 trend">Trending</li>
                                    </ul>
                                    <div class="product-marquee_sale">
                                        <div class="marquee-wrapper">
                                            <div class="initial-child-container">
                                                <!-- 1 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 2 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 3 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 4 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 5 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-product_info">
                                    <a href="{{ route('product-detail') }}" class="name-product h4 link">Women's T-shirts Plus
                                        Size</a>
                                    <div class="price-wrap">
                                        <span class="price-old h6 fw-normal">$79,99</span>
                                        <span class="price-new h6">$49,99</span>
                                    </div>
                                    <ul class="product-color_list">
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Beige</span>
                                            <span class="swatch-value bg-light-beige"></span>
                                            <img class="lazyload" src="images/products/product-30.jpg"
                                                data-src="images/products/product-30.jpg" alt="Product">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Dark</span>
                                            <span class="swatch-value bg-dark-charcoal"></span>
                                            <img class="lazyload" src="images/products/product-32.jpg"
                                                data-src="images/products/product-32.jpg" alt="Product">

                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Product 4 -->
                            <div class="card-product grid" data-availability="In stock" data-brand="automet">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-7.jpg"
                                            data-src="images/products/product-7.jpg" alt="Product">
                                        <img class="lazyload img-hover" src="images/products/product-8.jpg"
                                            data-src="images/products/product-8.jpg" alt="Product">
                                    </a>
                                    <ul class="product-action_list">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-shopping-cart-simple"></span>
                                                <span class="tooltip">Add to cart</span>
                                            </a>
                                        </li>
                                        <li class="wishlist">
                                            <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li class="compare">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-product_info">
                                    <a href="{{ route('product-detail') }}" class="name-product h4 link">Summer Linen Pants</a>
                                    <div class="price-wrap">
                                        <span class="price-old h6 fw-normal">$109,99</span>
                                        <span class="price-new h6">$74,99</span>
                                    </div>
                                    <ul class="product-color_list">
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                            <span class="tooltip color-filter">Pink</span>
                                            <span class="swatch-value bg-hot-pink"></span>
                                            <img class="lazyload" src="images/products/product-7.jpg"
                                                data-src="images/products/product-7.jpg" alt="Product">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Beige</span>
                                            <span class="swatch-value bg-light-beige"></span>
                                            <img class="lazyload" src="images/products/product-9.jpg"
                                                data-src="images/products/product-9.jpg" alt="Product">

                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Dusty Olive</span>
                                            <span class="swatch-value bg-dusty-olive"></span>
                                            <img class="lazyload" src="images/products/product-11.jpg"
                                                data-src="images/products/product-11.jpg" alt="Product">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Product 5 -->
                            <div class="card-product grid" data-availability="In stock" data-brand="dokotoo"
                                data-sale="sale">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-21.jpg"
                                            data-src="images/products/product-21.jpg" alt="Product">
                                        <img class="lazyload img-hover" src="images/products/product-22.jpg"
                                            data-src="images/products/product-22.jpg" alt="Product">
                                    </a>
                                    <div class="variant-box">
                                        <ul class="product-size_list">
                                            <li class="size-item h6">XS</li>
                                            <li class="size-item h6">M</li>
                                        </ul>
                                    </div>
                                    <ul class="product-action_list">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-shopping-cart-simple"></span>
                                                <span class="tooltip">Add to cart</span>
                                            </a>
                                        </li>
                                        <li class="wishlist">
                                            <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li class="compare">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <ul class="product-badge_list">
                                        <li class="product-badge_item flash-sale"><i class="icon icon-thunder"></i>
                                            Flash sale</li>
                                    </ul>
                                    <div class="product-marquee_sale">
                                        <div class="marquee-wrapper">
                                            <div class="initial-child-container">
                                                <!-- 1 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 2 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 3 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 4 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 5 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-product_info">
                                    <a href="{{ route('product-detail') }}" class="name-product h4 link">Half sleeve crop top</a>
                                    <div class="price-wrap">
                                        <span class="price-old h6 fw-normal">$119,99</span>
                                        <span class="price-new h6">$84,99</span>
                                    </div>
                                    <ul class="product-color_list">
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                            <span class="tooltip color-filter">Dark</span>
                                            <span class="swatch-value bg-dark-charcoal"></span>
                                            <img class="lazyload" src="images/products/product-21.jpg"
                                                data-src="images/products/product-21.jpg" alt="Product">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Product 6 -->
                            <div class="card-product grid" data-availability="In stock" data-brand="blooming-jelly">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-33.jpg"
                                            data-src="images/products/product-33.jpg" alt="Product">
                                        <img class="lazyload img-hover" src="images/products/product-34.jpg"
                                            data-src="images/products/product-34.jpg" alt="Product">
                                    </a>
                                    <ul class="product-action_list">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-shopping-cart-simple"></span>
                                                <span class="tooltip">Add to cart</span>
                                            </a>
                                        </li>
                                        <li class="wishlist">
                                            <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li class="compare">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <ul class="product-badge_list">
                                        <li class="product-badge_item h6 sale">20% OFF</li>
                                    </ul>
                                </div>
                                <div class="card-product_info">
                                    <a href="{{ route('product-detail') }}" class="name-product h4 link">Summer two piece set</a>
                                    <div class="price-wrap">
                                        <span class="price-old h6 fw-normal">$139,99</span>
                                        <span class="price-new h6">$94,99</span>
                                    </div>
                                    <ul class="product-color_list">
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                            <span class="tooltip color-filter">Dark</span>
                                            <span class="swatch-value bg-dark-charcoal"></span>
                                            <img class="lazyload" src="images/products/product-33.jpg"
                                                data-src="images/products/product-33.jpg" alt="Product">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Beige</span>
                                            <span class="swatch-value bg-light-beige"></span>
                                            <img class="lazyload" src="images/products/product-35.jpg"
                                                data-src="images/products/product-35.jpg" alt="Product">

                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Jade</span>
                                            <span class="swatch-value bg-dark-jade"></span>
                                            <img class="lazyload" src="images/products/product-36.jpg"
                                                data-src="images/products/product-36.jpg" alt="Product">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Product 7 -->
                            <div class="card-product grid" data-availability="In stock" data-brand="trendy-queen">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-37.jpg"
                                            data-src="images/products/product-37.jpg" alt="Product">
                                        <img class="lazyload img-hover" src="images/products/product-38.jpg"
                                            data-src="images/products/product-38.jpg" alt="Product">
                                    </a>
                                    <div class="variant-box">
                                        <ul class="product-size_list">
                                            <li class="size-item h6">XS</li>
                                            <li class="size-item h6">S</li>
                                            <li class="size-item h6">M</li>
                                        </ul>
                                    </div>
                                    <ul class="product-action_list">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-shopping-cart-simple"></span>
                                                <span class="tooltip">Add to cart</span>
                                            </a>
                                        </li>
                                        <li class="wishlist">
                                            <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li class="compare">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <ul class="product-badge_list">
                                        <li class="product-badge_item h6 new">New arrival</li>
                                    </ul>
                                    <div class="product-marquee_sale">
                                        <div class="marquee-wrapper">
                                            <div class="initial-child-container">
                                                <!-- 1 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 2 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 3 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 4 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 5 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-product_info">
                                    <a href="{{ route('product-detail') }}" class="name-product h4 link">Women's straight leg
                                        pants</a>
                                    <div class="price-wrap">
                                        <span class="price-old h6 fw-normal">$69,99</span>
                                        <span class="price-new h6">$44,99</span>
                                    </div>
                                    <ul class="product-color_list">
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                            <span class="tooltip color-filter">White</span>
                                            <span class="swatch-value bg-white"></span>
                                            <img class="lazyload" src="images/products/product-37.jpg"
                                                data-src="images/products/product-37.jpg" alt="Product">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Pink</span>
                                            <span class="swatch-value bg-hot-pink"></span>
                                            <img class="lazyload" src="images/products/product-39.jpg"
                                                data-src="images/products/product-39.jpg" alt="Product">

                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Beige</span>
                                            <span class="swatch-value bg-light-beige"></span>
                                            <img class="lazyload" src="images/products/product-40.jpg"
                                                data-src="images/products/product-40.jpg" alt="Product">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Product 8 -->
                            <div class="card-product grid" data-availability="In stock" data-brand="hanes">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-41.jpg"
                                            data-src="images/products/product-41.jpg" alt="Product">
                                        <img class="lazyload img-hover" src="images/products/product-42.jpg"
                                            data-src="images/products/product-42.jpg" alt="Product">
                                    </a>
                                    <ul class="product-action_list">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-shopping-cart-simple"></span>
                                                <span class="tooltip">Add to cart</span>
                                            </a>
                                        </li>
                                        <li class="wishlist">
                                            <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li class="compare">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="variant-box">
                                        <ul class="product-size_list">
                                            <li class="size-item h6">XS</li>
                                            <li class="size-item h6">S</li>
                                            <li class="size-item h6">M</li>
                                            <li class="size-item h6">L</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-product_info">
                                    <a href="{{ route('product-detail') }}" class="name-product h4 link">Short sleeve office
                                        shirt</a>
                                    <div class="price-wrap">
                                        <span class="price-old h6 fw-normal">$129,99</span>
                                        <span class="price-new h6">$89,99</span>
                                    </div>
                                    <ul class="product-color_list">
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                            <span class="tooltip color-filter">Beige</span>
                                            <span class="swatch-value bg-light-beige"></span>
                                            <img class="lazyload" src="images/products/product-41.jpg"
                                                data-src="images/products/product-41.jpg" alt="Product">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Black</span>
                                            <span class="swatch-value bg-black"></span>
                                            <img class="lazyload" src="images/products/product-43.jpg"
                                                data-src="images/products/product-43.jpg" alt="Product">

                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Violet</span>
                                            <span class="swatch-value bg-muted-violet"></span>
                                            <img class="lazyload" src="images/products/product-44.jpg"
                                                data-src="images/products/product-44.jpg" alt="Product">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Product 9 -->
                            <div class="card-product grid" data-availability="Out of stock" data-brand="wiholl">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-45.jpg"
                                            data-src="images/products/product-45.jpg" alt="Product">
                                        <img class="lazyload img-hover" src="images/products/product-46.jpg"
                                            data-src="images/products/product-46.jpg" alt="Product">
                                    </a>
                                    <ul class="product-action_list">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-shopping-cart-simple"></span>
                                                <span class="tooltip">Add to cart</span>
                                            </a>
                                        </li>
                                        <li class="wishlist">
                                            <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li class="compare">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="variant-box">
                                        <ul class="product-size_list">
                                            <li class="size-item h6">XS</li>
                                            <li class="size-item h6">S</li>
                                            <li class="size-item h6">M</li>
                                            <li class="size-item h6">L</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-product_info">
                                    <a href="{{ route('product-detail') }}" class="name-product h4 link">Loose V-neck T-shirt</a>
                                    <div class="price-wrap">
                                        <span class="price-old h6 fw-normal">$59,99</span>
                                        <span class="price-new h6">$39,99</span>
                                    </div>
                                    <ul class="product-color_list">
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                            <span class="tooltip color-filter">White</span>
                                            <span class="swatch-value bg-white"></span>
                                            <img class="lazyload" src="images/products/product-45.jpg"
                                                data-src="images/products/product-45.jpg" alt="Product">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Black</span>
                                            <span class="swatch-value bg-black"></span>
                                            <img class="lazyload" src="images/products/product-43.jpg"
                                                data-src="images/products/product-43.jpg" alt="Product">

                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Violet</span>
                                            <span class="swatch-value bg-muted-violet"></span>
                                            <img class="lazyload" src="images/products/product-44.jpg"
                                                data-src="images/products/product-44.jpg" alt="Product">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Product 10 -->
                            <div class="card-product grid" data-availability="In stock" data-brand="real-essentials">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-49.jpg"
                                            data-src="images/products/product-49.jpg" alt="Product">
                                        <img class="lazyload img-hover" src="images/products/product-50.jpg"
                                            data-src="images/products/product-50.jpg" alt="Product">
                                    </a>
                                    <div class="variant-box">
                                        <ul class="product-size_list">
                                            <li class="size-item h6">XS</li>
                                            <li class="size-item h6">S</li>
                                            <li class="size-item h6">M</li>
                                        </ul>
                                    </div>
                                    <ul class="product-action_list">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-shopping-cart-simple"></span>
                                                <span class="tooltip">Add to cart</span>
                                            </a>
                                        </li>
                                        <li class="wishlist">
                                            <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li class="compare">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <ul class="product-badge_list">
                                        <li class="product-badge_item h6 hot">Hot</li>
                                    </ul>
                                    <div class="product-marquee_sale">
                                        <div class="marquee-wrapper">
                                            <div class="initial-child-container">
                                                <!-- 1 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 2 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 3 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 4 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <!-- 5 -->
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <span class="icon">
                                                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M9.67975 15.75C10.318 15.7593 10.9507 15.6314 11.5352 15.375C12.1992 15.0979 12.765 14.6284 13.1598 14.0269C13.5545 13.4253 13.7601 12.7194 13.75 12C13.75 9.75 13.25 9.25 12.5 7.75C11.75 6.25 12.5 4.75 12.5 4.75C11.9004 4.90199 11.3709 5.25494 11 5.75C11 0.5 7.5 0.25 7.5 0.25C7.70889 0.829856 7.77253 1.45206 7.68537 2.0622C7.5982 2.67233 7.36289 3.25183 7 3.75C5.75 5.5 4.5 6.5 4 8.5C4 8.5 3 8 3.25 7C3.25 7 2.25 8.75 2.25 11.5C2.25 14.5155 4.6655 15.4 5.8545 15.6525C6.17072 15.7184 6.49298 15.7511 6.816 15.75H9.67975Z"
                                                                fill="#FEBD55" />
                                                            <path
                                                                d="M6.21059 15.75C6.21059 15.75 3.63159 14.783 3.63159 11.8815C3.63159 8.658 5.86859 7.5 5.86859 7.5C5.86859 7.5 5.24359 8.658 5.88834 8.98025C5.88834 8.98025 6.96709 5.467 9.86859 4.5C9.86859 4.5 8.85534 5.56575 9.50009 7.5C10.1448 9.43425 12.3291 9.8685 12.3686 12V12.25C12.3939 12.9739 12.2024 13.6889 11.8186 14.3033C11.3216 15.0775 10.7478 15.75 9.43434 15.75H6.21059Z"
                                                                fill="#FC9E20" />
                                                            <path
                                                                d="M6.5 15.75C5.90819 15.5026 5.40266 15.0858 5.04684 14.5521C4.69103 14.0184 4.50079 13.3915 4.5 12.75C4.5 10.25 5.75 9.25 5.75 9.25C5.75 9.25 5.75 10.25 6.25 10.5C6.25 10.5 6.75 7 9 6.25C9 6.25 8.25 6.75 8.75 8.25C9.25 9.75 11.5 10.25 11.5 12.75V12.9677C11.5089 13.5535 11.35 14.1296 11.0422 14.628C10.8312 14.9786 10.531 15.2671 10.1723 15.4642C9.81362 15.6613 9.40915 15.7599 9 15.75H6.5Z"
                                                                fill="#E03E3E" />
                                                            <path
                                                                d="M6.49995 14.5C6.45051 14.5 6.40218 14.4853 6.36108 14.4579C6.31998 14.4304 6.28794 14.3913 6.26903 14.3457C6.25011 14.3 6.24516 14.2497 6.2548 14.2012C6.26444 14.1528 6.28824 14.1082 6.3232 14.0733L9.3232 11.0733C9.37035 11.0277 9.4335 11.0025 9.49905 11.0031C9.5646 11.0037 9.6273 11.0299 9.67365 11.0763C9.72 11.1226 9.7463 11.1854 9.74687 11.2509C9.74743 11.3164 9.72224 11.3796 9.6767 11.4268L6.6767 14.4268C6.62982 14.4736 6.56625 14.5 6.49995 14.5ZM8.74995 14.75C8.60161 14.75 8.45661 14.706 8.33327 14.6236C8.20993 14.5412 8.1138 14.4241 8.05704 14.287C8.00027 14.15 7.98542 13.9992 8.01436 13.8537C8.0433 13.7082 8.11473 13.5746 8.21962 13.4697C8.32451 13.3648 8.45814 13.2934 8.60363 13.2644C8.74911 13.2355 8.89991 13.2503 9.03696 13.3071C9.174 13.3639 9.29114 13.46 9.37355 13.5833C9.45596 13.7067 9.49995 13.8517 9.49995 14C9.49995 14.1989 9.42093 14.3897 9.28028 14.5303C9.13962 14.671 8.94886 14.75 8.74995 14.75ZM8.74995 13.75C8.7005 13.75 8.65217 13.7647 8.61105 13.7921C8.56994 13.8196 8.5379 13.8586 8.51898 13.9043C8.50006 13.95 8.4951 14.0003 8.50475 14.0488C8.5144 14.0973 8.53821 14.1418 8.57317 14.1768C8.60813 14.2117 8.65268 14.2356 8.70117 14.2452C8.74967 14.2548 8.79994 14.2499 8.84562 14.231C8.8913 14.212 8.93034 14.18 8.95781 14.1389C8.98528 14.0978 8.99995 14.0494 8.99995 14C8.99995 13.9337 8.97361 13.8701 8.92672 13.8232C8.87984 13.7763 8.81625 13.75 8.74995 13.75ZM7.24995 12.25C7.10161 12.25 6.95661 12.206 6.83327 12.1236C6.70993 12.0412 6.6138 11.9241 6.55704 11.787C6.50027 11.65 6.48542 11.4992 6.51436 11.3537C6.5433 11.2082 6.61473 11.0746 6.71962 10.9697C6.82451 10.8648 6.95814 10.7934 7.10363 10.7644C7.24911 10.7355 7.39991 10.7503 7.53696 10.8071C7.674 10.8639 7.79114 10.96 7.87355 11.0833C7.95596 11.2067 7.99995 11.3517 7.99995 11.5C7.99995 11.6989 7.92093 11.8897 7.78028 12.0303C7.63962 12.171 7.44886 12.25 7.24995 12.25ZM7.24995 11.25C7.2005 11.25 7.15217 11.2647 7.11105 11.2921C7.06994 11.3196 7.0379 11.3586 7.01898 11.4043C7.00005 11.45 6.9951 11.5003 7.00475 11.5488C7.0144 11.5973 7.03821 11.6418 7.07317 11.6768C7.10813 11.7117 7.15268 11.7356 7.20117 11.7452C7.24967 11.7548 7.29994 11.7499 7.34562 11.731C7.3913 11.712 7.43034 11.68 7.45781 11.6389C7.48528 11.5978 7.49995 11.5494 7.49995 11.5C7.49995 11.4337 7.47361 11.3701 7.42672 11.3232C7.37984 11.2763 7.31625 11.25 7.24995 11.25Z"
                                                                fill="#FBFBFB" />
                                                        </svg>
                                                    </span>
                                                </div>
                                                <div class="marquee-child-item">
                                                    <p class="text-small">TOP PRODUCT SALE OFF 50%</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-product_info">
                                    <a href="{{ route('product-detail') }}" class="name-product h4 link">Fashionable workout
                                        tops</a>
                                    <div class="price-wrap">
                                        <span class="price-old h6 fw-normal">$119,99</span>
                                        <span class="price-new h6">$84,99</span>
                                    </div>
                                    <ul class="product-color_list">
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                            <span class="tooltip color-filter">Beige</span>
                                            <span class="swatch-value bg-light-beige"></span>
                                            <img class="lazyload" src="images/products/product-49.jpg"
                                                data-src="images/products/product-49.jpg" alt="Product">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Dark</span>
                                            <span class="swatch-value bg-dark-charcoal"></span>
                                            <img class="lazyload" src="images/products/product-51.jpg"
                                                data-src="images/products/product-51.jpg" alt="Product">

                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Light Purple</span>
                                            <span class="swatch-value bg-light-purple"></span>
                                            <img class="lazyload" src="images/products/product-52.jpg"
                                                data-src="images/products/product-52.jpg" alt="Product">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Product 11 -->
                            <div class="card-product grid" data-availability="In stock" data-brand="wiholl">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-53.jpg"
                                            data-src="images/products/product-53.jpg" alt="Product">
                                        <img class="lazyload img-hover" src="images/products/product-54.jpg"
                                            data-src="images/products/product-54.jpg" alt="Product">
                                    </a>
                                    <ul class="product-action_list">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-shopping-cart-simple"></span>
                                                <span class="tooltip">Add to cart</span>
                                            </a>
                                        </li>
                                        <li class="wishlist">
                                            <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li class="compare">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="variant-box">
                                        <ul class="product-size_list">
                                            <li class="size-item h6">XS</li>
                                            <li class="size-item h6">S</li>
                                            <li class="size-item h6">M</li>
                                            <li class="size-item h6">L</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-product_info">
                                    <a href="{{ route('product-detail') }}" class="name-product h4 link">Nike Sportswear Tee
                                        Shirts</a>
                                    <div class="price-wrap">
                                        <span class="price-old h6 fw-normal">$49,99</span>
                                        <span class="price-new h6">$34,99</span>
                                    </div>
                                    <ul class="product-color_list">
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                            <span class="tooltip color-filter">Black</span>
                                            <span class="swatch-value bg-black"></span>
                                            <img class="lazyload" src="images/products/product-53.jpg"
                                                data-src="images/products/product-53.jpg" alt="Product">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Beige</span>
                                            <span class="swatch-value bg-light-beige"></span>
                                            <img class="lazyload" src="images/products/product-55.jpg"
                                                data-src="images/products/product-55.jpg" alt="Product">

                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Dusty Olive</span>
                                            <span class="swatch-value bg-dusty-olive"></span>
                                            <img class="lazyload" src="images/products/product-56.jpg"
                                                data-src="images/products/product-56.jpg" alt="Product">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Product 12 -->
                            <div class="card-product grid" data-availability="In stock" data-brand="dokotoo">
                                <div class="card-product_wrapper">
                                    <a href="{{ route('product-detail') }}" class="product-img">
                                        <img class="lazyload img-product" src="images/products/product-57.jpg"
                                            data-src="images/products/product-57.jpg" alt="Product">
                                        <img class="lazyload img-hover" src="images/products/product-58.jpg"
                                            data-src="images/products/product-58.jpg" alt="Product">
                                    </a>
                                    <ul class="product-action_list">
                                        <li>
                                            <a href="#shoppingCart" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-shopping-cart-simple"></span>
                                                <span class="tooltip">Add to cart</span>
                                            </a>
                                        </li>
                                        <li class="wishlist">
                                            <a href="javascript:void(0);" class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-heart"></span>
                                                <span class="tooltip">Add to Wishlist</span>
                                            </a>
                                        </li>
                                        <li class="compare">
                                            <a href="#compare" data-bs-toggle="offcanvas"
                                                class="hover-tooltip tooltip-left box-icon ">
                                                <span class="icon icon-compare"></span>
                                                <span class="tooltip">Compare</span>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#quickView" data-bs-toggle="modal"
                                                class="hover-tooltip tooltip-left box-icon">
                                                <span class="icon icon-view"></span>
                                                <span class="tooltip">Quick view</span>
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="variant-box">
                                        <ul class="product-size_list">
                                            <li class="size-item h6">XS</li>
                                            <li class="size-item h6">S</li>
                                            <li class="size-item h6">M</li>
                                            <li class="size-item h6">L</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-product_info">
                                    <a href="{{ route('product-detail') }}" class="name-product h4 link">Half zip pullover</a>
                                    <div class="price-wrap">
                                        <span class="price-old h6 fw-normal">$109,99</span>
                                        <span class="price-new h6">$74,99</span>
                                    </div>
                                    <ul class="product-color_list">
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot active">
                                            <span class="tooltip color-filter">White</span>
                                            <span class="swatch-value bg-white"></span>
                                            <img class="lazyload" src="images/products/product-57.jpg"
                                                data-src="images/products/product-57.jpg" alt="Product">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Orange</span>
                                            <span class="swatch-value bg-honey-orange"></span>
                                            <img class="lazyload" src="images/products/product-59.jpg"
                                                data-src="images/products/product-59.jpg" alt="Product">

                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Violet</span>
                                            <span class="swatch-value bg-muted-violet"></span>
                                            <img class="lazyload" src="images/products/product-60.jpg"
                                                data-src="images/products/product-60.jpg" alt="Product">
                                        </li>
                                        <li class="product-color-item color-swatch hover-tooltip tooltip-bot">
                                            <span class="tooltip color-filter">Purple</span>
                                            <span class="swatch-value bg-light-purple"></span>
                                            <img class="lazyload" src="images/products/product-61.jpg"
                                                data-src="images/products/product-61.jpg" alt="Product">
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Pagination -->
                            <div class="wd-full wg-pagination m-0 justify-content-center">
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
    </div>
    <!-- /Section Product -->
</div>