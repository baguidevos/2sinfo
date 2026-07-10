<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::market-front')->name('home');
Route::livewire('/shop-page', 'pages::shop-page')->name('shop-page');
Route::livewire('/product-detail', 'pages::product-detail')->name('product-detail');
Route::livewire('/cart', 'pages::cart')->name('cart');
Route::livewire('/checkout', 'pages::checkout')->name('checkout');
Route::livewire('/order-tracking', 'pages::order-tracking')->name('order-tracking');
Route::livewire('/my-account', 'pages::customer.account-page')->name('my-account');
Route::livewire('/my-orders', 'pages::customer.order-page')->name('my-order');
Route::livewire('/my-order-detail', 'pages::customer.order-detail-page')->name('my-order-detail');
Route::livewire('/my-addresses', 'pages::customer.address-page')->name('my-address');
Route::livewire('/my-settings', 'pages::customer.settings-page')->name('my-settings');
Route::livewire('/register', 'pages::customer.register')->name('cutomer.register');
Route::livewire('/login', 'pages::customer.login')->name('customer.login');
Route::livewire('/faqs', 'pages::faq')->name('faqs');
Route::livewire('/a-propos', 'pages::a-propos')->name('a-propos');
