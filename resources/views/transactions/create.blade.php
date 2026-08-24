@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold mb-6">
        🛒 Kasir / POS
    </h1>

    <div
        x-data="{
            cart: [],

            addProduct(product) {
                let item = this.cart.find(
                    item => item.id === product.id
                );

                if (item) {
                    item.quantity++;
                } else {
                    this.cart.push({
                        id: product.id,
                        name: product.name,
                        price: Number(product.sell_price),
                        quantity: 1
                    });
                }
            },

            increase(index) {
                this.cart[index].quantity++;
            },

            decrease(index) {
                if (this.cart[index].quantity > 1) {
                    this.cart[index].quantity--;
                } else {
                    this.cart.splice(index, 1);
                }
            },

            remove(index) {
                this.cart.splice(index, 1);
            },

            subtotal(item) {
                return item.price * item.quantity;
            },

            total() {
                return this.cart.reduce(
                    (total, item) =>
                        total + this.subtotal(item),
                    0
                );
            }
        }"
    >

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- PRODUK -->
            <div class="lg:col-span-2">

                <div class="bg-white rounded-xl shadow p-6">

                    <h2 class="text-lg font-bold mb-4">
                        Daftar Produk
                    </h2>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">

                        @foreach ($products as $product)

                            <div class="border rounded-lg p-4">

                                <h3 class="font-semibold">
                                    {{ $product->name }}
                                </h3>

                                <p class="text-gray-600">
                                    Rp {{ number_format($product->sell_price, 0, ',', '.') }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Stok: {{ $product->stock }}
                                </p>

                                <button
                                    type="button"
                                    @click="addProduct({
                                        id: {{ $product->id }},
                                        name: '{{ addslashes($product->name) }}',
                                        sell_price: {{ $product->sell_price }}
                                    })"
                                    class="mt-3 w-full bg-blue-600 text-white px-3 py-2 rounded"
                                >
                                    + Tambah
                                </button>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>


            <!-- KERANJANG -->
            <div>

                <div class="bg-white rounded-xl shadow p-6">

                    <h2 class="text-lg font-bold mb-4">
                        🛒 Keranjang
                    </h2>

                    <template x-if="cart.length === 0">

                        <p class="text-gray-500 text-center">
                            Keranjang masih kosong
                        </p>

                    </template>


                    <template x-for="(item, index) in cart" :key="item.id">

                        <div class="border-b py-3">

                            <div class="flex justify-between">

                                <div>

                                    <p
                                        class="font-semibold"
                                        x-text="item.name"
                                    ></p>

                                    <p
                                        class="text-sm text-gray-500"
                                        x-text="'Rp ' + item.price.toLocaleString('id-ID')"
                                    ></p>

                                </div>

                                <button
                                    type="button"
                                    @click="remove(index)"
                                    class="text-red-500"
                                >
                                    ✕
                                </button>

                            </div>


                            <div class="flex items-center gap-3 mt-2">

                                <button
                                    type="button"
                                    @click="decrease(index)"
                                    class="px-3 py-1 bg-gray-200 rounded"
                                >
                                    -
                                </button>

                                <span x-text="item.quantity"></span>

                                <button
                                    type="button"
                                    @click="increase(index)"
                                    class="px-3 py-1 bg-gray-200 rounded"
                                >
                                    +
                                </button>

                            </div>


                            <p class="text-right font-semibold mt-2">

                                Rp
                                <span
                                    x-text="subtotal(item).toLocaleString('id-ID')"
                                ></span>

                            </p>

                        </div>

                    </template>


                    <div class="border-t mt-4 pt-4">

                        <div class="flex justify-between font-bold text-lg">

                            <span>Total</span>

                            <span>
                                Rp
                                <span
                                    x-text="total().toLocaleString('id-ID')"
                                ></span>
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection