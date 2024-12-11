<template>
    <FullWidthField :field="field" :errors="errors" full-width-content="true">
        <template #field>
            <!--invoice-->
            <div class="flex py-3" v-if="Object.keys(this.orderData.billing).length > 0">
                <div class="w-full">
                    <div class="bg-gray-700 text-white py-3 px-2 mb-2 mt-4 text-uppercase clearfix searchbar font-bold uppercase">
                        <span class="px-6"><i class="fas fa-file-invoice"></i> {{ __('Date facturare') }}</span>
                    </div>
                    <div class="mt-2 rounded border-gray-400 px-8">
                        <div v-if="this.orderData.billing.person_type == 'person'">
                            <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                                <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                    <label for="billing_person_type" class="inline-block leading-tight space-x-1">{{ __('Tip persoană') }}</label>
                                </div>
                                <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                    <p class="w-full form-control form-input form-control-bordered" style="padding-top: 7px;" readonly disabled> {{ __('Persoană fizică') }}</p>
                                </div>
                            </div>
                            <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                                <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                    <label for="billing_first_name" class="inline-block leading-tight space-x-1">{{ __('Prenume') }}</label>
                                </div>
                                <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                    <input type="text" v-model="orderData.billing.first_name" class="w-full block form-control form-control-bordered form-input" id="billing_first_name">
                                </div>
                            </div>
                            <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                                <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                    <label for="billing_last_name" class="inline-block leading-tight space-x-1">{{ __('Nume') }}</label>
                                </div>
                                <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                    <input type="text" v-model="orderData.billing.last_name" class="w-full form-control form-input form-input-bordered" id="billing_last_name">
                                </div>
                            </div>
                        </div>
                        <div v-else>
                            <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                                <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                    <label for="billing_person_type" class="inline-block leading-tight space-x-1">{{ __('Tip persoană') }}</label>
                                </div>
                                <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                    <p class="w-full block form-control form-control-bordered form-input" style="padding-top: 7px;"> {{ __('Persoana juridica') }}</p>
                                </div>
                            </div>

                            <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                                <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                    <label for="billing_first_name" class="inline-block leading-tight space-x-1">{{ __('Companie') }}</label>
                                </div>
                                <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                    <input type="text" v-model="orderData.billing.company_name" class="w-full block form-control form-control-bordered form-input" id="company_name">
                                </div>
                            </div>

                            <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                                <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                    <label for="billing_company_cui" class="inline-block leading-tight space-x-1">{{ __('CUI') }}</label>
                                </div>
                                <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                    <input type="text" v-model="orderData.billing.company_cif" class="w-full block form-control form-control-bordered form-input" id="billing_company_cui">
                                </div>
                            </div>

                            <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                                <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                    <label for="billing_company_regcom" class="inline-block leading-tight space-x-1">{{ __('Reg. Com.') }}</label>
                                </div>
                                <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                    <input type="text" v-model="orderData.billing.company_regcom" class="w-full block form-control form-control-bordered form-input" id="billing_company_regcom">
                                </div>
                            </div>

                            <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                                <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                    <label for="billing_company_iban" class="inline-block leading-tight space-x-1">{{ __('Cont IBAN') }}</label>
                                </div>
                                <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                    <input type="text" v-model="orderData.billing.company_iban" class="w-full block form-control form-control-bordered form-input" id="billing_company_iban">
                                </div>
                            </div>

                            <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                                <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                    <label for="billing_company_bank" class="inline-block leading-tight space-x-1">{{ __('Banca') }}</label>
                                </div>
                                <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                    <input type="text" v-model="orderData.billing.company_bank" class="w-full block form-control form-control-bordered form-input" id="billing_company_bank">
                                </div>
                            </div>
                        </div>
                        <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                            <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                <label for="billing_region" class="inline-block leading-tight space-x-1">{{ __('Judet') }}</label>
                            </div>
                            <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                <input type="text" v-model="orderData.billing.region" class="w-full block form-control form-control-bordered form-input pt-7" id="billing_region">
                            </div>
                        </div>
                        <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                            <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                <label for="billing_city" class="inline-block leading-tight space-x-1">{{ __('Oras') }}</label>
                            </div>
                            <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                <input type="text" v-model="orderData.billing.city" class="w-full block form-control form-control-bordered form-input pt-7" id="billing_city">
                            </div>
                        </div>
                        <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                            <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                <label for="billing_address" class="inline-block leading-tight space-x-1">{{ __('Adresa') }}</label>
                            </div>
                            <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                <input type="text" v-model="orderData.billing.address" class="w-full block form-control form-control-bordered form-input pt-7" id="billing_address">
                            </div>
                        </div>
                        <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                            <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                <label for="billing_postcode" class="inline-block leading-tight space-x-1">{{ __('Cod postal') }}</label>
                            </div>
                            <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                <input type="text" v-model="orderData.billing.postcode" class="w-full block form-control form-control-bordered form-input pt-7" id="billing_postcode">
                            </div>
                        </div>
                    </div>

                    <div class="mt-2 rounded border-gray-400 px-8 mb-2 divide-y divide-gray-100 dark:divide-gray-700" v-show="this.field.user_billing.length">
                        <div class="md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0">
                            <div class="w-full md:mt-0 @md/modal:mt-0 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                <label for="billing_postcode" class="inline-block leading-tight space-x-1">{{ __('Alege o alta adresa de facturare') }}</label>
                            </div>
                        </div>
                        <div class="rounded border-gray-400 py-2 divide-y divide-gray-100 dark:divide-gray-700" v-for="billingitem in this.field.user_billing">
                            <div class="md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0">
                                <div class="w-full md:mt-0 @md/modal:mt-0 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                    <div class="client-name" v-if="billingitem.person_type == 'person'">
                                        {{ billingitem.first_name }} {{ billingitem.last_name }}
                                    </div>
                                    <div class="client-name" v-else>{{ billingitem.company_name }} - {{ __('CUI') }}
                                        {{ billingitem.company_cif }}
                                    </div>
                                    <div class="client-address">{{ billingitem.region }}, {{ billingitem.city }},
                                        {{ billingitem.address }} <span v-show="billingitem.postcode">-
                                            {{ billingitem.postcode }}</span>
                                    </div>
                                </div>
                                <div class="w-1/5 text-right">
                                    <button type="button" class="shrink-0 h-9 px-4 focus:outline-none ring-primary-200 dark:ring-gray-600 focus:ring text-white dark:text-gray-800 inline-flex items-center font-bold shadow rounded focus:outline-none ring-primary-200 dark:ring-gray-600 focus:ring bg-primary-500 hover:bg-primary-400 active:bg-primary-600 text-white dark:text-gray-800 inline-flex items-center font-bold px-4 h-9 text-sm shrink-0 h-9 px-4 focus:outline-none ring-primary-200 dark:ring-gray-600 focus:ring text-white dark:text-gray-800 inline-flex items-center font-bold" @click="setBilling(billingitem)"> {{ __('alege') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- end invoice -->

            <!--delivery-->
            <div class="flex py-3">
                <div class="w-full">
                    <div class="bg-gray-700 text-white py-3 px-2 mb-2 mt-4 text-uppercase clearfix searchbar font-bold uppercase">
                        <span class="px-6"><i class="fas fa-file-invoice"></i> {{ __('Date livrare') }}</span>
                    </div>
                    <div class="mt-2 rounded border-gray-400 px-8" v-if="this.orderData != undefined">
                        <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                            <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                <label for="shipping_last_name" class="inline-block leading-tight space-x-1">{{ __('Nume') }}</label>
                            </div>
                            <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                <input type="text" v-model="orderData.shipping.last_name" class="w-full block form-control form-control-bordered form-input" id="shipping_last_name">
                            </div>
                        </div>

                        <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                            <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                <label for="shipping_first_name" class="inline-block leading-tight space-x-1">{{ __('Prenume') }}</label>
                            </div>
                            <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                <input type="text" v-model="orderData.shipping.first_name" class="w-full block form-control form-control-bordered form-input" id="shipping_first_name">
                            </div>
                        </div>

                        <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                            <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                <label for="shipping_phone" class="inline-block leading-tight space-x-1">{{ __('Telefon') }}</label>
                            </div>
                            <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                <input type="text" v-model="orderData.shipping.phone" class="w-full block form-control form-control-bordered form-input" id="shipping_phone">
                            </div>
                        </div>

                        <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                            <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                <label for="shipping_region" class="inline-block leading-tight space-x-1">{{ __('Judet') }}</label>
                            </div>
                            <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                <input type="text" v-model="orderData.shipping.region" class="w-full block form-control form-control-bordered form-input" id="shipping_region">
                            </div>
                        </div>

                        <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                            <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                <label for="shipping_city" class="inline-block leading-tight space-x-1">{{ __('Oras') }}</label>
                            </div>
                            <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                <input type="text" v-model="orderData.shipping.city" class="w-full block form-control form-control-bordered form-input" id="shipping_city">
                            </div>
                        </div>

                        <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                            <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                <label for="shipping_address" class="inline-block leading-tight space-x-1">{{ __('Adresa') }}</label>
                            </div>
                            <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                <input type="text" v-model="orderData.shipping.address" class="w-full block form-control form-control-bordered form-input" id="shipping_address">
                            </div>
                        </div>

                        <div class="space-y-2 md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0 py-2">
                            <div class="w-full md:mt-2 @md/modal:mt-2 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                <label for="shipping_postcode" class="inline-block leading-tight space-x-1">{{ __('Cod postal') }}</label>
                            </div>
                            <div class="w-full space-y-2 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                <input type="text" v-model="orderData.shipping.postcode" class="w-full block form-control form-control-bordered form-input" id="shipping_postcode">
                            </div>
                        </div>
                    </div>

                    <div class="mt-2 rounded border-gray-400 px-8 mb-2 divide-y divide-gray-100 dark:divide-gray-700" v-show="this.field.user_shipping.length">
                        <div class="md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0">
                            <div class="w-full md:mt-0 @md/modal:mt-0 @md/modal:px-8 md:w-1/5 @md/modal:w-1/5">
                                <label for="billing_postcode" class="inline-block leading-tight space-x-1">{{ __('Alege o alta adresa de livrare') }}</label>
                            </div>
                        </div>
                        <div class="rounded border-gray-400 py-2 divide-y divide-gray-100 dark:divide-gray-700" v-for="shippingitem in this.field.user_shipping">
                            <div class="md:flex @md/modal:flex md:flex-row @md/modal:flex-row md:space-y-0 @md/modal:space-y-0">
                                <div class="w-full md:mt-0 @md/modal:mt-0 @md/modal:px-8 md:w-3/5 @md/modal:w-3/5">
                                    <div class="client-name">{{ shippingitem.first_name }} {{ shippingitem.last_name }} -
                                        {{ shippingitem.phone }}
                                    </div>
                                    <div class="client-address">{{ shippingitem.region }}, {{ shippingitem.city }},
                                        {{ shippingitem.address }} <span v-show="shippingitem.postcode">-
                                            {{ shippingitem.postcode }}</span>
                                    </div>
                                </div>
                                <div class="w-1/5 text-right">
                                    <button type="button" class="shrink-0 h-9 px-4 focus:outline-none ring-primary-200 dark:ring-gray-600 focus:ring text-white dark:text-gray-800 inline-flex items-center font-bold shadow rounded focus:outline-none ring-primary-200 dark:ring-gray-600 focus:ring bg-primary-500 hover:bg-primary-400 active:bg-primary-600 text-white dark:text-gray-800 inline-flex items-center font-bold px-4 h-9 text-sm shrink-0 h-9 px-4 focus:outline-none ring-primary-200 dark:ring-gray-600 focus:ring text-white dark:text-gray-800 inline-flex items-center font-bold" @click="setShipping(shippingitem)"> {{ __('alege') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end delivery-->

            <div class="product-search py-3">
                <div class="bg-gray-700 text-white py-3 px-2 mb-2 mt-4 text-uppercase clearfix searchbar font-bold uppercase">
                    <span class="px-6"><i class="fas fa-file-invoice"></i> {{ __('Adaugă produse în comandă') }}</span>
                </div>
                <div class="flex flex-col w-full px-8 py-4 mb-5">
                    <!--searchbox-->
                    <input v-model="searchTerm" class="w-full block form-control form-control-bordered form-input" @keyup="searchProducts()" @blur="handleBlurSearchTerm" placeholder="Caută produse">
                    <!--end searchbox-->

                    <!--products list-->
                    <!--hits-->
                    <div class="form-control-bordered max-h-20 overflow-y-auto">
                        <div v-for="(item, index) in this.items">
                            <!-- <div class="flex"> -->
                            <!-- <div class="w-[90px]">
                                            <img class="rounded-lg pr-2" :src="item.gallery[0].image_path">
                                        </div> -->
                            <!-- <div class="w-full">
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
                                                        <tr v-for="variant in item.variants" :class="(variant.in_stock < 1) ? 'bg-red-200' : ''">
                                                            <td width="40%">{{ variant.sku }}</td>
                                                            <td width="20%" style="text-align:center">{{ variant.qty }}</td>
                                                            <td width="20%" style="text-align:center"><span class="text-red-600">{{ variant.price.verbose }}
                                                                    lei</span>
                                                                <span v-show="variant.price_list.price > variant.price.price">|
                                                                    <strike>{{ variant.price_list.price }}</strike> lei</span>
                                                            </td>
                                                            <td width="20%">
                                                                <button type="button" class="btn btn-primary btn-xs rounded p-1  text-sm" v-show="variant.in_stock > 0" @click="addItem(item, variant)">
                                                                    <div class="flex">
                                                                        <span class="w-full">{{ __('adauga') }}</span>
                                                                        <svg class="w-5" fill="#fff" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                                            <path d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm144 276c0 6.6-5.4 12-12 12h-92v92c0 6.6-5.4 12-12 12h-56c-6.6 0-12-5.4-12-12v-92h-92c-6.6 0-12-5.4-12-12v-56c0-6.6 5.4-12 12-12h92v-92c0-6.6 5.4-12 12-12h56c6.6 0 12 5.4 12 12v92h92c6.6 0 12 5.4 12 12v56z" />
                                                                        </svg>
                                                                    </div>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div> -->
                            <!-- </div> -->
                            <div v-for="variant in item.variants" @click="addItem(item, variant)" class="p-2 cursor-pointer add-variant-to-cart">
                                {{variant.sku}} - {{ item.title.ro }} | Stoc: {{ variant.qty }}
                            </div>
                        </div>
                    </div>
                    <!--end hits-->
                    <!--pagination & hitsperpage-->
                    <!-- <div class="flex mt-4 mb-5">
                        <div class="w-full mr-2">
                        </div>
                    </div> -->
                    <!--end pagination & hitsperpage-->
                    <!--end products list-->

                </div>

                <div class="bg-gray-700 text-white py-3 px-2 mb-2 mt-4 text-uppercase clearfix searchbar font-bold uppercase">
                    <span class="px-6"><i class="fas fa-file-invoice"></i> {{ __('Produse comandate') }}</span>
                    <!--                        <button type="button" class="float-right text-white p-1 pl-2 pr-2"-->
                    <!--                                v-show="this.orderData.products.length>0" @click="removeAllItems()">-->
                    <!--                            sterge produsele <i class="fas fa-trash-alt"></i>-->
                    <!--                        </button>-->
                </div>

                <div class="flex" v-if="this.orderData != undefined && this.orderData.products.length == 0">

                    <div class=" border-gray-400 shadow p-4 rounded w-full relative">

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

                <table class="w-full divide-y divide-gray-100 dark:divide-gray-700" v-if="this.orderData != undefined && this.orderData.products.length > 0">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="text-left o1-px-6 o1-whitespace-nowrap o1-uppercase text-gray-500 text-xxs o1-tracking-wide o1-py-2">
                                <span>Nr. crt</span>
                            </th>
                            <th class="text-left o1-px-6 o1-whitespace-nowrap o1-uppercase text-gray-500 text-xxs o1-tracking-wide o1-py-2">
                                <span>Imagine</span>
                            </th>
                            <th class="text-left o1-px-6 o1-whitespace-nowrap o1-uppercase text-gray-500 text-xxs o1-tracking-wide o1-py-2">
                                <span>Produs</span>
                            </th>
                            <th class="text-left o1-px-6 o1-whitespace-nowrap o1-uppercase text-gray-500 text-xxs o1-tracking-wide o1-py-2">
                                <span>Sku</span>
                            </th>
                            <th class="text-left o1-px-6 o1-whitespace-nowrap o1-uppercase text-gray-500 text-xxs o1-tracking-wide o1-py-2">
                                <span>Cantitate</span>
                            </th>
                            <th class="text-left o1-px-6 o1-whitespace-nowrap o1-uppercase text-gray-500 text-xxs o1-tracking-wide o1-py-2">
                                <span>Preț unitar</span>
                            </th>
                            <th class="text-left o1-px-6 o1-whitespace-nowrap o1-uppercase text-gray-500 text-xxs o1-tracking-wide o1-py-2">
                                <span>Preț total</span>
                            </th>
                            <th class="text-left o1-px-6 o1-whitespace-nowrap o1-uppercase text-gray-500 text-xxs o1-tracking-wide o1-py-2">
                                <span>Acțiune</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody handle=".handle" draggable="tr" class="o1-divide-y o1-divide-gray-100 dark:o1-divide-gray-700">
                        <tr dusk="242-row" class="group" v-for="(itemOffer, indexOffer) in this.orderData.products" :key="itemOffer.id">
                            <td class="o1-px-6 o1-py-2 o1-whitespace-nowrap o1-cursor-pointer dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-900">
                                <div class="text-left">
                                    <span>{{ indexOffer + 1 }}</span>
                                </div>
                            </td>
                            <td class="o1-px-6 o1-py-2 o1-whitespace-nowrap o1-cursor-pointer dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-900">
                                <div class="text-left">
                                    <img class="rounded h-20" :src="itemOffer.meta.image" width="50">
                                </div>
                            </td>
                            <td class="o1-px-6 o1-py-2 o1-whitespace-nowrap o1-cursor-pointer dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-900">
                                <div class="text-left">
                                    <span>{{ itemOffer.name }}</span>
                                </div>
                            </td>
                            <td class="o1-px-6 o1-py-2 o1-whitespace-nowrap o1-cursor-pointer dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-900">
                                <div class="text-left">
                                    <span>{{ itemOffer.sku }}</span>
                                </div>
                            </td>
                            <td class="o1-px-6 o1-py-2 o1-whitespace-nowrap o1-cursor-pointer dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-900">
                                <input type="number" min="1" v-model="itemOffer.quantity" @change="updateQtyPrice(itemOffer)" class="w-full block form-control form-control-bordered form-input text-center">
                            </td>
                            <td class="o1-px-6 o1-py-2 o1-whitespace-nowrap o1-cursor-pointer dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-900">
                                <input type="text" min="1" v-model="itemOffer.price_unit" @change="updateItemPrice(itemOffer)" class="w-full block form-control form-control-bordered form-input text-center">
                            </td>
                            <td class="o1-px-6 o1-py-2 o1-whitespace-nowrap o1-cursor-pointer dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-900">
                                <div class="text-left">
                                    <span class="pt-4">{{ formatNumber(itemOffer.total) }} lei</span>
                                </div>
                            </td>
                            <td class="o1-px-6 o1-py-2 o1-whitespace-nowrap o1-cursor-pointer dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-900" @click="removeItem(indexOffer)">
                                <div class="text-left text-error">
                                    șterge
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!--discount, transport, total-->
                <div v-if="this.orderData != undefined && this.orderData.products.length > 0" class="o1-divide-y">
                    <div class="flex" v-if="this.orderData != undefined">
                        <div class=" border-gray-400 shadow rounded w-full relative">
                            <div class="flex px-4 pt-2">
                                <div class="w-full bg-gray-600 text-white px-2 py-1 rounded">
                                    <div class="flex gap-4">
                                        <label class="w-full text-uppercase text-gray-500 font-bold pt-2 text-right">{{ __('Subtotal produse') }}</label>
                                        <div class="w-1/5 text-right font-bold">
                                            <input type="text" :value="formatNumber(this.subtotal_price) + ' lei'" readonly class="w-full block form-control form-control-bordered form-input text-center">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex px-4 pt-2">
                                <div class="w-full bg-gray-600 text-white px-2 py-1 rounded">
                                    <div class="flex gap-4">
                                        <label class="w-full text-uppercase text-gray-500 font-bold pt-2 text-right">{{ __('Discount') }}</label>
                                        <div class="w-1/5 text-right font-bold">
                                            <input type="number" v-model.number="orderData.info.discount_value" class="w-full block form-control form-control-bordered form-input text-center" step="0.001" @input="formatToThreeDecimals">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex px-4 pt-2">
                                <div class="w-full bg-gray-600 text-white px-2 py-1 rounded">
                                    <div class="flex gap-4">
                                        <div class="w-full text-uppercase text-gray-500 font-bold pt-2 text-right">{{ __('Cost transport') }}</div>
                                        <div class="w-1/5 text-right font-bold">
                                            <input type="text" v-model.number="orderData.info.shipping_value" class="w-full block form-control form-control-bordered form-input text-center">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-end p-4 w-full text-white rounded items-center">
                                <div class="w-full text-uppercase text-gray-500 font-bold text-right">{{ __('Total comanda') }}</div>
                                <div class="w-1/5 text-center font-bold">
                                    {{ formatNumber(totalOfferValue) }} lei
                                </div>
                            </div>

                            <div class="flex flex-end p-4 w-full text-white rounded items-center">
                                <div class="w-full text-uppercase text-gray-500 font-bold text-right">{{ __('Număr produse din comandă') }}</div>
                                <div class="w-1/5 text-center font-bold">
                                    {{ totalQty }}
                                </div>
                            </div>

                            <!-- <div class="flex px-4 pt-2 pb-4">
                                <div class="w-full bg-gray-700 text-white p-2 rounded">
                                    <div class="flex py-2">
                                        <div class="w-1/2 text-uppercase   font-bold">{{ __('Total comanda') }}</div>
                                        <div class="w-1/2 text-right font-bold"> {{ formatNumber(totalOfferValue) }} lei
                                        </div>
                                    </div>

                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
                <!--end discount, transport, total-->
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
            },

            totalQty() {
                //calculate sum of each orderData.product.quantity
                var totalQuantity = 0;

                this.orderData.products.forEach(product => {
                    totalQuantity += product.quantity;
                });

                return totalQuantity;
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
        created() {
            this.setInitialValue();
        },

        methods: {
            formatToThreeDecimals(event) {
                // Get the current input value
                let value = event.target.value;

                // Format the value to 2 decimal points
                value = parseFloat(value).toFixed(3);

                // Update the v-model value
                this.orderData.info.discount_value = parseFloat(value);
            },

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

                console.log(this.field);

                this.orderData = this.value;

                console.log(this.orderData);
            },

            /*
             * Toggle specs for selected item
             */
            toggleSpecs() {
                this.showSpecs = !this.showSpecs;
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
                // daca este deja in comanda, nu-l mai adaug
                if (this.orderData.products.some(e => e.sku === variant.sku)) {
                    Nova.error('Produsul este deja in comanda');
                    return;
                }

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
                    can_change_qty: 1,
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
                this.orderData.products.splice(key, 1);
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

            handleBlurSearchTerm() {
                setTimeout(() => {
                    this.searchTerm = '';
                    this.items = [];
                }, 200);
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
                                if (response.data.success)
                                    Nova.success(response.data.message);
                                else
                                    Nova.error(response.data.message);
                                //self.items = ;
                            })
                            .catch(function (error) {
                                console.log(error);
                            });
                    }
                    else {
                        self.items = [];
                    }
                }, 400)

            },
            /**
             * Format Numbers
             */
            formatNumber(number) {
                return new Intl.NumberFormat('de-DE', {
                    maximumFractionDigits: 2,
                }).format(number);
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

<style scoped>
    .add-variant-to-cart:hover {
        background-color: #f1f1f1;
        color: #1E293B;
    }

    .max-h-20 {
        max-height: 20rem;
    }

    .overflow-y-auto {
        overflow-y: auto;
    }
</style>