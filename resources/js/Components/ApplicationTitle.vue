<script setup>
defineProps({
    title: {
        type: String
    },
    subtitle: {
        type: String
    }
})

</script>

<template>
    <div class="row q-py-sm">
        <div class="col">
            <div class="text-h6">{{ title }}</div>
            <div class="text-subtitle1 text-grey-8" v-if="subtitle">{{ subtitle }}</div>
        </div>
        <slot name="top"></slot>
    </div>
</template>
