<template>
    <FullWidthField :field="field" :errors="errors" full-width-content="true">

        <template #field >

            <!--invoice & delivery-->
            <div class="flex" v-if="this.orderData.billing.length">
                <div class="w-full">
                    <div class="bg-gray-700 text-white py-3 px-2 mb-2 mt-4 rounded text-uppercase   clearfix searchbar">
                        <i class="fas fa-file-invoice"></i> {{ __('Date facturare') }}
                    </div>

                    <div class="mt-2 border border-2 rounded border-gray-400 p-2" v-if="this.orderData != undefined && this.orderData.billing.length">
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

                    <div class="mt-2 border border-2 rounded border-gray-400 p-2" v-if="this.field.user_billing.length">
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
                <div class="w-full" >
                    <div class="bg-gray-700 text-white py-3 px-2 mb-2 mt-4 rounded text-uppercase   clearfix searchbar">
                        <i class="fas fa-shipping-fast"></i> {{ __('Date livrare') }}
                    </div>

                    <div class="mt-2 border border-2 rounded border-gray-400 p-2" v-if="this.orderData != undefined">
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
                            <div class="w-full bg-gray-700 text-white p-2 rounded text-uppercase   clearfix searchbar">
                                <div class="flex" @click="toggleSearchProducts()">
                                    <span class="float-left w-full pt-1"><i class="fas fa-search"></i> {{ __('Cauta produse') }}</span>
                                    <button type="button" class="float-right text-white p-1 pl-2 pr-2 w-5">
                                        <svg  fill="#fff" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path  d="M177 255.7l136 136c9.4 9.4 9.4 24.6 0 33.9l-22.6 22.6c-9.4 9.4-24.6 9.4-33.9 0L160 351.9l-96.4 96.4c-9.4 9.4-24.6 9.4-33.9 0L7 425.7c-9.4-9.4-9.4-24.6 0-33.9l136-136c9.4-9.5 24.6-9.5 34-.1zm-34-192L7 199.7c-9.4 9.4-9.4 24.6 0 33.9l22.6 22.6c9.4 9.4 24.6 9.4 33.9 0l96.4-96.4 96.4 96.4c9.4 9.4 24.6 9.4 33.9 0l22.6-22.6c9.4-9.4 9.4-24.6 0-33.9l-136-136c-9.2-9.4-24.4-9.4-33.8 0z"/></svg>
                                    </button>
                                </div>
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
                                        <div class="flex">
                                            <div class="w-[90px]">
                                                <img class="rounded-lg pr-2" :src="item.gallery[0].image_path">
                                            </div>
                                            <div class="w-full">
                                                <div class="text-lg mb-1">{{ item.title.ro }}</div>

                                                <div class="w-full mt-1 5">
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
                                                                        class="btn btn-primary btn-xs rounded p-1  text-sm"
                                                                        v-show="variant.in_stock > 0"
                                                                        @click="addItem(item, variant)">
                                                                        <div class="flex">
                                                                        <span class="w-full">{{ __('adauga') }}</span>
                                                                        <svg class="w-5" fill="#fff" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm144 276c0 6.6-5.4 12-12 12h-92v92c0 6.6-5.4 12-12 12h-56c-6.6 0-12-5.4-12-12v-92h-92c-6.6 0-12-5.4-12-12v-56c0-6.6 5.4-12 12-12h92v-92c0-6.6 5.4-12 12-12h56c6.6 0 12 5.4 12 12v92h92c6.6 0 12 5.4 12 12v56z"/></svg>
                                                                        </div>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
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

                <div class="flex" v-if="this.orderData != undefined && this.orderData.products.length == 0">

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

                <div  v-if="this.orderData != undefined && this.orderData.products.length > 0">
                    <draggable v-model="orderData.products" :sort="true" handle=".handleSortable"  @change="log">
                        <div class="flex mb-4 item_offer" v-for="(itemOffer, indexOffer) in this.orderData.products"
                            :key="itemOffer.id">

                            <!--start item element-->
                            <div class="border border-2 border-gray-400 shadow rounded w-full relative">

                                <div class="w-full">
                                    <div class="flex tracking-wide bg-gray-400 p-2 rounded-t mb-2">
                                        <a href="#" class=" handleSortable w-5 btn float-left hover:text-danger rounded-full">
                                            <svg  xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M352.2 425.8l-79.2 79.2c-9.4 9.4-24.6 9.4-33.9 0l-79.2-79.2c-15.1-15.1-4.4-41 17-41h51.2L228 284H127.2v51.2c0 21.4-25.9 32.1-41 17L7 272.9c-9.4-9.4-9.4-24.6 0-33.9L86.2 159.8c15.1-15.1 41-4.4 41 17V228H228V127.2h-51.2c-21.4 0-32.1-25.9-17-41l79.2-79.2c9.4-9.4 24.6-9.4 33.9 0l79.2 79.2c15.1 15.1 4.4 41-17 41h-51.2V228h100.8v-51.2c0-21.4 25.9-32.1 41-17l79.2 79.2c9.4 9.4 9.4 24.6 0 33.9L425.8 352.2c-15.1 15.1-41 4.4-41-17V284H284v100.8h51.2c21.4 0 32.1 25.9 17 41z"/></svg>
<!--                                            <i class="fas fa-arrows-alt handleSortable"></i>-->
                                        </a>
                                        <div class="text-center pl-2 w-full">{{ itemOffer.name }} - {{itemOffer.sku}}</div>
                                        <button type="button" class="w-5 btn float-right hover:text-danger rounded-full mr-2"
                                            @click="removeItem(itemOffer)">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M64 32C28.7 32 0 60.7 0 96L0 416c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-320c0-35.3-28.7-64-64-64L64 32zm79 143c9.4-9.4 24.6-9.4 33.9 0l47 47 47-47c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9l-47 47 47 47c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0l-47-47-47 47c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l47-47-47-47c-9.4-9.4-9.4-24.6 0-33.9z"/></svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="px-4 pb-4 pt-1">
                                    <div class="flex">
                                        <div class="w-[90px]">
                                            <img class="rounded h-20" :src="itemOffer.meta.image">
                                        </div>
                                        <div class="w-5/6 mt-1 md:mt-0 md:ml-6 text-left text-80">

                                            <div class="uppercase tracking-wide text-sm mb-1 ml-3"
                                                v-show="itemOffer.productitem_id == 0">
                                                {{ __('TIP CONFIGURATIE') }}
                                            </div>
                                            <div class="uppercase tracking-wide text-sm mb-1 ml-3">
                                                {{ __('SKU') }} {{ itemOffer.sku }}
                                            </div>
                                            <div class="uppercase tracking-wide text-sm mb-1 ml-3"
                                                v-show="itemOffer.meta.model">
                                                {{ __('Model') }}: {{ itemOffer.meta.model }}
                                            </div>
                                            <div class="uppercase tracking-wide text-sm mb-1 ml-3"
                                                v-show="itemOffer.meta.brand">
                                                {{ __('Brand') }}: {{ itemOffer.meta.brand }}
                                            </div>

                                        </div>

                                    </div>

                                    <div class="mt-2 flex">
                                        <div class="w-full bg-gray-600 text-90 p-2 rounded-t">
                                            <div class="flex text-white font-bold">
                                                <div class="w-[25rem] text-uppercase   text-center">{{ __('Pret unitar') }}</div>
                                                <div class="w-[25rem] text-uppercase   text-center">{{ __('Nr. unitati') }}</div>
                                                <div class="w-full text-uppercase   text-right">{{ __('Pret') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex">
                                        <div class="w-full bg-gray-400 text-90 p-2 rounded-b">
                                            <div class="flex ">
                                                <div class="w-[25rem]">
                                                    <div class="mr-3">
                                                        <input type="text" min="1"
                                                            v-model="itemOffer.price_unit"
                                                            @change="updateItemPrice(itemOffer)"
                                                            class="text-sm w-full shadow appearance-none rounded py-2 text-gray-700 leading-tight focus:outline-none focus:shadow-outline text-center">
                                                    </div>

                                                </div>
                                                <div class="w-[25rem] text-uppercase  ">
                                                    <div class="mr-3">
                                                        <input type="number" min="1"
                                                            v-model="itemOffer.quantity" @change="updateQtyPrice(itemOffer)"
                                                            class="text-sm w-full shadow appearance-none rounded py-2 text-gray-700 leading-tight focus:outline-none focus:shadow-outline text-center">
                                                    </div>

                                                </div>

                                                <div class="w-full text-uppercase   text-right font-bold pt-2">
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
                    <div class="flex" v-if="this.orderData != undefined">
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
                                        <div class="w-full text-uppercase   font-bold pt-2">{{ __('Discount') }}</div>
                                        <div class="w-1/5 text-right font-bold">
                                            <input type="text" v-model.number="orderData.info.discount_value"
                                                class="text-sm w-full shadow appearance-none rounded py-2 text-gray-700 leading-tight focus:outline-none focus:shadow-outline text-center">
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="flex px-4 pt-2">
                                <div class="w-full bg-gray-600 text-white px-2 py-1 rounded">
                                    <div class="flex">
                                        <div class="w-full text-uppercase   font-bold pt-2">{{ __('Cost transport') }}</div>
                                        <div class="w-1/5 text-right font-bold">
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
    </FullWidthField>
</template>

<script>

import { VueDraggableNext } from 'vue-draggable-next'

import FullWidthField from "./FullWidthField.vue";
import { DependentFormField, HandlesValidationErrors } from 'laravel-nova'

export default {
    mixins: [DependentFormField, HandlesValidationErrors],

    props: ['resourceName', 'resourceId', 'field'],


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
        FullWidthField,
        draggable: VueDraggableNext,
    },

    watch: {
        // whenever orderData changes, this function will run
        'orderData': function (newValue, oldValue) {
            this.value = newValue;
        }
    },
    created () {
        this.setInitialValue();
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
                name: item.title.ro,
                price_unit: variant.price_selling.price,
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
            Nova.success(toastedMessage);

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

            Nova.error('Produsele au fost sterse');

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
                            if(response.data.success)
                                Nova.success(response.data.message);
                            else
                                Nova.error(response.data.message);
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
