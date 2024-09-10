Nova.booting((Vue, router, store) => {
    Vue.component('full-width-field', require('./components/FullWidthField'))
    Vue.component('index-order-edit', require('./components/IndexField'))
    Vue.component('detail-order-edit', require('./components/DetailField'))
    Vue.component('form-order-edit', require('./components/FormField'))
})
