<script setup>
import ApplicationTitle from '@/Components/ApplicationTitle.vue';
import { Head  } from '@inertiajs/vue3';
import { ref } from 'vue';

import ProfileTab from './Partials/ProfileTab.vue';
import SettingsTab from './Partials/SettingsTab.vue';

const tab = ref('profile');
const splitterModel = ref(22);

</script>

<template>
    <div>
        <Head title="Perfil"></Head>

        <ApplicationTitle
            title="Perfil"
            subtitle="Gerencie seu perfil, configurações e preferências."
        ></ApplicationTitle>

        <q-separator />

        <q-splitter v-model="splitterModel">

            <template v-slot:before>
                <q-tabs
                    v-model="tab"
                    vertical
                    class="text-primary"
                >
                    <q-tab
                        name="profile"
                        icon="person"
                        label="Perfil"
                    />
                    <q-tab
                        name="settings"
                        icon="settings"
                        :label="$q.screen.width > 1100 ? 'Configurações' : 'Config.'"
                    />
                </q-tabs>
            </template>

            <template v-slot:after>
                <q-tab-panels
                    v-model="tab"
                    animated
                    swipeable
                    vertical
                    transition-prev="jump-up"
                    transition-next="jump-up"
                >

                <q-tab-panel name="profile">
                    <ProfileTab></ProfileTab>
                </q-tab-panel>

                <q-tab-panel name="settings">
                    <SettingsTab></SettingsTab>
                </q-tab-panel>
                
                </q-tab-panels>
            </template>

        </q-splitter>
    </div>
</template>