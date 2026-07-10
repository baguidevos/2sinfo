<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div>
    <!-- /Page Title -->
    <!-- Login -->
    <section class="flat-spacing">
        <div class="container">
            <div class="s-log">
                <div class="col-left">
                    <div class="heading">
                        <h1 class="mb-8">Track Your Order</h1>
                        <p class="text-subhead">
                            To track your order, please enter your order ID in the box below and press the "Track"
                            button. The ID has been sent to
                            you on your receipt and in the confirmation email you received.
                        </p>
                    </div>
                    <form class="form-login">
                        <div class="list-ver">
                            <fieldset>
                                <input type="text" placeholder="Email address*" required>
                            </fieldset>
                            <fieldset>
                                <input type="text" placeholder="Billing email*" required>
                            </fieldset>
                        </div>
                        <button type="submit" class="tf-btn animate-btn w-100">
                            Track
                        </button>
                    </form>
                </div>
                <div class="col-right">
                    <h1 class="heading">Have An Account</h1>
                    <p class="h6 text-sub">
                        Welcome back, log in to your account to enhance your shopping experience, receive coupons, and
                        the best discount codes.
                    </p>
                    <a href="login.html" class="btn_log tf-btn animate-btn">
                        Login
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- /Login -->
</div>