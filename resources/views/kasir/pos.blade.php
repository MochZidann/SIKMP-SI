@extends('layouts.app')

@section('title', 'Kasir POS')
@section('page-title', 'Point of Sale')

@section('content')
<div x-data="posApp()" x-init="init()" class="h-[calc(100vh-8rem)]">
    <div class="grid grid-cols-12 gap-4 h-full">
        {{-- â•â•â•â•â•â•â•â•â•â•â• LEFT PANEL â€” Products (65%) â•â•â•â•â•â•â•â•â•â•â• --}}
        <div class="col-span-8 flex flex-col min-h-0">
            {{-- Search + Barcode --}}
            <div class="flex gap-3 mb-4">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" x-model="searchQuery" x-ref="searchInput"
                           @input.debounce.200ms="filterProducts()"
                           @keydown.enter="addFirstFilteredProduct()"
                           placeholder="Cari produk atau scan barcode..."
                           class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-10 pr-4 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition shadow-sm">
                    <div x-show="searchQuery" @click="searchQuery = ''; filterProducts()" class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer text-gray-400 hover:text-gray-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                </div>
            </div>

            {{-- Category Tabs --}}
            <div class="flex gap-2 mb-4 overflow-x-auto pb-1 scrollbar-thin">
                <button @click="activeCategory = 'all'; filterProducts()"
                        :class="activeCategory === 'all' ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-blue-50 border border-gray-200'"
                        class="shrink-0 rounded-xl px-4 py-2 text-sm font-medium transition">
                    Semua
                </button>
                <template x-for="cat in categories" :key="cat.category">
                    <button @click="activeCategory = cat.category; filterProducts()"
                            :class="activeCategory === cat.category ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-blue-50 border border-gray-200'"
                            class="shrink-0 rounded-xl px-4 py-2 text-sm font-medium transition"
                            x-text="cat.category">
                    </button>
                </template>
            </div>

            {{-- Product Grid --}}
            <div class="flex-1 overflow-y-auto min-h-0 pr-3 pt-3 pl-1">
                <div x-show="loading" class="flex items-center justify-center py-20">
                    <svg class="animate-spin h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                </div>
                <div x-show="!loading && filteredProducts.length === 0" class="flex flex-col items-center justify-center py-20 text-gray-400">
                    <svg class="h-16 w-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <p class="text-sm">Produk tidak ditemukan</p>
                </div>
                <div x-show="!loading" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3">
                    <template x-for="product in filteredProducts" :key="product.id">
                        <button @click="addToCart(product)"
                                class="group relative flex flex-col rounded-2xl bg-white border border-gray-100 p-4 shadow-sm hover:shadow-md hover:border-blue-200 transition-all text-left cursor-pointer">
                            {{-- Image / Placeholder --}}
                            <div class="relative w-full aspect-square rounded-xl bg-gray-100 mb-3 overflow-hidden flex items-center justify-center">
                                <template x-if="product.imagePath && !product.imagePath.startsWith('/data/')">
                                    <img :src="product.imagePath && product.imagePath.startsWith('http') ? product.imagePath : '/storage/' + product.imagePath" :alt="product.name" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!product.imagePath || product.imagePath.startsWith('/data/')">
                                    <svg class="h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </template>
                                {{-- Stock Badge --}}
                                <span class="absolute top-2 right-2 rounded-full px-2 py-0.5 text-[10px] font-bold"
                                      :class="product.stock <= 5 ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700'"
                                      x-text="'Stok: ' + product.stock"></span>
                            </div>
                            {{-- Info --}}
                            <p class="text-sm font-semibold text-gray-900 leading-tight line-clamp-2 mb-1" x-text="product.name"></p>
                            <p class="text-xs text-gray-400 mb-2 font-mono" x-text="product.barcode || '-'"></p>
                            <p class="mt-auto text-base font-bold text-blue-600" x-text="formatCurrency(product.price)"></p>
                            {{-- Cart qty overlay --}}
                            <template x-if="getCartQty(product.id) > 0">
                                <div class="absolute -top-2 -right-2 flex h-7 w-7 items-center justify-center rounded-full bg-blue-600 text-white text-xs font-bold shadow-lg"
                                     x-text="getCartQty(product.id)"></div>
                            </template>
                        </button>
                    </template>
                </div>
            </div>
        </div>

        {{-- â•â•â•â•â•â•â•â•â•â•â• RIGHT PANEL â€” Cart (35%) â•â•â•â•â•â•â•â•â•â•â• --}}
        <div class="col-span-4 flex flex-col min-h-0 rounded-2xl bg-white border border-gray-100 shadow-sm">
            {{-- Cart Header --}}
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <div class="flex items-center gap-2">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-100">
                        <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Keranjang</h3>
                        <p class="text-xs text-gray-400" x-text="cart.length + ' item'"></p>
                    </div>
                </div>
                <button @click="clearCart()" x-show="cart.length > 0"
                        class="text-xs font-medium text-red-500 hover:text-red-700 transition">
                    Hapus Semua
                </button>
            </div>

            {{-- Cart Items --}}
            <div class="flex-1 overflow-y-auto min-h-0 px-4 py-3 space-y-2">
                <template x-if="cart.length === 0">
                    <div class="flex flex-col items-center justify-center h-full text-gray-400">
                        <svg class="h-16 w-16 mb-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                        <p class="text-sm">Keranjang kosong</p>
                        <p class="text-xs mt-1">Klik produk untuk menambahkan</p>
                    </div>
                </template>
                <template x-for="(item, idx) in cart" :key="item.productId">
                    <div class="flex items-center gap-3 rounded-xl bg-gray-50 px-3 py-2.5 group">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate" x-text="item.name"></p>
                            <p class="text-xs text-gray-500" x-text="formatCurrency(item.price) + ' Ã— ' + item.qty"></p>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button @click="updateQty(idx, -1)"
                                    class="flex h-7 w-7 items-center justify-center rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-red-50 hover:border-red-200 hover:text-red-600 transition text-sm font-bold">âˆ’</button>
                            <span class="w-7 text-center text-sm font-bold text-gray-900" x-text="item.qty"></span>
                            <button @click="updateQty(idx, 1)"
                                    :disabled="item.qty >= item.maxStock"
                                    class="flex h-7 w-7 items-center justify-center rounded-lg bg-white border border-gray-200 text-gray-600 hover:bg-blue-50 hover:border-blue-200 hover:text-blue-600 transition text-sm font-bold disabled:opacity-40 disabled:cursor-not-allowed">+</button>
                        </div>
                        <div class="text-right min-w-[70px]">
                            <p class="text-sm font-bold text-gray-900" x-text="formatCurrency(item.price * item.qty)"></p>
                        </div>
                        <button @click="removeFromCart(idx)" class="ml-1 text-gray-400 hover:text-red-500 transition opacity-0 group-hover:opacity-100">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </template>
            </div>

            {{-- Promo Code --}}
            <div class="px-4 py-3 border-t border-gray-100">
                <div class="flex gap-2">
                    <input type="text" x-model="promoCode" @keydown.enter="applyPromo()"
                           placeholder="Kode Promo" :disabled="appliedPromo"
                           class="flex-1 rounded-lg border border-gray-200 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20 disabled:bg-gray-100 disabled:text-gray-500">
                    <template x-if="!appliedPromo">
                        <button @click="applyPromo()" :disabled="!promoCode || promoLoading"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            <span x-show="!promoLoading">Pakai</span>
                            <span x-show="promoLoading" class="flex items-center">
                                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            </span>
                        </button>
                    </template>
                    <template x-if="appliedPromo">
                        <button @click="removePromo()" class="rounded-lg bg-red-100 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-200 transition">Hapus</button>
                    </template>
                </div>
                <template x-if="promoMessage">
                    <p class="mt-1.5 text-xs" :class="appliedPromo ? 'text-emerald-600' : 'text-red-500'" x-text="promoMessage"></p>
                </template>
            </div>

            {{-- Price Summary --}}
            <div class="px-4 py-3 border-t border-gray-100 space-y-2">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-medium" x-text="formatCurrency(subtotal)"></span>
                </div>
                <div x-show="globalDiscount > 0" class="flex justify-between text-sm text-gray-600">
                    <span>Diskon Global (<span x-text="settings.discountPercent || 0"></span>%)</span>
                    <span class="font-medium text-red-500" x-text="'-' + formatCurrency(globalDiscount)"></span>
                </div>
                <div x-show="promoDiscountAmount > 0" class="flex justify-between text-sm text-gray-600">
                    <span>Promo (<span x-text="appliedPromo?.discountPercent || 0"></span>%)</span>
                    <span class="font-medium text-red-500" x-text="'-' + formatCurrency(promoDiscountAmount)"></span>
                </div>
                <div x-show="taxAmount > 0" class="flex justify-between text-sm text-gray-600">
                    <span>Pajak (<span x-text="settings.taxPercent || 0"></span>%)</span>
                    <span class="font-medium" x-text="'+' + formatCurrency(taxAmount)"></span>
                </div>
                <div class="flex justify-between pt-2 border-t border-dashed border-gray-200">
                    <span class="text-base font-bold text-gray-900">TOTAL</span>
                    <span class="text-xl font-bold text-blue-600" x-text="formatCurrency(grandTotal)"></span>
                </div>
            </div>

            {{-- Payment Method + Checkout --}}
            <div class="px-4 py-4 border-t border-gray-100">
                {{-- Payment Method Toggle --}}
                <div class="flex gap-2 mb-4">
                    <button @click="paymentMethod = 'TUNAI'"
                            :class="paymentMethod === 'TUNAI' ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                            class="flex-1 flex items-center justify-center gap-2 rounded-xl py-2.5 text-sm font-semibold transition">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Tunai
                    </button>
                    <button @click="paymentMethod = 'QRIS'"
                            :class="paymentMethod === 'QRIS' ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                            class="flex-1 flex items-center justify-center gap-2 rounded-xl py-2.5 text-sm font-semibold transition">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h2M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                        QRIS
                    </button>
                </div>

                {{-- Checkout Button --}}
                <button @click="openPaymentModal()"
                        :disabled="cart.length === 0 || processing"
                        class="w-full rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 py-3.5 text-sm font-bold text-white shadow-lg hover:shadow-xl hover:from-blue-700 hover:to-blue-800 transition-all disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:shadow-lg">
                    <span x-show="!processing" class="flex items-center justify-center gap-2">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        BAYAR <span x-text="formatCurrency(grandTotal)"></span>
                    </span>
                    <span x-show="processing" class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                        Memproses...
                    </span>
                </button>
            </div>
        </div>
    </div>

    {{-- â•â•â•â•â•â•â•â•â•â•â• PAYMENT MODAL â•â•â•â•â•â•â•â•â•â•â• --}}
    <div x-show="showPaymentModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm" @click.self="showPaymentModal = false" style="display:none;">
        <div x-show="showPaymentModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
             class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl" @keydown.escape.window="showPaymentModal = false">

            {{-- Modal Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-900">Pembayaran</h3>
                <button @click="showPaymentModal = false" class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 transition">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="px-6 py-5">
                {{-- Total --}}
                <div class="text-center mb-6">
                    <p class="text-sm text-gray-500">Total Pembayaran</p>
                    <p class="text-3xl font-bold text-blue-600 mt-1" x-text="formatCurrency(grandTotal)"></p>
                </div>

                {{-- TUNAI Mode --}}
                <div x-show="paymentMethod === 'TUNAI'">
                    {{-- Amount Paid Display --}}
                    <div class="mb-4">
                        <label class="text-sm font-medium text-gray-700 mb-1 block">Uang Diterima</label>
                        <div class="rounded-xl border-2 border-blue-200 bg-blue-50/50 px-4 py-3 text-right text-2xl font-bold text-gray-900"
                             x-text="amountPaidDisplay || 'Rp 0'"></div>
                    </div>

                    {{-- Quick Amount Buttons --}}
                    <div class="grid grid-cols-3 gap-2 mb-4">
                        <template x-for="amount in quickAmounts" :key="amount">
                            <button @click="setAmountPaid(amount)"
                                    class="rounded-xl border border-gray-200 bg-white py-2.5 text-sm font-semibold text-gray-700 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition"
                                    x-text="formatCurrencyShort(amount)">
                            </button>
                        </template>
                    </div>

                    {{-- Numpad --}}
                    <div class="grid grid-cols-3 gap-2 mb-4">
                        <template x-for="key in ['1','2','3','4','5','6','7','8','9','00','0','âŒ«']" :key="key">
                            <button @click="numpadInput(key)"
                                    :class="key === 'âŒ«' ? 'bg-red-50 text-red-600 hover:bg-red-100' : 'bg-gray-50 text-gray-700 hover:bg-gray-100'"
                                    class="rounded-xl py-3 text-lg font-semibold transition active:scale-95"
                                    x-text="key">
                            </button>
                        </template>
                    </div>

                    {{-- Change Display --}}
                    <div x-show="amountPaid >= grandTotal && grandTotal > 0" class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 flex items-center justify-between">
                        <span class="text-sm font-medium text-emerald-700">Kembalian</span>
                        <span class="text-xl font-bold text-emerald-600" x-text="formatCurrency(amountPaid - grandTotal)"></span>
                    </div>
                    <div x-show="amountPaid > 0 && amountPaid < grandTotal" class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 flex items-center justify-between">
                        <span class="text-sm font-medium text-red-700">Kurang</span>
                        <span class="text-xl font-bold text-red-600" x-text="formatCurrency(grandTotal - amountPaid)"></span>
                    </div>
                </div>

                {{-- QRIS Mode --}}
                <div x-show="paymentMethod === 'QRIS'" class="text-center">
                    <div class="rounded-2xl bg-gray-50 border border-gray-200 p-6 mb-4 inline-block">
                        <template x-if="qrisImagePath">
                            <img :src="qrisImagePath" alt="QRIS" class="w-48 h-48 mx-auto object-contain">
                        </template>
                        <template x-if="!qrisImagePath">
                            <div class="w-48 h-48 mx-auto flex flex-col items-center justify-center text-gray-400">
                                <svg class="h-16 w-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h2M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                <p class="text-sm">QR Code belum diatur</p>
                            </div>
                        </template>
                    </div>
                    <p class="text-sm text-gray-500">Scan QR code di atas untuk melakukan pembayaran</p>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="flex gap-3 px-6 py-4 border-t border-gray-100">
                <button @click="showPaymentModal = false" class="flex-1 rounded-xl border border-gray-200 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">
                    Batal
                </button>
                <button @click="processCheckout()"
                        :disabled="processing || (paymentMethod === 'TUNAI' && amountPaid < grandTotal)"
                        class="flex-1 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 py-3 text-sm font-bold text-white hover:from-blue-700 hover:to-blue-800 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <span x-show="!processing">Proses Pembayaran</span>
                    <span x-show="processing" class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                        Memproses...
                    </span>
                </button>
            </div>
        </div>
    </div>

    {{-- â•â•â•â•â•â•â•â•â•â•â• SUCCESS MODAL â•â•â•â•â•â•â•â•â•â•â• --}}
    <div x-show="showSuccessModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm" style="display:none;">
        <div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
             class="relative w-full max-w-md rounded-2xl bg-white shadow-2xl p-8 text-center">
            {{-- Success Icon --}}
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-emerald-100 mb-5">
                <svg class="h-10 w-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Transaksi Berhasil!</h3>
            <p class="text-sm text-gray-500 mb-1">ID: <span class="font-mono font-medium text-gray-700" x-text="lastTransaction?.transactionId"></span></p>
            <p class="text-2xl font-bold text-blue-600 mb-1" x-text="formatCurrency(lastTransaction?.total || 0)"></p>
            <div x-show="paymentMethod === 'TUNAI' && lastTransaction" class="mt-2 space-y-1">
                <p class="text-sm text-gray-500">Dibayar: <span class="font-semibold text-gray-700" x-text="formatCurrency(lastTransaction?.amountPaid || 0)"></span></p>
                <p class="text-sm text-gray-500">Kembalian: <span class="font-semibold text-emerald-600" x-text="formatCurrency(lastTransaction?.change || 0)"></span></p>
            </div>

            <div class="flex gap-3 mt-6">
                <a :href="lastTransaction ? '{{ route('kasir.reports.receipt', ['sale' => 'ID_PLACEHOLDER']) }}'.replace('ID_PLACEHOLDER', lastTransaction.saleId) + '?amountPaid=' + lastTransaction.amountPaid : '#'"
                   target="_blank"
                   class="flex-1 rounded-xl border border-gray-200 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak Struk
                </a>
                <button @click="newTransaction()"
                        class="flex-1 rounded-xl bg-blue-600 py-3 text-sm font-bold text-white hover:bg-blue-700 transition">
                    Transaksi Baru
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function posApp() {
    return {
        // State
        loading: true,
        processing: false,
        allProducts: [],
        filteredProducts: [],
        categories: [],
        cart: [],
        searchQuery: '',
        activeCategory: 'all',
        paymentMethod: 'TUNAI',
        promoCode: '',
        promoMessage: '',
        promoLoading: false,
        appliedPromo: null,
        showPaymentModal: false,
        showSuccessModal: false,
        amountPaid: 0,
        amountPaidStr: '',
        lastTransaction: null,
        settings: {},
        qrisImagePath: null,

        // Barcode scanner detection
        barcodeBuffer: '',
        lastKeyTime: 0,

        // Quick amounts
        get quickAmounts() {
            const total = this.grandTotal;
            if (total <= 0) return [5000, 10000, 20000, 50000, 100000, 200000];
            const amounts = new Set();
            // Exact
            amounts.add(total);
            // Round up amounts
            const roundups = [1000, 5000, 10000, 20000, 50000, 100000];
            for (const r of roundups) {
                const rounded = Math.ceil(total / r) * r;
                if (rounded >= total) amounts.add(rounded);
            }
            return [...amounts].sort((a, b) => a - b).slice(0, 6);
        },

        // Computed
        get subtotal() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        },
        get globalDiscount() {
            const pct = parseFloat(this.settings.discountPercent) || 0;
            return Math.floor(this.subtotal * pct / 100);
        },
        get promoDiscountAmount() {
            if (!this.appliedPromo) return 0;
            return Math.floor(this.subtotal * this.appliedPromo.discountPercent / 100);
        },
        get taxAmount() {
            const pct = parseFloat(this.settings.taxPercent) || 0;
            const afterDiscount = this.subtotal - this.globalDiscount - this.promoDiscountAmount;
            return Math.floor(afterDiscount * pct / 100);
        },
        get grandTotal() {
            return this.subtotal - this.globalDiscount - this.promoDiscountAmount + this.taxAmount;
        },
        get amountPaidDisplay() {
            return this.amountPaidStr ? this.formatCurrency(parseInt(this.amountPaidStr) || 0) : '';
        },

        // Init
        async init() {
            await this.loadProducts();
            await this.loadSettings();
            this.setupBarcodeListener();
        },

        async loadProducts() {
            this.loading = true;
            try {
                const res = await fetch('{{ route("kasir.pos.products") }}');
                const data = await res.json();
                this.allProducts = data.all || [];
                this.categories = data.categories || [];
                this.filterProducts();
            } catch (e) {
                console.error('Failed to load products:', e);
            } finally {
                this.loading = false;
            }
        },

        async loadSettings() {
            try {
                const res = await fetch('{{ route("web.settings") }}');
                this.settings = await res.json() || {};

                // Check for QRIS image
                if (this.settings.qrisImagePath) {
                    this.qrisImagePath = '/storage/' + this.settings.qrisImagePath;
                }
            } catch (e) {
                console.error('Failed to load settings:', e);
            }
        },

        addFirstFilteredProduct() {
            if (this.filteredProducts.length === 1) {
                this.addToCart(this.filteredProducts[0]);
                this.searchQuery = '';
                this.filterProducts();
            }
        },

        filterProducts() {
            let products = [...this.allProducts];

            if (this.activeCategory !== 'all') {
                products = products.filter(p => p.category === this.activeCategory);
            }

            if (this.searchQuery) {
                const q = this.searchQuery.toLowerCase();
                products = products.filter(p =>
                    (p.name && p.name.toLowerCase().includes(q)) ||
                    (p.barcode && p.barcode.toLowerCase().includes(q))
                );
            }

            this.filteredProducts = products;
        },

        // Barcode Scanner Support
        setupBarcodeListener() {
            document.addEventListener('keydown', (e) => {
                // Don't intercept when typing in inputs
                const tag = e.target.tagName;
                if (tag === 'INPUT' || tag === 'TEXTAREA') return;

                const now = Date.now();
                const timeDiff = now - this.lastKeyTime;

                if (e.key === 'Enter' && this.barcodeBuffer.length >= 3) {
                    // Barcode scan complete
                    this.handleBarcodeScan(this.barcodeBuffer);
                    this.barcodeBuffer = '';
                    e.preventDefault();
                } else if (timeDiff < 50) {
                    // Rapid keypresses = barcode scanner
                    this.barcodeBuffer += e.key;
                } else {
                    // Too slow = manual typing, reset buffer
                    this.barcodeBuffer = e.key;
                }
                this.lastKeyTime = now;
            });
        },

        handleBarcodeScan(barcode) {
            const product = this.allProducts.find(p => p.barcode === barcode);
            if (product) {
                this.addToCart(product);
            } else {
                this.searchQuery = barcode;
                this.filterProducts();
                this.$refs.searchInput.focus();
            }
        },

        // Cart Operations
        addToCart(product) {
            const existing = this.cart.find(item => item.productId === product.id);
            if (existing) {
                if (existing.qty < product.stock) {
                    existing.qty++;
                }
            } else {
                this.cart.push({
                    productId: product.id,
                    name: product.name,
                    price: product.price,
                    qty: 1,
                    maxStock: product.stock,
                });
            }
        },

        updateQty(idx, delta) {
            const item = this.cart[idx];
            const newQty = item.qty + delta;
            if (newQty <= 0) {
                this.cart.splice(idx, 1);
            } else if (newQty <= item.maxStock) {
                item.qty = newQty;
            }
        },

        removeFromCart(idx) {
            this.cart.splice(idx, 1);
        },

        clearCart() {
            this.cart = [];
            this.removePromo();
        },

        getCartQty(productId) {
            const item = this.cart.find(i => i.productId === productId);
            return item ? item.qty : 0;
        },

        // Promo
        async applyPromo() {
            if (!this.promoCode) return;
            this.promoLoading = true;
            this.promoMessage = '';

            try {
                const res = await fetch('{{ route("kasir.pos.validate-promo") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ code: this.promoCode }),
                });
                const data = await res.json();

                if (data.valid) {
                    this.appliedPromo = data;
                    this.promoMessage = data.message;
                } else {
                    this.promoMessage = data.message;
                }
            } catch (e) {
                this.promoMessage = 'Gagal memvalidasi promo.';
            } finally {
                this.promoLoading = false;
            }
        },

        removePromo() {
            this.appliedPromo = null;
            this.promoCode = '';
            this.promoMessage = '';
        },

        // Payment
        openPaymentModal() {
            if (this.cart.length === 0) return;
            this.amountPaid = 0;
            this.amountPaidStr = '';
            if (this.paymentMethod === 'QRIS') {
                this.amountPaid = this.grandTotal;
            }
            this.showPaymentModal = true;
        },

        numpadInput(key) {
            if (key === 'âŒ«') {
                this.amountPaidStr = this.amountPaidStr.slice(0, -1);
            } else {
                this.amountPaidStr += key;
            }
            this.amountPaid = parseInt(this.amountPaidStr) || 0;
        },

        setAmountPaid(amount) {
            this.amountPaid = amount;
            this.amountPaidStr = amount.toString();
        },

        async processCheckout() {
            if (this.processing) return;
            if (this.paymentMethod === 'TUNAI' && this.amountPaid < this.grandTotal) return;

            this.processing = true;

            const payload = {
                items: this.cart.map(item => ({
                    productId: item.productId,
                    qty: item.qty,
                })),
                paymentMethod: this.paymentMethod,
                promoCode: this.appliedPromo?.code || null,
                amountPaid: this.paymentMethod === 'TUNAI' ? this.amountPaid : this.grandTotal,
            };

            try {
                const res = await fetch('{{ route("kasir.pos.checkout") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json();

                if (data.success) {
                    this.lastTransaction = {
                        saleId: data.data.sale.id,
                        transactionId: data.data.transactionId,
                        total: data.data.total,
                        amountPaid: data.data.amountPaid,
                        change: data.data.change,
                    };
                    this.showPaymentModal = false;
                    this.showSuccessModal = true;
                } else {
                    alert(data.message || 'Terjadi kesalahan saat memproses transaksi.');
                }
            } catch (e) {
                alert('Gagal menghubungi server. Periksa koneksi Anda.');
                console.error(e);
            } finally {
                this.processing = false;
            }
        },

        newTransaction() {
            this.cart = [];
            this.removePromo();
            this.lastTransaction = null;
            this.showSuccessModal = false;
            this.amountPaid = 0;
            this.amountPaidStr = '';
            this.searchQuery = '';
            this.activeCategory = 'all';
            this.loadProducts(); // Reload products to get updated stock
        },

        // Formatting
        formatCurrency(value) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value || 0);
        },
        formatCurrencyShort(value) {
            if (value >= 1000000) return 'Rp ' + (value / 1000000) + 'jt';
            if (value >= 1000) return 'Rp ' + new Intl.NumberFormat('id-ID').format(value / 1000) + 'rb';
            return 'Rp ' + value;
        },
    };
}
</script>
@endpush
