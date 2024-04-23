<script setup>
import { useConfigStore } from '@/stores/config'
import { Link } from '@inertiajs/vue3';

import routes from '@/routes';

import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import LinkItem from '@/Layouts/Partials/LinkItem.vue';

const configStore = useConfigStore();

const toggleLeftDrawer = configStore.toggleLeftDrawer;
</script>

<template>
    <q-drawer
        v-model="configStore.leftDrawerOpen"
        show-if-above
        :class="{ 'bg-grey-1': !$q.dark.isActive }"
        :width="250"
        side="left"
        bordered 
    >
    <div class="row">
        <div class="col text-center q-pa-md">
            <application-logo :size="150"> </application-logo>
        </div>
    </div>

    <q-separator class="q-mx-md"></q-separator>

        <q-scroll-area style="height: calc(100% - 150px)">

            <q-list padding>

                <LinkItem
                    v-for="route in routes"
                    :link="route"
                    @toggleLeftDrawer="toggleLeftDrawer()"
                    :active="configStore.active"
                ></LinkItem>

            </q-list>

        </q-scroll-area>

        <div class="absolute-bottom">
            <q-separator></q-separator>
            <q-card flat>
                <q-item>

                    <Link :href="route('profile.index')" as="button">
                        <q-item-section avatar>
                            <q-avatar @click="$q.screen.width < 1009 ? toggleLeftDrawer() : null">
                                <q-img :src="$page.props.auth.user.s3_signed_photo"/>
                            </q-avatar>
                        </q-item-section>
                    </Link>
                    
                    <q-item-section>
                        <q-item-label>
                            {{ $page.props.auth.user.first_name }} 
                            {{ $page.props.auth.user.last_name }}
                        </q-item-label>
                    </q-item-section>

                    <q-item-section avatar>
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                        >
                        <q-btn 
                            @click="toggleLeftDrawer"
                            flat
                            round
                            dense
                            icon="logout"
                            :class="{
                                'text-black': !$q.dark.isActive,
                                'text-white': $q.dark.isActive,
                            }"
                        /></Link>
                    </q-item-section>
                </q-item>
            </q-card>
        </div>
    </q-drawer>
</template>
