<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div class="tf-topbar bg-dark-blu type-space-2 line-bt-3">
    <div class="container-full-2">
        <div class="row">
            <div class="col-xl-6 col-lg-8">
                <div class="topbar-left justify-content-center justify-content-sm-start">
                    <ul class="topbar-option-list">
                        <li class="h6 d-none d-sm-flex">
                            <a href="tel:18001234567" class="text-white link track"><i class="icon icon-phone"></i>
                                Notre Contact WhatsApp : +228 91 92 32 18</a>
                        </li>
                        <li class="br-line d-none d-sm-flex"></li>
                        <li class="h6">
                            <a href="{{  route('order-tracking') }}" class="text-white link">Livraison Gratuite pour tout achat à partir de 250 000 FCFA</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-xl-6 col-lg-4 d-none d-lg-block">
                <ul class="topbar-right topbar-option-list">
                    <li class="h6">
                        <a href="{{ route('faqs') }}" class="text-white link">Aide & FAQs</a>
                    </li>
                    <li class="br-line"></li>
                    <li class="h6">
                        <a href="{{  route('order-tracking') }}" class="text-white link track"><i
                                class="icon icon-document-search"></i> Suivre Une Commande</a>
                    </li>
                    <li class="br-line d-none d-xl-inline-flex"></li>
                    <li class="tf-languages d-none d-xl-block">
                        <select class="tf-dropdown-select style-default color-white type-languages">
                            <option>ENG</option>
                            <option>FR</option>
                        </select>
                    </li>
                    <li class="br-line d-none d-xl-inline-flex"></li>
                    <li class="tf-currencies d-none d-xl-block">
                        <select class="tf-dropdown-select style-default color-white type-currencies">
                            <option selected data-thumbnail="images/country/us.png">FCFA</option>
                            <option data-thumbnail="images/country/vie.png">EUR</option>
                            <option data-thumbnail="images/country/vie.png">USD</option>
                        </select>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>