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
        :active-color="!$q.dark.isActive ? 'secondary' : 'white'"
        class="text-primary"
    >
        <template v-for="(breadcrumb, i) in links">
            <q-icon
                v-if="i > 0"
                size="1.2em"
                name="arrow_forward"
                :color="!$q.dark.isActive ? 'secondary' : 'white'"
            />
            <template v-if="i < links.length - 1">
                <Link
                    :href="breadcrumb.link ? route(breadcrumb.link) : '#'"
                    :class="!$q.dark.isActive ? 'text-secondary' : 'text-white'"
                    style="font-size:1.2em;"
                >
                    <q-breadcrumbs-el
                        v-if="breadcrumb.label && $q.screen.width > 500"
                        :icon="breadcrumb.icon"
                        :label="breadcrumb.label"
                    />
                    <q-breadcrumbs-el
                        v-else
                        :icon="breadcrumb.icon"
                    />

                </Link>
            </template>
            <q-breadcrumbs-el
                v-else
                style="font-size:1.2em;"
                :icon="breadcrumb.icon"
                :label="breadcrumb.label"
                class="q-mb-xs"
            />
        </template>
    </q-breadcrumbs>
</template>
