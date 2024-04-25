<script setup>
import { useConfigStore } from '@/stores/config';

import Breadcrumbs from '@/Components/Breadcrumbs.vue';

const configStore = useConfigStore()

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
        <div class="col" v-if="title">
            <div class="text-h6">{{ title }}</div>
            <div class="text-subtitle1 text-grey-8" v-if="subtitle">{{ subtitle }}</div>
        </div>
        <breadcrumbs v-else :links="configStore.breadcrumbs"></breadcrumbs>
        <slot name="top"></slot>
    </div>
</template>
