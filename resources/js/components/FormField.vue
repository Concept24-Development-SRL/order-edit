<template>
    <full-width-field :field="field" :errors="errors" :full-width-content="true">

        <template slot="field" v-if="renderComponent">

            <!--invoice & delivery-->
            <div class="flex">
                <div class="w-full">
                    <div class="bg-gray-700 text-white py-3 px-2 mb-2 mt-4 rounded text-uppercase   clearfix searchbar">
                        <i class="fas fa-file-invoice"></i> {{ __('Date facturare') }}
                    </div>

                    <div class="mt-2 border border-2 rounded border-gray-400 p-2">
                        <div v-if="this.orderData.billing.person_type == 'person'">
                            <div class="bg-gray-400 py-2 px-2 mb-2 mt-1 rounded clearfix">{{ __('Persoana fizica') }}</div>
                            <div class="flex">
                                <div class="w-1/5">
                                    <label for="billing_first_name"
                                        class="inline-block text-80 pt-2 leading-tight">{{ __('Prenume') }}</label>
                                </div>
                                <div class="w-4/5">
                                    <input type="text" v-model="orderData.billing.first_name"
                                        class="w-full form-control form-input form-input-bordered" id="billing_first_name">
                                </div>
                            </div>
                            <div class="flex mt-1">
                                <div class="w-1/5">
                                    <label for="billing_last_name"
                                        class="inline-block text-80 pt-2 leading-tight">{{ __('Nume') }}</label>
                                </div>
                                <div class="w-4/5">
                                    <input type="text" v-model="orderData.billing.last_name"
                                        class="w-full form-control form-input form-input-bordered" id="billing_last_name">
                                </div>
                            </div>
                        </div>
                        <div v-else>
                            <div class="bg-gray-400 py-2 px-2 mb-2 mt-1 rounded clearfix">{{ __('Persoana juridica') }}</div>
                            <div class="mt-1">
                                <input type="text" v-model="orderData.billing.company_name"
                                    class="w-full form-control form-input form-input-bordered">
                            </div>
                            <div class="mt-3 flex">
                                <div class="flex-1 mr-1">
                                    <label class="block text-gray-700 text-sm font-bold mb-1" for="billing_company_cui">
                                        {{ __('CUI') }}
                                    </label>
                                    <input type="text" v-model="orderData.billing.company_cif"
                                        class="w-full form-control form-input form-input-bordered" id="billing_company_cui">
                                </div>
                                <div class="flex-1 mr-1">
                                    <label class="block text-gray-700 text-sm font-bold mb-1" for="billing_company_regcom">
                                        {{ __('Reg. Com.') }}
                                    </label>
                                    <input type="text" v-model="orderData.billing.company_regcom"
                                        class="w-full form-control form-input form-input-bordered"
                                        id="billing_company_regcom">
                                </div>

                            </div>
                            <div class="flex mt-3">
                                <div class="flex-1 mr-1">
                                    <label class="block text-gray-700 text-sm font-bold mb-1" for="billing_company_iban">
                                        {{ __('Cont IBAN') }}
                                    </label>
                                    <input type="text" v-model="orderData.billing.company_iban"
                                        class="w-full form-control form-input form-input-bordered"
                                        id="billing_company_iban">
                                </div>
                                <div class="flex-1 ">
                                    <label class="block text-gray-700 text-sm font-bold mb-1" for="billing_company_bank">
                                        {{ __('Banca') }}
                                    </label>
                                    <input type="text" v-model="orderData.billing.company_bank"
                                        class="w-full form-control form-input form-input-bordered"
                                        id="billing_company_bank">
                                </div>


                            </div>
                        </div>
                        <div class="bg-gray-400 py-2 px-2 mb-2 mt-4 rounded clearfix">{{ __('Adresa') }}</div>
                        <div class="flex mt-1">
                            <div class="w-1/5">
                                <label for="billing_region" class="inline-block text-80 pt-2 leading-tight">{{ __('Judet') }}</label>
                            </div>
                            <div class="w-4/5">
                                <input type="text" v-model="orderData.billing.region"
                                    class="w-full form-control form-input form-input-bordered" id="billing_region">
                            </div>
                        </div>
                        <div class="flex mt-1">
                            <div class="w-1/5">
                                <label for="billing_city" class="inline-block text-80 pt-2 leading-tight">{{ __('Oras') }}</label>
                            </div>
                            <div class="w-4/5">
                                <input type="text" v-model="orderData.billing.city"
                                    class="w-full form-control form-input form-input-bordered" id="billing_city">
                            </div>
                        </div>
                        <div class="flex mt-1">
                            <div class="w-1/5">
                                <label for="billing_address" class="inline-block text-80 pt-2 leading-tight">{{ __('Adresa') }}</label>
                            </div>
                            <div class="w-4/5">
                                <input type="text" v-model="orderData.billing.address"
                                    class="w-full form-control form-input form-input-bordered" id="billing_address">
                            </div>
                        </div>
                        <div class="flex mt-1">
                            <div class="w-1/5">
                                <label for="billing_postcode" class="inline-block text-80 pt-2 leading-tight">{{ __('Cod postal') }}</label>
                            </div>
                            <div class="w-4/5">
                                <input type="text" v-model="orderData.billing.postcode"
                                    class="w-full form-control form-input form-input-bordered" id="billing_postcode">
                            </div>
                        </div>
                    </div>

                    <div class="mt-2 border border-2 rounded border-gray-400 p-2" v-show="this.field.user_billing.length">
                        <div class="bg-gray-400 py-2 px-2 mb-2 mt-1 rounded clearfix">{{ __('Alege o alta adresa de facturare') }}
                        </div>
                        <div class="mb-2 pb-1 border-b border-gray-400" v-for="billingitem in this.field.user_billing">
                            <div class="flex align-items-center">
                                <div class="w-4/5 text-80">
                                    <div class="client-name pl-1" v-if="billingitem.person_type == 'person'">
                                        {{ billingitem.first_name }} {{ billingitem.last_name }}
                                    </div>
                                    <div class="client-name pl-1" v-else>{{ billingitem.company_name }} - {{ __('CUI') }}
                                        {{ billingitem.company_cif }}
                                    </div>
                                    <div class="client-address pl-1">{{ billingitem.region }}, {{ billingitem.city }},
                                        {{ billingitem.address }} <span v-show="billingitem.postcode">-
                                            {{ billingitem.postcode }}</span>
                                    </div>
                                </div>
                                <div class="w-1/5 text-right">
                                    <button type="button" class="btn btn-sm btn-primary px-2 rounded"
                                        @click="setBilling(billingitem)"> {{ __('alege') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="flex">
                <div class="w-full">
                    <div class="bg-gray-700 text-white py-3 px-2 mb-2 mt-4 rounded text-uppercase   clearfix searchbar">
                        <i class="fas fa-shipping-fast"></i> {{ __('Date livrare') }}
                    </div>

                    <div class="mt-2 border border-2 rounded border-gray-400 p-2">
                        <div class="flex mt-1">
                            <div class="w-1/5">
                                <label for="shipping_last_name" class="inline-block text-80 pt-2 leading-tight">{{ __('Nume') }}</label>
                            </div>
                            <div class="w-4/5">
                                <input type="text" v-model="orderData.shipping.last_name"
                                    class="w-full form-control form-input form-input-bordered" id="shipping_last_name">
                            </div>
                        </div>
                        <div class="flex mt-1">
                            <div class="w-1/5">
                                <label for="shipping_first_name"
                                    class="inline-block text-80 pt-2 leading-tight">{{ __('Prenume') }}</label>
                            </div>
                            <div class="w-4/5">
                                <input type="text" v-model="orderData.shipping.first_name"
                                    class="w-full form-control form-input form-input-bordered" id="shipping_first_name">
                            </div>
                        </div>
                        <div class="flex mt-1">
                            <div class="w-1/5">
                                <label for="shipping_phone" class="inline-block text-80 pt-2 leading-tight">{{ __('Telefon') }}</label>
                            </div>
                            <div class="w-4/5">
                                <input type="text" v-model="orderData.shipping.phone"
                                    class="w-full form-control form-input form-input-bordered" id="shipping_phone">
                            </div>
                        </div>

                        <div class="flex mt-1">
                            <div class="w-1/5">
                                <label for="shipping_region" class="inline-block text-80 pt-2 leading-tight">{{ __('Judet') }}</label>
                            </div>
                            <div class="w-4/5">
                                <input type="text" v-model="orderData.shipping.region"
                                    class="w-full form-control form-input form-input-bordered" id="shipping_region">
                            </div>
                        </div>
                        <div class="flex mt-1">
                            <div class="w-1/5">
                                <label for="shipping_city" class="inline-block text-80 pt-2 leading-tight">{{ __('Oras') }}</label>
                            </div>
                            <div class="w-4/5">
                                <input type="text" v-model="orderData.shipping.city"
                                    class="w-full form-control form-input form-input-bordered" id="shipping_city">
                            </div>
                        </div>
                        <div class="flex mt-1">
                            <div class="w-1/5">
                                <label for="shipping_address" class="inline-block text-80 pt-2 leading-tight">{{ __('Adresa') }}</label>
                            </div>
                            <div class="w-4/5">
                                <input type="text" v-model="orderData.shipping.address"
                                    class="w-full form-control form-input form-input-bordered" id="shipping_address">
                            </div>
                        </div>
                        <div class="flex mt-1">
                            <div class="w-1/5">
                                <label for="shipping_postcode" class="inline-block text-80 pt-2 leading-tight">{{ __('Cod postal') }}</label>
                            </div>
                            <div class="w-4/5">
                                <input type="text" v-model="orderData.shipping.postcode"
                                    class="w-full form-control form-input form-input-bordered" id="shipping_postcode">
                            </div>
                        </div>
                    </div>

                    <div class="mt-2 border border-2 rounded border-gray-400 p-2" v-show="this.field.user_shipping.length">
                        <div class="bg-gray-400 py-2 px-2 mb-2 mt-1 rounded clearfix">{{ __('Alege o alta adresa de livrare') }}
                        </div>
                        <div class="mb-2 pb-1 border-b border-gray-400" v-for="shippingitem in this.field.user_shipping">
                            <div class="flex align-items-center">
                                <div class="w-4/5 text-80">
                                    <div class="client-name pl-1">{{ shippingitem.first_name }} {{ shippingitem.last_name }} -
                                        {{ shippingitem.phone }}
                                    </div>
                                    <div class="client-address pl-1">{{ shippingitem.region }}, {{ shippingitem.city }},
                                        {{ shippingitem.address }} <span v-show="shippingitem.postcode">-
                                            {{ shippingitem.postcode }}</span>
                                    </div>
                                </div>
                                <div class="w-1/5 text-right">
                                    <button type="button" class="btn btn-sm btn-primary px-2 rounded"
                                        @click="setShipping(shippingitem)">{{ __('alege') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--end invoice & delivery-->

            <div class="product-search">
                <div class="flex">
                    <div class="w-full">
                        <!--filters and searchbox-->
                        <div class="mt-4 mb-4 flex">
                            <div class="w-full bg-gray-700 text-white p-2 rounded text-uppercase   clearfix searchbar"
                                @click="toggleSearchProducts()">
                                <span class="float-left pt-1"><i class="fas fa-search"></i> {{ __('Cauta produse') }}</span>
                                <button type="button" class="float-right text-white p-1 pl-2 pr-2">
                                    <i class="fas fa-angle-up"></i>
                                </button>
                            </div>
                        </div>

                        <div v-show="this.showSearchProducts">
                            <!--searchbox-->
                            <div class="flex">
                                <div class="w-full">
                                    <input v-model="searchTerm"
                                        class="shadow appearance-none border rounded w-full mb-4 py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline text-center"
                                        @keyup="searchProducts()">
                                </div>
                            </div>
                            <!--end searchbox-->

                            <!--products list-->
                            <div class="">
                                <!--hits-->
                                <div>
                                    <div class="grid grid-cols-12" v-for="(item, index) in this.items">
                                        <div class="col-span-1">
                                            <img class="rounded-lg pr-2" :src="item.gallery[0].image_path">
                                        </div>
                                        <div class="col-span-11">
                                            <div class="text-lg mb-1">{{ item.title.ro }}</div>
                                            <div class="text-sm mb-1">{{ item.productID }}
                                            </div>
                                            <div class="w-full mt-1">
                                                <table class="table table-hover table-condensed w-full table-variants">
                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('SKU') }}</th>
                                                            <th>{{ __('Stoc') }}</th>
                                                            <th>{{ __('Pret') }}</th>
                                                            <th>&nbsp;</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="variant in item.variants"
                                                            :class="(variant.in_stock < 1) ? 'bg-red-200' : ''">

                                                            <td width="40%">{{ variant.sku }}</td>
                                                            <td width="20%" style="text-align:center">{{ variant.qty }}</td>
                                                            <td width="20%" style="text-align:center"><span
                                                                    class="text-red-600">{{ variant.price.verbose }}
                                                                    lei</span>
                                                                <span
                                                                    v-show="variant.price_list.price > variant.price.price">|
                                                                    <strike>{{ variant.price_list.price }}</strike> lei</span>
                                                            </td>
                                                            <td width="20%">
                                                                <button type="button"
                                                                    class="btn btn-primary btn-xs rounded p-1 w-full text-sm"
                                                                    v-show="variant.in_stock > 0"
                                                                    @click="addItem(item, variant)">
                                                                    {{ __('adauga') }}
                                                                    <i class="fas fa-plus-circle"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--end hits-->
                                <!--pagination & hitsperpage-->
                                <div class="flex mt-4 mb-5">
                                    <div class="w-full mr-2">
                                    </div>
                                </div>
                                <!--end pagination & hitsperpage-->
                            </div>
                            <!--end products list-->
                        </div>
                    </div>
                </div>


                <div class="flex">
                    <div class="w-full bg-gray-700 text-white py-2 px-2 mb-2 mt-4 rounded text-uppercase   clearfix searchbar">

                        <span class="float-left pt-1 pb-1">
                            <i class="fas fa-list"></i> {{ __('Produse in comanda') }}
                        </span>


                        <!--                        <button type="button" class="float-right text-white p-1 pl-2 pr-2"-->
                        <!--                                v-show="this.orderData.products.length>0" @click="removeAllItems()">-->
                        <!--                            sterge produsele <i class="fas fa-trash-alt"></i>-->
                        <!--                        </button>-->

                    </div>
                </div>

                <div class="flex" v-show="this.orderData.products.length == 0">

                    <div class="border border-2 border-gray-400 shadow p-4 rounded w-full relative">

                        <div class="text-center">

                            <div class="text-center font-bold p-4 rounded mb-3 border border-gray-400 shadow h-100">
                                <div>
                                    <i class="fal fa-exclamation-circle"></i> {{ __('Comanda nu are produse asociate') }}
                                </div>
                                <div class="text-red-500 mt-2">
                                    <i class="fal fa-exclamation-triangle"></i>{{ __('Alegerea unui produs este obligatorie pentru a putea crea o comanda!') }} 
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div v-show="this.orderData.products.length > 0">
                    <draggable v-model="orderData.products" :sort="true" handle=".handleSortable">
                        <div class="flex mb-4 item_offer" v-for="(itemOffer, indexOffer) in this.orderData.products"
                            :key="itemOffer.id">

                            <!--start item element-->
                            <div class="border border-2 border-gray-400 shadow rounded w-full relative">

                                <div class="flex">
                                    <div class="w-full tracking-wide bg-gray-400 p-2 rounded-t mb-2">
                                        <a href="#" class="btn float-left hover:text-danger rounded-full">
                                            <i class="fas fa-arrows-alt handleSortable"></i>
                                        </a>
                                        <span class="float-left pl-2">{{ itemOffer.name }}</span>
                                        <button type="button" class="btn float-right hover:text-danger rounded-full mr-2"
                                            @click="removeItem(itemOffer)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="px-4 pb-4 pt-1">
                                    <div class="flex">
                                        <div class="w-1/6">
                                            <img class="rounded h-20" :src="itemOffer.meta.image">
                                        </div>
                                        <div class="w-5/6 mt-1 md:mt-0 md:ml-6 text-left text-80">

                                            <div class="uppercase tracking-wide text-sm mb-2 ml-4"
                                                v-show="itemOffer.productitem_id == 0">
                                                {{ __('TIP CONFIGURATIE') }}
                                            </div>
                                            <div class="uppercase tracking-wide text-sm mb-2 ml-4">
                                                {{ __('SKU') }} {{ itemOffer.sku }}
                                            </div>
                                            <div class="uppercase tracking-wide text-sm mb-2 ml-4"
                                                v-show="itemOffer.meta.model">
                                                {{ __('Model') }}: {{ itemOffer.meta.model }}
                                            </div>
                                            <div class="uppercase tracking-wide text-sm mb-2 ml-4"
                                                v-show="itemOffer.meta.brand">
                                                {{ __('Brand') }}: {{ itemOffer.meta.brand }}
                                            </div>

                                        </div>

                                    </div>

                                    <div class="mt-2 flex">
                                        <div class="w-full bg-gray-600 text-90 p-2 rounded-t">
                                            <div class="flex text-white font-bold">
                                                <div class="w-2/5 text-uppercase   text-center">{{ __('Pret unitar') }}</div>
                                                <div class="w-2/5 text-uppercase   text-center">{{ __('Nr. unitati') }}</div>
                                                <div class="w-1/5 text-uppercase   text-right">{{ __('Pret') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex">
                                        <div class="w-full bg-gray-400 text-90 p-2 rounded-b">
                                            <div class="flex ">
                                                <div class="w-2/5">
                                                    <div class="mr-3">
                                                        <input type="text" min="1" 
                                                            v-model="itemOffer.price_unit"
                                                            @change="updateItemPrice(itemOffer)"
                                                            class="text-sm w-full shadow appearance-none rounded py-2 text-gray-700 leading-tight focus:outline-none focus:shadow-outline text-center">
                                                    </div>

                                                </div>
                                                <div class="w-2/5 text-uppercase  ">
                                                    <div class="mr-3">
                                                        <input type="number" min="1"
                                                            v-model="itemOffer.quantity" @change="updateQtyPrice(itemOffer)"
                                                            class="text-sm w-full shadow appearance-none rounded py-2 text-gray-700 leading-tight focus:outline-none focus:shadow-outline text-center">
                                                    </div>

                                                </div>

                                                <div class="w-1/5 text-uppercase   text-right font-bold pt-2">
                                                    <span class="pt-4">{{ formatNumber(itemOffer.total) }} lei</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!--end item element-->
                        </div>
                    </draggable>

                    <!--discount, transport, total-->
                    <div class="flex">
                        <div class="border border-2 border-gray-400 shadow rounded w-full relative">
                            <div class="flex px-4 pt-4">
                                <div class="w-full bg-gray-600 text-white px-2 py-1 rounded">
                                    <div class="flex py-2">
                                        <div class="w-1/2 text-uppercase   font-bold">{{ __('Subtotal produse') }}</div>
                                        <div class="w-1/2 text-right font-bold"> {{ formatNumber(this.subtotal_price) }} lei
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="flex px-4 pt-2">
                                <div class="w-full bg-gray-600 text-white px-2 py-1 rounded">
                                    <div class="flex">
                                        <div class="w-10/12 text-uppercase   font-bold pt-2">{{ __('Discount') }}</div>
                                        <div class="w-2/12 text-right font-bold">
                                            <input type="text" v-model.number="orderData.info.discount_value"
                                                class="text-sm w-full shadow appearance-none rounded py-2 text-gray-700 leading-tight focus:outline-none focus:shadow-outline text-center">
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="flex px-4 pt-2">
                                <div class="w-full bg-gray-600 text-white px-2 py-1 rounded">
                                    <div class="flex">
                                        <div class="w-10/12 text-uppercase   font-bold pt-2">{{ __('Cost transport') }}</div>
                                        <div class="w-2/12 text-right font-bold">
                                            <input type="text" v-model.number="orderData.info.shipping_value"
                                                class="text-sm w-full shadow appearance-none rounded py-2 text-gray-700 leading-tight focus:outline-none focus:shadow-outline text-center">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex px-4 pt-2 pb-4">
                                <div class="w-full bg-gray-700 text-white p-2 rounded">
                                    <div class="flex py-2">
                                        <div class="w-1/2 text-uppercase   font-bold">{{ __('Total comanda') }}</div>
                                        <div class="w-1/2 text-right font-bold"> {{ formatNumber(totalOfferValue) }} lei
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end discount, transport, total-->
                </div>
            </div>

        </template>
    </full-width-field>
</template>

<script>

import { FormField, HandlesValidationErrors } from 'laravel-nova';
import draggable from 'vuedraggable';

export default {
    mixins: [FormField, HandlesValidationErrors],

    props: ['resourceName', 'resourceId', 'field', 'user'],


    computed: {
        fieldLabel() {
            // If the field name is purposefully an empty string, then
            // let's show it as such
            if (this.fieldName === '') {
                return ''
            }

            return this.fieldName || this.field.singularLabel || this.field.name
        },

        fieldClasses() {
            return this.fullWidthContent ? 'w-4/5' : 'w-1/2'
        },

        totalOfferValue: function () {
            if (this.orderData.products.length > 0)
                var subtotal_offer_price = this.orderData.products.reduce(function (total, item) {
                    return total + item.total;
                }, 0);
            else {
                var subtotal_offer_price = 0;
            }

            this.subtotal_price = subtotal_offer_price;
            this.total_price = subtotal_offer_price - this.orderData.info.discount_value + this.orderData.info.shipping_value;

            this.orderData.info.subtotal_value = this.subtotal_price;
            this.orderData.info.total_value = this.total_price;

            return this.total_price;
        }
    },

    data() {
        return {
            items: null,
            selectedItems: {},
            orderData: [],
            subtotal_price: 0,
            total_price: 0,
            page: 1,
            show: true,
            showSpecs: false,
            showSearchProducts: false,
            renderComponent: true,
            searchTerm: null,
            debounce: null
        };
    },

    components: {
        draggable
    },

    watch: {
        // whenever orderData changes, this function will run
        'orderData': function (newValue, oldValue) {
            this.value = newValue;
        }
    },

    methods: {
        forceRerender() {
            // Remove my-component from the DOM
            this.renderComponent = true;
        },

        /*
         * Set the initial, internal value for the field.
         */
        setInitialValue() {
            var defaultValue = [];

            if (this.field.orderData) {
                var val = this.field.orderData;
                this.value = val;
            } else {
                this.value = defaultValue;
            }

            this.orderData = this.value;
        },

        /*
         * Toggle specs for selected item
         */
        toggleSpecs() {
            this.showSpecs = !this.showSpecs;
        },

        /*
        * Toggle showSearchProducts
        */
        toggleSearchProducts() {
            this.showSearchProducts = !this.showSearchProducts;
        },

        /**
         * Generate random number between min and max values
         * Is used for grouping elements
         */
        randomInteger(min, max) {
            return Math.floor(Math.random() * (max - min + 1)) + min;
        },

        /*
         * Select Product for the current offer
         */
        addItem(item, variant) {

            var can_change_qty = 1;
            //creez un obiect pe care urmeaza sa-l asignez la field
            const newChild = {
                id: variant.id,
                order_id: parseInt(this.resourceId),
                productitem_id: variant.id,
                parent_item: null,
                itemable_type: '',
                itemable_id: variant.id,
                sku: variant.sku,
                name: item.title + ' - ' + variant.name_ro,
                price_unit: variant.price_selling,
                quantity: 1,
                can_change_qty: can_change_qty,
                total: item.price,
                meta: {
                    'brand': item.brand,
                    'image': item.gallery[0].image_path,
                    'model': item.model,
                    'price_old': item.price_old
                }
            };

            //add to offerslist
            (this.orderData.products).push(newChild);

            //show toasted message
            var toastedMessage = ' Produsul ' + newChild.name + ' a fost adaugat la comanda';
            this.$toasted.show(toastedMessage, {
                type: 'success',
                position: 'top-right',
                fullWidth: false,
                iconPack: 'fontawesome',
                icon: {
                    name: 'fa-check',
                    after: false // this will append the icon to the end of content
                }
            });
        },


        /*
         * Update price
         */
        updateItemPrice(itemOffer) {
            if (itemOffer.price_unit < 0) {
                itemOffer.price_unit = 0;
            }

            itemOffer.price_w_discount = itemOffer.price_unit;
            // itemOffer.discount=0;

            // if (itemOffer.discount>0)
            this.updateDiscountPrice(itemOffer);
        },

        /*
         * Update price value based on quantity
         */
        updateQtyPrice(itemOffer) {
            if (itemOffer.quantity < 1)
                itemOffer.quantity = 1;

            this.updateTotalPrice(itemOffer);
        },

        /*
        * Update price value based on discount
        */
        updateDiscountPrice(itemOffer) {
            if (itemOffer.discount > 100)
                itemOffer.discount = 100;

            if (itemOffer.discount < 0)
                itemOffer.discount = itemOffer.discount * (-1);


            this.updateTotalPrice(itemOffer);
        },

        /*
         * Update price value based on discount
         */
        updateTotalPrice(item) {
            item.total = item.price_unit * item.quantity;
        },

        /*
         * Remove all offer items
         */
        removeAllItems() {
            this.orderData.products = [];

            this.$toasted.show(
                'Produsele au fost sterse',
                {
                    type: 'outline',
                    position: 'top-right',
                    fullWidth: false,
                    iconPack: 'fontawesome',
                    icon: {
                        name: 'fa-trash-alt',
                        after: false // this will append the icon to the end of content
                    }

                });
        },

        /*
         * Remove selected product
         */
        removeItem(key) {
            const index = this.orderData.products.indexOf(key);
            if (index > -1) {
                this.orderData.products.splice(index, 1);
            }
        },

        onUpdate: function (event) {
            this.orderData.products.splice(event.newIndex, 0, this.orderData.products.splice(event.oldIndex, 1)[0]);
        },

        /**
         * Fill the given FormData object with the field's internal value.
         */
        fill(formData) {
            let fillData = JSON.stringify(this.value);
            formData.append(this.field.attribute, fillData || '');
        },

        /**
         * Update the field's internal value.
         */
        handleChange(value) {
            this.value = value;
        },
        searchProducts() {
            clearTimeout(this.debounce);
            this.debounce = setTimeout(() => {
                var self = this;
                if (this.searchTerm) {
                    axios
                        .get(
                            `/concept24/order-edit/search/` + this.searchTerm
                        )
                        .then(function (response) {
                            self.items = response.data.products;
                            //self.items = ;
                        })
                        .catch(function (error) {
                            console.log(error);
                        });
                }
            }, 400)

        },
        /**
         * Format Numbers
         */
        formatNumber(number) {
            return new Intl.NumberFormat('de-DE').format(number);
        },

        getHitBg(item) {
            return '';
        },

        setShipping(item) {
            this.orderData.shipping = {
                'first_name': item.first_name,
                'last_name': item.last_name,
                'phone': item.phone,
                'region': item.region,
                'city': item.city,
                'address': item.address,
                'postcode': item.postcode,
            };
        },

        setBilling(item) {
            this.orderData.billing = {
                'person_type': item.person_type,
                'first_name': item.first_name,
                'company_name': item.company_name,
                'company_cif': item.company_cif,
                'company_regcom': item.company_regcom,
                'last_name': item.last_name,
                'region': item.region,
                'city': item.city,
                'address': item.address,
                'postcode': item.postcode,
            };
        }
    },
}
</script>

<style>
.ais-Hits-item,
.ais-InfiniteHits-item,
.ais-InfiniteResults-item,
.ais-Results-item {
    margin-top: 1rem;
    margin-left: 1rem;
    padding: 1rem;
    width: calc(25% - 1rem);
    border: 1px solid #c4c8d8;
    box-shadow: 0 2px 5px 0 #e3e5ec;
}

.ais-SearchBox-input {
    padding: .5em 1.7rem !important;
    height: 50px !important;
}

.searchbar {
    cursor: pointer;
}

.bg-gray-700 {
    background-color: #4a5568;
}

.bg-gray-600 {
    background-color: #718096;
}

.bg-gray-400 {
    background-color: #cbd5e0;
}

.bg-orange-200 {
    background-color: #feebc8;
}

.bg-orange-300 {
    background-color: #fbd38d;
}

.bg-orange-400 {
    background-color: #f6ad55;
}

.bg-orange-500 {
    background-color: #ed8936;
}

.bg-orange-600 {
    background-color: #dd6b20;
}

.bg-orange-700 {
    background-color: #c05621;
}

.bg-orange-800 {
    background-color: #9c4221;
}

.bg-orange-900 {
    background-color: #7b341e;
}

.bg-red-300 {
    background-color: #feb2b2;
}

.bg-green-200 {
    background-color: #c6f6d5;
}

.bg-green-300 {
    background-color: #9ae6b4;
}

.bg-green-400 {
    background-color: #68d391;
}

.bg-green-500 {
    background-color: #48bb78;
}

.bg-green-600 {
    background-color: #38a169;
}

.bg-green-700 {
    background-color: #2f855a;
}

.bg-blue-200 {
    background-color: #bee3f8;
}

.bg-blue-300 {
    background-color: #90cdf4;
}

.bg-blue-400 {
    background-color: #63b3ed;
}

.bg-blue-500 {
    background-color: #4299e1;
}

.bg-red-800 {
    background-color: #9b2c2c;
}

.text-red-500 {
    color: #f56565;
}

.border-gray-400 {
    border-color: #cbd5e0;
}

.border-gray-700 {
    border-color: #4a5568;
}

.range-input {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    padding: 16px 8px !important;
    width: 120px !important;
    position: relative;
    background-color: #fff;
    border: 1px solid #cbd5e0;
    border-radius: 5px;
    font-size: 12px !important;
}

.range-label {
    padding: 8px 5px;
}

.range-submit {
    padding: 5px 8px;
    height: 100%;
}

.border-gray-500 {
    border-color: #a0aec0;
}

.right-40 {
    right: 40px;
}

.btn {
    @apply font-bold py-2 px-4 rounded;
}

.btn-blue {
    @apply bg-blue-500 text-white;
}

.btn-blue:hover {
    @apply bg-blue-700;
}

.btn-border-primary {
    border-color: #4099de;
}

.fade-enter-active,
.fade-leave-active {
    transition: opacity .2s;
}

.fade-enter,
.fade-leave-to

/* .fade-leave-active below version 2.1.8 */
    {
    opacity: 0;
}

.slide-fade-enter-active {
    transition: all .2s ease;
}

.slide-fade-leave-active {
    transition: all .2s cubic-bezier(1.0, 0.5, 0.8, 1.0);
}

.slide-fade-enter,
.slide-fade-leave-to

/* .slide-fade-leave-active below version 2.1.8 */
    {
    transform: translateX(10px);
    opacity: 0;
}

.bounce-enter-active {
    animation: bounce-in .5s;
}

.bounce-leave-active {
    animation: bounce-in .5s reverse;
}

.bg-gray-bottom {
    background-color: #78787B;
}

.badge {
    text-transform: text-uppercase  ;
    background: #f58120;
    font-weight: bold;
}

.right-0 {
    right: 0
}

.bottom-0 {
    bottom: 0
}

.left-0 {
    left: 0
}

.top-0 {
    top: 0
}

.mt-3 {
    margin-top: 0.75rem;
}

.mt-4 {
    margin-top: 1rem;
}

.mt-5 {
    margin-top: 1.25rem;
}

.mt-6 {
    margin-top: 1.5rem;
}

.mt-8 {
    margin-top: 2rem;
}

.mt-10 {
    margin-top: 2.5rem;
}

.mt-12 {
    margin-top: 3rem;
}

.mt-16 {
    margin-top: 4rem;
}

.mt-20 {
    margin-top: 5rem;
}

.table-variants td {
    font-weight: 300;
    color: var(--90);
    border-top-width: 1px;
    border-bottom-width: 1px;
    border-color: var(--50);
    padding-left: .75rem;
    padding-right: .75rem;
    height: 2.5rem;
}


.ais-Hits-item {
    margin-top: 1rem;
    margin-left: 1rem;
    padding: 1rem;
    width: calc(100% - 1rem);
    border: none !important;
    -webkit-box-shadow: 0 2px 5px 0 #e3e5ec;
    box-shadow: 0 2px 5px 0 #e3e5ec;
}

@keyframes bounce-in {
    0% {
        transform: scale(0);
    }

    50% {
        transform: scale(1.5);
    }

    100% {
        transform: scale(1);
    }

}
</style>
