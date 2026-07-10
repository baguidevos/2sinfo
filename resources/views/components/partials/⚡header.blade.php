<?php

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Livewire\Component;

new class extends Component {
    public Collection $categories1;
    public Collection $categories2;

    public function mount(): void
    {

        // TODO: Ajouter un filtre au table avec un requête qui récupère les deux résultats et filtrer la collection pour plus de performance

        $this->categories1 = Category::hasChildren()
            ->with('descendants')
            ->where('is_enabled', true)
            ->whereParentId(null)
            ->get();

        $this->categories2 = Category::doesntHaveChildren()
            ->where('is_enabled', true)
            ->with('products')
            ->whereParentId(null)
            ->limit(3)
            ->get(['id', 'name', 'slug', 'description']);

            dump( $this->categories2[0]->getFirstTemporaryUrl(null,config('media.storage.thumbnail_collection')));
    }
};
?>

<div>
    <header class="tf-header style-5">
        <div class="header-top ">
            <div class="container-full-2">
                <div class="row align-items-center">
                    <div class="col-md-4 col-3 d-xl-none">
                        <a href="#mobileMenu" data-bs-toggle="offcanvas" class="btn-mobile-menu style-white">
                            <span></span>
                        </a>
                    </div>
                    <div class="col-xl-2 col-md-4 col-6 text-center text-xl-start">
                        <a href="{{ route('home') }}" class="logo-site justify-content-center justify-content-xl-start">
                            <img src="images/logo/logo-white-2.svg" alt="">
                        </a>
                    </div>
                    <div class="col-xl-10 col-md-4 col-3">
                        <div class="header-right">
                            <form class="form_search-product style-search-2 d-none d-xl-flex">
                                <div class="select-category">
                                    <select name="product_cat" id="product_cat" class="dropdown_product_cat">
                                        <option value="" selected="selected">Toutes les categories</option>
                                        @foreach ($categories1->take(10) as $category)
                                            <option value="{{ $category->id }}" selected="selected">
                                                {{ $category->getLabelOptionName() }}
                                            </option>
                                        @endforeach
                                    </select>
                                    {{-- <ul class="select-options">
                                        <li class="link" rel=""><span>All categories</span></li>
                                        <li class="link" rel="apple-products"><span>Apple products</span> </li>
                                        <li class="link" rel="audio-equipments"><span>Audio Equipments</span></li>
                                        <li class="link" rel="camera-video"><span>Camera & Video</span></li>
                                        <li class="link" rel="game-room-furniture"><span>Game & Room
                                                Furniture</span></li>
                                        <li class="link" rel="gaming-accessories"><span>Gaming Accessories</span>
                                        </li>
                                        <li class="link" rel="headphone"><span>Headphone</span></li>
                                        <li class="link" rel="laptop-tablet"><span>Laptop & Tablet</span></li>
                                        <li class="link" rel="server-workstation"><span>Server & Workstation</span>
                                        </li>
                                        <li class="link" rel="smartphone"><span>Smartphone</span></li>
                                        <li class="link" rel="smartwatch"><span>Smartwatch</span></li>
                                        <li class="link" rel="storage-digital-devices"><span>Storage & Digital
                                                Devices</span></li>
                                    </ul> --}}
                                </div>
                                <span class="br-line type-vertical"></span>
                                <input class="style-def" type="text" placeholder="Chercher par catégories..." required>
                                <button type="submit" class="btn-submit">
                                    <i class="icon icon-magnifying-glass"></i>
                                    <span class="h6 fw-bold">Rechercher</span>
                                </button>
                            </form>
                            <ul class="nav-icon-list text-nowrap">
                                <li class="d-none d-lg-flex">
                                    @auth
                                        <a class="nav-icon-item-2 text-white link" href="{{ route('my-account') }}">
                                            <i class="icon icon-user"></i>
                                            <div class="nav-icon-item_sub">
                                                <span class="text-sub text-small-2">Hello, Nom</span>
                                                <span class="h6">Mon Compte</span>
                                            </div>
                                        </a>
                                    @endauth

                                    @guest
                                        <a class="nav-icon-item-2 text-white link" href="{{ route('customer.login') }}">
                                            <i class="icon icon-user"></i>
                                            <div class="nav-icon-item_sub">
                                                <span class="text-sub text-small-2">Hello,</span>
                                                <span class="h6">Se connecter</span>
                                            </div>
                                        </a>
                                    @endguest

                                </li>
                                <li class="d-none d-sm-flex">
                                    <a class="nav-icon-item-2 text-white link" href="wishlist.html">
                                        <i class="icon icon-heart"></i>
                                        <span class="count">24</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="nav-icon-item-2 text-white link" href="#shoppingCart"
                                        data-bs-toggle="offcanvas">
                                        <div class="position-relative d-flex">
                                            <i class="icon icon-shopping-cart-simple"></i>
                                            <span class="count">24</span>
                                        </div>
                                        <div class="nav-icon-item_sub d-none d-sm-grid">
                                            <span class="text-sub text-small-2">Le Panier</span>
                                            <span class="h6">$0.00</span>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-inner d-none d-xl-block bg-white">
            <div class="container-full-2">
                <div class="header-inner_wrap">
                    <div class="col-left">
                        <div class="nav-category-wrap main-action-active">
                            <div class="btn-nav-drop btn-active">
                                <span class="btn-mobile-menu type-small"><span></span></span>
                                <h6 class="name-category fw-semibold">Tous Nos Produits</h6>
                                <i class="icon icon-caret-down"></i>
                            </div>
                            <ul class="box-nav-category active-item">
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-tv"></i>Electronics</a></li>
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-arm-chair"></i>Furniture</a></li>
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-shirt"></i>Fashion & Style</a>
                                </li>
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-book"></i>Book</a></li>
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-headset"></i>Music</a></li>
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-drop"></i>Cosmetic & Beauty</a>
                                </li>
                                <h6 class="name-category fw-semibold">Tous Nos Produits</h6>
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-mobile"></i>Smartphone</a></li>
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-volley-ball"></i>Sports</a></li>
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-sneaker"></i>Shoes</a></li>
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-camera"></i>Camera -
                                        Camcorder</a></li>
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-clock-cd"></i>Clock</a></li>
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-diamond"></i>Jewelry</a></li>
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-barbell"></i>Gym</a></li>
                                <li><a href="{{ route('shop-page') }}" class="nav-category_link h5"><i
                                            class="icon icon-bag"></i>Bag</a></li>
                            </ul>
                        </div>
                        <span class="br-line type-vertical h-24"></span>
                        <nav class="box-navigation">
                            <ul class="box-nav-menu">
                                <li class="menu-item">
                                    <a href="{{ route('home') }}" class="item-link">Accueil<i
                                            class="icon icon-caret-down"></i></a>
                                </li>
                                @foreach ($categories1->take(3) as $category)

                                    <li class="menu-item">
                                        <a href="javascript:void(0)" class="item-link">{{ $category->name }}<i
                                                class="icon icon-caret-down"></i></a>
                                        <div class="sub-menu mega-menu">
                                            <div class="container">
                                                <div class="row">

                                                    <div class="col-2">
                                                        <div class="mega-menu-item">
                                                            <h4 class="menu-heading">Sous Catégories</h4>
                                                            <ul class="sub-menu_list">
                                                                @foreach ($category->descendants as $descendant)
                                                                    <li><a href="shop-hover-01.html" class="sub-menu_link">
                                                                            {{ $descendant->name }}
                                                                        </a></li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="col">
                                                        <ul class="list-hor roz flex-wrap">
                                                            <li class="wg-cls hover-img col-3">
                                                                <a href="{{ route('shop-page') }}" class="image img-style">
                                                                    <img src="images/products/electronic/product-3.jpg"
                                                                        data-src="images/products/electronic/product-3.jpg"
                                                                        alt="Collection" class="lazyload">
                                                                </a>
                                                                <div class="cls-content">
                                                                    <h4 class="tag_cls">Headphone</h4>
                                                                    <span class="br-line type-vertical"></span>
                                                                    <a href="{{ route('shop-page') }}" class="tf-btn-line">
                                                                        Achetez
                                                                    </a>
                                                                </div>
                                                            </li>

                                                        </ul>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </li>
                                @endforeach



                                <li class="menu-item">
                                    <a href="javascript:void(0)" class="item-link">Autres<i
                                            class="icon icon-caret-down"></i></a>
                                    <div class="sub-menu mega-menu">
                                        <div class="container">
                                            <div class="row">

                                            @foreach ($categories2 as $category)
                                            
                                            <div class="col-4">
                                                <div class="mega-menu-item mn-none">
                                                    <h4 class="menu-heading">Produits</h4>
                                                    <ul class="list-ver">
                                                        <li class="prd-recent hover-img">
                                                            <a href="{{ route('product-detail') }}"
                                                                class="image img-style">
                                                                <img src="{{ $category->getFirstTemporaryUrl(null,config('media.storage.thumbnail_collection')) }}"
                                                                    data-src="{{ $category->getFirstTemporaryUrl(null,config('media.storage.thumbnail_collection')) }}"
                                                                    alt="{{ $category->name }}" class="lazyload">
                                                            </a>
                                                            <div class="content">
                                                                <span class="badge-tag">{{ $category->name }}</span>
                                                                <a href="{{ route('product-detail') }}"
                                                                    class="name-prd h6 fw-medium link">
                                                                   {!! $category->description !!}
                                                                </a>
                                                                
                                                            </div>
                                                        </li>
                                                        <li class="br-line"></li>
                                                        <li class="prd-recent hover-img">
                                                            <a href="{{ route('product-detail') }}"
                                                                class="image img-style">
                                                                <img src="images/products/electronic/product-6.jpg"
                                                                    data-src="images/products/electronic/product-6.jpg"
                                                                    alt="" class="lazyload">
                                                            </a>
                                                            <div class="content">
                                                                <span class="badge-tag">Camera</span>
                                                                <a href="{{ route('product-detail') }}"
                                                                    class="name-prd h6 fw-medium link">
                                                                    Convertible 2-in-1 Laptop with Touchscreen and
                                                                    Detachable Keyboard
                                                                </a>
                                                                <span class="price-wrap h6 fw-semibold text-black">
                                                                    $69,99
                                                                </span>
                                                            </div>
                                                        </li>
                                                        <li class="br-line"></li>
                                                        <li class="prd-recent hover-img">
                                                            <a href="{{ route('product-detail') }}"
                                                                class="image img-style">
                                                                <img src="images/products/electronic/product-6.jpg"
                                                                    data-src="images/products/electronic/product-6.jpg"
                                                                    alt="" class="lazyload">
                                                            </a>
                                                            <div class="content">
                                                                <span class="badge-tag">Camera</span>
                                                                <a href="{{ route('product-detail') }}"
                                                                    class="name-prd h6 fw-medium link">
                                                                    Convertible 2-in-1 Laptop with Touchscreen and
                                                                    Detachable Keyboard
                                                                </a>
                                                                <span class="price-wrap h6 fw-semibold text-black">
                                                                    $69,99
                                                                </span>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            @endforeach
                                               
                                            </div>

                                        </div>
                                    </div>
                                </li>

                            </ul>
                        </nav>
                    </div>
                    <div class="col-right">
                        <i class="icon icon-truck"></i>
                        <p class="h6 text-black">
                            Livraison Gratuire à partir de <span class="fw-bold text-primary">250 000 FCFA</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </header>
</div>