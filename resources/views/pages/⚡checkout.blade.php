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
                <h1 class="title-page">Checkout</h1>
                <ul class="breadcrumbs-page">
                    <li><a href="{{ route('home') }}" class="h6 link">Accueil</a></li>
                    <li class="d-flex"><i class="icon icon-caret-right"></i></li>
                    <li>
                        <h6 class="current-page fw-normal">Checkout</h6>
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <!-- /Page Title -->
    <!-- Check Out -->
    <section class="flat-spacing">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="tf-page-checkout mb-lg-0">
                        <div class="wrap-coupon">
                            <h5 class="mb-12">Have a coupon? <span class="text-primary">Enter your code</span></h5>
                            <form>
                                <div class="ip-discount-code mb-0">
                                    <input type="text" placeholder="Enter your code" required>
                                    <button class="tf-btn animate-btn" type="submit">
                                        Apply Code
                                    </button>
                                </div>
                            </form>
                        </div>
                        <form class="tf-checkout-cart-main">
                            <div class="box-ip-checkout estimate-shipping">
                                <h2 class="title type-semibold">Infomation</h2>
                                <div class="form_content">
                                    <div class="cols tf-grid-layout sm-col-2">
                                        <fieldset>
                                            <input type="text" name="first-name_infor" placeholder="First name"
                                                required>
                                        </fieldset>
                                        <fieldset>
                                            <input type="text" name="last-name_infor" placeholder="Last name" required>
                                        </fieldset>
                                    </div>
                                    <div class="cols tf-grid-layout sm-col-2">
                                        <fieldset>
                                            <input type="email" name="email_infor" placeholder="Email address" required>
                                        </fieldset>
                                        <fieldset>
                                            <input type="number" name="phone_infor" placeholder="Phone number" required>
                                        </fieldset>
                                    </div>
                                    <fieldset>
                                        <div class="tf-select">
                                            <select class="w-100" id="shipping-country-form" name="address[country]"
                                                data-default="">
                                                <option selected disabled value=""> Choose country / Region</option>
                                                <option value="Australia"
                                                    data-provinces='[["Australian Capital Territory","Australian Capital Territory"],["New South Wales","New South Wales"],["Northern Territory","Northern Territory"],["Queensland","Queensland"],["South Australia","South Australia"],["Tasmania","Tasmania"],["Victoria","Victoria"],["Western Australia","Western Australia"]]'>
                                                    Australia</option>
                                                <option value="Austria" data-provinces='[]'>Austria</option>
                                                <option value="Belgium" data-provinces='[]'>Belgium</option>
                                                <option value="Canada"
                                                    data-provinces='[["Ontario","Ontario"],["Quebec","Quebec"]]'>Canada
                                                </option>
                                                <option value="Czech Republic" data-provinces='[]'>Czechia</option>
                                                <option value="Denmark" data-provinces='[]'>Denmark</option>
                                                <option value="Finland" data-provinces='[]'>Finland</option>
                                                <option value="France" data-provinces='[]'>France</option>
                                                <option value="Germany" data-provinces='[]'>Germany</option>
                                                <option value="United States"
                                                    data-provinces='[["Alabama","Alabama"],["California","California"],["Florida","Florida"]]'>
                                                    United States</option>
                                                <option value="United Kingdom"
                                                    data-provinces='[["England","England"],["Scotland","Scotland"],["Wales","Wales"],["Northern Ireland","Northern Ireland"]]'>
                                                    United Kingdom</option>
                                                <option value="India" data-provinces='[]'>India</option>
                                                <option value="Japan" data-provinces='[]'>Japan</option>
                                                <option value="Mexico" data-provinces='[]'>Mexico</option>
                                                <option value="South Korea" data-provinces='[]'>South Korea</option>
                                                <option value="Spain" data-provinces='[]'>Spain</option>
                                                <option value="Italy" data-provinces='[]'>Italy</option>
                                                <option value="Vietnam"
                                                    data-provinces='[["Ha Noi","Ha Noi"],["Da Nang","Da Nang"],["Ho Chi Minh","Ho Chi Minh"]]'>
                                                    Vietnam</option>
                                            </select>
                                        </div>
                                    </fieldset>
                                    <div class="cols tf-grid-layout sm-col-2">
                                        <fieldset>
                                            <input type="text" name="city_infor" placeholder="Town/City" required>
                                        </fieldset>
                                        <fieldset>
                                            <input type="text" name="street_infor" placeholder="Street" required>
                                        </fieldset>
                                    </div>
                                    <div class="cols tf-grid-layout sm-col-2">
                                        <fieldset>
                                            <div class="tf-select">
                                                <select id="shipping-province-form" name="address[province]"
                                                    data-default="">
                                                    <option selected disabled value="">Choose State</option>
                                                </select>
                                            </div>
                                        </fieldset>
                                        <fieldset>
                                            <input type="number" name="number_card" placeholder="Postal code" required>
                                        </fieldset>
                                    </div>
                                    <textarea placeholder="Note about your order" style="height: 180px;"></textarea>
                                </div>
                            </div>
                            <div class="box-ip-payment">
                                <h2 class="title type-semibold">Choose Payment Option</h2>
                                <div class="payment-method-box" id="payment-method-box">
                                    <div class="payment_accordion">
                                        <label for="direct" class="payment_check checkbox-wrap "
                                            data-bs-toggle="collapse" data-bs-target="#direct-bank"
                                            aria-controls="direct-bank">
                                            <input type="radio" name="payment-method" class="tf-check-rounded style-2"
                                                id="direct" checked>
                                            <span class="pay-title">Direct bank transfer</span>
                                        </label>
                                        <div id="direct-bank" class=" collapse show"
                                            data-bs-parent="#payment-method-box">
                                            <p class="payment_body h6">
                                                Make your payment directly into our bank account. Please use your Order
                                                ID as the payment
                                                reference.
                                                Your order will not be shipped until the funds have cleared in our
                                                account.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="payment_accordion">
                                        <label for="credit-card" class="payment_check checkbox-wrap"
                                            data-bs-toggle="collapse" data-bs-target="#credit-card-payment"
                                            aria-controls="credit-card-payment">
                                            <input type="radio" name="payment-method" class="tf-check-rounded style-2"
                                                id="credit-card">
                                            <span class="pay-title">Credit card</span>
                                        </label>
                                        <div id="credit-card-payment" class="collapse"
                                            data-bs-parent="#payment-method-box">
                                            <div class="payment_body form_content">
                                                <fieldset>
                                                    <input type="text" placeholder="Name on card">
                                                </fieldset>
                                                <fieldset class="ip-card">
                                                    <input type="number" placeholder="Card numbers">
                                                    <div class="card-logo">
                                                        <img src="images/payment/visa-pay.svg" alt="Payment Logo">
                                                        <img src="images/payment/master-pay.svg" alt="Payment Logo">
                                                        <img src="images/payment/amex-pay.svg" alt="Payment Logo">
                                                    </div>
                                                </fieldset>
                                                <div class="cols tf-grid-layout sm-col-2">
                                                    <fieldset>
                                                        <input type="date">
                                                    </fieldset>
                                                    <fieldset>
                                                        <input type="number" placeholder="Postal code">
                                                    </fieldset>
                                                </div>
                                                <div class="checkbox-wrap">
                                                    <input id="save" type="checkbox" class="tf-check style-2">
                                                    <label for="save" class="h6">Save card details</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="payment_accordion">
                                        <label for="cash-on" class="payment_check checkbox-wrap"
                                            data-bs-toggle="collapse" data-bs-target="#cash-on-payment"
                                            aria-controls="cash-on-payment">
                                            <input type="radio" name="payment-method" class="tf-check-rounded style-2"
                                                id="cash-on">
                                            <span class="pay-title">Cash On Delivery</span>
                                        </label>
                                        <div id="cash-on-payment" class="collapse" data-bs-parent="#payment-method-box">
                                        </div>
                                    </div>
                                    <div class="payment_accordion">
                                        <label for="paypal" class="payment_check checkbox-wrap"
                                            data-bs-toggle="collapse" data-bs-target="#paypal-payment"
                                            aria-controls="paypal-payment">
                                            <input type="radio" name="payment-method" class="tf-check-rounded style-2"
                                                id="paypal">
                                            <span class="pay-title">Paypal</span>
                                        </label>
                                        <div id="paypal-payment" class="collapse" data-bs-parent="#payment-method-box">
                                        </div>
                                    </div>
                                </div>
                                <p class="h6 mb-20">
                                    Your personal data will be used to process your order, support your experience
                                    throughout this website, and
                                    for
                                    other purposes described in our privacy policy.
                                </p>
                                <div class="checkbox-wrap">
                                    <input id="agree" type="checkbox" class="tf-check style-2">
                                    <label for="agree" class="h6">I have read and agree to the website <span
                                            class="text-primary">terms and
                                            conditions *</span></label>
                                </div>
                            </div>
                            <div class="box-ip-shipping">
                                <h2 class="title type-semibold">Shipping Method</h2>
                                <label for="freeship" class="check-ship mb-12">
                                    <input type="radio" id="freeship" class="tf-check-rounded style-2 line-black"
                                        name="checkshipping" checked>
                                    <span class="text h6">
                                        <span class="">Free shipping (Estimate in 01/05 - 05/05/2025)</span>
                                        <span class="price">$00.00</span>
                                    </span>
                                </label>
                                <label for="express" class="check-ship">
                                    <input type="radio" id="express" class="tf-check-rounded style-2 line-black"
                                        name="checkshipping">
                                    <span class="text h6">
                                        <span class="">Express shipping (Estimate in 01/05 - 05/05/2025)</span>
                                        <span class="price fw-medium">$5.00</span>
                                    </span>
                                </label>
                            </div>
                            <div class="button_submit">
                                <button type="submit" class="tf-btn animate-btn w-100">
                                    Payment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="fl-sidebar-cart sticky-top">
                        <div class="box-your-order">
                            <h2 class="title type-semibold">Your Order</h2>
                            <ul class="list-order-product">
                                <li class="order-item">
                                    <a href="product-detail.html" class="img-prd">
                                        <img class="lazyload" src="images/products/product-1.jpg"
                                            data-src="images/products/product-1.jpg" alt="T Shirt">
                                    </a>
                                    <div class="infor-prd">
                                        <h6 class="prd_name">
                                            <a href="product-detail.html" class="link">
                                                Short Sleeve Office Shirt
                                            </a>
                                        </h6>
                                        <div class="prd_select text-small">
                                            Size: XS
                                        </div>
                                    </div>
                                    <p class="price-prd h6">
                                        $22.99
                                    </p>
                                </li>
                                <li class="order-item">
                                    <a href="product-detail.html" class="img-prd">
                                        <img class="lazyload" src="images/products/product-9.jpg"
                                            data-src="images/products/product-9.jpg" alt="T Shirt">
                                    </a>
                                    <div class="infor-prd">
                                        <h6 class="prd_name">
                                            <a href="product-detail.html" class="link">
                                                Nike Sportswear Tee Shirts
                                            </a>
                                        </h6>
                                        <div class="prd_select text-small">
                                            Size: L
                                        </div>
                                    </div>
                                    <p class="price-prd h6">
                                        $59.99
                                    </p>
                                </li>
                                <li class="order-item">
                                    <a href="product-detail.html" class="img-prd">
                                        <img class="lazyload" src="images/products/underwear/product-15.jpg"
                                            data-src="images/products/underwear/product-15.jpg" alt="T Shirt">
                                    </a>
                                    <div class="infor-prd">
                                        <h6 class="prd_name">
                                            <a href="product-detail.html" class="link">
                                                Half Sleeve Crop Top
                                            </a>
                                        </h6>
                                        <div class="prd_select text-small">
                                            Size: M
                                        </div>
                                    </div>
                                    <p class="price-prd h6">
                                        $99.99
                                    </p>
                                </li>
                            </ul>
                            <ul class="list-total">
                                <li class="total-item h6">
                                    <span class="fw-bold text-black">Discounts</span>
                                    <span>$20.00</span>
                                </li>
                                <li class="total-item h6">
                                    <span class="fw-bold text-black">Shipping</span>
                                    <span>Free</span>
                                </li>
                            </ul>
                            <div class="last-total h5 fw-medium text-black">
                                <span>Total</span>
                                <span>$60.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Check Out -->
</div>