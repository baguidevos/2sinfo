<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div class="offcanvas offcanvas-bottom canvas-compare" id="compare">
    <div class="canvas-wrapper">
        <div class="canvas-body">
            <div class="container">
                <div class="tf-compare-list main-list-clear wrap-empty_text">
                    <div class="tf-compare-head">
                        <h4 class="title">Compare products</h4>
                    </div>
                    <div class="tf-compare-offcanvas list-empty">
                        <p class="box-text_empty h6 text-main">Your Compare is curently empty</p>
                        <div class="tf-compare-item file-delete">
                            <a href="{{ route('product-detail') }}">
                                <div class="icon remove">
                                    <i class="icon-close"></i>
                                </div>
                                <img class="radius-3 lazyload" data-src="images/products/electronic/product-1.jpg"
                                    src="images/products/electronic/product-1.jpg" alt="">
                            </a>
                        </div>
                        <div class="tf-compare-item file-delete">
                            <a href="{{ route('product-detail') }}">
                                <div class="icon remove">
                                    <i class="icon-close"></i>
                                </div>
                                <img class="radius-3 lazyload" data-src="images/products/electronic/product-3.jpg"
                                    src="images/products/electronic/product-3.jpg" alt="">
                            </a>
                        </div>
                        <div class="tf-compare-item file-delete">
                            <a href="{{ route('product-detail') }}">
                                <div class="icon remove">
                                    <i class="icon-close"></i>
                                </div>
                                <img class="radius-3 lazyload" data-src="images/products/electronic/product-5.jpg"
                                    src="images/products/electronic/product-5.jpg" alt="">
                            </a>
                        </div>
                    </div>
                    <div class="tf-compare-buttons">
                        <a href="compare.html"
                            class="tf-btn animate-btn d-inline-flex bg-dark-2 justify-content-center">
                            Compare
                        </a>
                        <div
                            class="tf-btn btn-white animate-btn animate-dark line clear-list-empty tf-compare-button-clear-all">
                            Clear All
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>