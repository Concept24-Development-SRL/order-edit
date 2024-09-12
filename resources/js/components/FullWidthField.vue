<template>
    <FieldWrapper>
        <div class="py-3 w-full" :class="fieldClasses">
            <slot name="field" />

            <help-text class="error-text mt-2 text-danger" v-if="showErrors && hasError">
                {{ firstError }}
            </help-text>

            <help-text class="help-text mt-2" v-if="showHelpText"> {{ field.helpText }} </help-text>
        </div>
    </FieldWrapper>
</template>

<script>
// import { HandlesValidationErrors, Errors } from 'laravel-nova'

export default {
    // mixins: [HandlesValidationErrors],

    props: {
        field: { type: Object, required: true },
        fieldName: { type: String },
        showHelpText: { type: Boolean, default: true },
        showErrors: { type: Boolean, default: true },
        fullWidthContent: { type: Boolean, default: false },
    },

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
            return this.fullWidthContent ? 'w-full' : 'w-full'
        },
    },
}
</script>
