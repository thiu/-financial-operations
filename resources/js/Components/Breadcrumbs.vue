<script setup>

import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Object,
        required: true
    }
})

</script>

<template>
    <q-breadcrumbs
        :active-color="!$q.dark.isActive ? 'red' : 'white'"
        class="text-primary q-gutter-lg text-white" 
    >
        <template v-for="(breadcrumb, i) in links">
            <q-icon
                v-if="i > 0"
                size="1.2em"
                name="arrow_forward"
                color="secondary"
            />
            <template v-if="i < links.length - 1">
                <Link
                    :href="breadcrumb.link ? route(breadcrumb.link) : '#'"
                    class="text-black"
                    style="font-size:0.9em;"
                >
                    <q-breadcrumbs-el
                        :icon="breadcrumb.icon"
                        :label="breadcrumb.label"
                    />
                </Link>
            </template>
            <q-breadcrumbs-el
                v-else
                style="font-size:0.9em;"
                :icon="breadcrumb.icon"
                :label="breadcrumb.label"
                class="q-mb-xs"
            />
        </template>
    </q-breadcrumbs>
</template>

<!-- <script setup>

import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Object,
        required: true
    }
})

</script>

<template>
    <q-breadcrumbs
        class="text-primary"
        :active-color="!$q.dark.isActive ? 'secondary' : 'white'"
    >
        <template v-slot:separator>
            <q-icon
                size="1.2em"
                name="arrow_forward"
                :color="!$q.dark.isActive ? 'secondary' : 'white'"
            />
        </template>
        
        <template v-for="breadcrumb in links">
            <Link :href="breadcrumb.link ? route(breadcrumb.link) : '#'" as="button">
                <q-breadcrumbs-el
                    :icon="breadcrumb.icon"
                    :label="breadcrumb.label" 
                />
            </Link>
        </template>
    </q-breadcrumbs>
</template> -->

