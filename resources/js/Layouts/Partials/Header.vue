<script setup>
import { useConfigStore } from '@/stores/config';
import { Link } from '@inertiajs/vue3';

import Breadcrumbs from '@/Components/Breadcrumbs.vue';

const configStore = useConfigStore()

const toggleLeftDrawer = configStore.toggleLeftDrawer;
const toggleDarkMode = configStore.toggleDarkMode;

</script>

<template>
    <q-header reveal elevated class="bg-primary text-white" >
        <q-toolbar class="">
            <q-btn dense flat round icon="menu" @click="toggleLeftDrawer">
            </q-btn>

            <breadcrumbs :links="configStore.breadcrumbs"></breadcrumbs>

            <q-btn flat round dense icon="settings" class="q-ma-sm absolute-right">
                <q-menu>
                    <div class="row no-wrap q-py-sm">

                        <div class="column">
                            <div class="text-h6 q-px-md q-py-sm">Configurações</div>
                            <q-toggle
                                v-model="configStore.darkMode"
                                @click="toggleDarkMode(!configStore.darkMode)"
                                label="Modo Noturno"
                                class="q-pa-none"
                            />
                            
                            <div class="flex justify-center">
                                <Link :href="route('profile.index')" as="button">
                                    <q-btn
                                        v-close-popup
                                        class="q-mx-sm q-px-md"
                                        flat
                                        rounded
                                        dense
                                        color="primary"
                                        label="Perfil"
                                    />
                                </Link>
                            </div>

                        </div>

                        <q-separator vertical inset class="q-mx-sm" />

                        <div class="column items-center q-px-sm">
                            <q-avatar size="72px">
                                <img :src="$page.props.auth.user.avatar">
                            </q-avatar>

                            <Link
                                :href="route('logout')"
                                method="post"
                                as="button"
                            ><q-btn
                                class="q-mt-md q-mb-xs"
                                color="primary"
                                label="Logout"
                                push
                                size="sm"
                                v-close-popup
                            /></Link>

                        </div>
                    </div>
                </q-menu>
            </q-btn>
        </q-toolbar>
    </q-header>
</template>

<style lang="scss">
</style>
