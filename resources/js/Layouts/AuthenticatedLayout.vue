<script setup>
import { onMounted } from 'vue';
import { router } from '@inertiajs/vue3';

import { useConfigStore } from '@/stores/config';

import Drawer from './Partials/Drawer.vue';
import Header from './Partials/Header.vue';

const configStore = useConfigStore()

onMounted(() => {
    if(configStore.darkMode != configStore.q.dark.isActive) {
        configStore.q.dark.toggle()
    }
    router.on('navigate', () => {
        configStore.active = route().current()
    });
});

</script>

<template>
    <q-layout view="lhh LpR lff">
        <Header></Header>

        <Drawer></Drawer>
        <q-page-container>
            <q-page class="q-pa-md" :class="{ 'bg-grey-2': !$q.dark.isActive }">
                <main>
                    <slot></slot>
                </main>
            </q-page>
        </q-page-container>

    </q-layout>
</template>

<style lang="sass">
.body-light 
    color: $red-1
    background-color: $grey-3

</style>
