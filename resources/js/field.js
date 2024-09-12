// import FullWidthField from './components/FullWidthField'
import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
    // app.component('full-width-field', FullWidthField)
    app.component('index-order-edit', IndexField)
    app.component('detail-order-edit', DetailField)
    app.component('form-order-edit', FormField)
})
