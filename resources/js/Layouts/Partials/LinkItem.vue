<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    link: {
        type: Object,
        required: true
    },
    active: {
        String,
        required: true
    }
})

const emits = defineEmits(['toggleLeftDrawer'])

</script>

<template>
    <template v-if="link.subtitles.length > 0">
        <q-expansion-item 
            expand-separator
            :icon="link.icon"
            :label="link.title"
            v-if="$page.props.auth.user.roles
                && ($page.props.auth.user.roles.some(arr => link.roles.includes(arr.name))
                    || $page.props.auth.user.roles.some(v => v.name == 'super-admin'))"
        >
            <template v-for="subtitle in link.subtitles">
                <Link
                    v-if="$page.props.auth.user.roles
                    && ($page.props.auth.user.roles.some(arr => subtitle.roles.includes(arr.name))
                        || $page.props.auth.user.roles.some(v => v.name == 'super-admin'))"
                    :href="route(subtitle.route)"
                >
                    <q-item
                        :active="active == subtitle.route"
                        clickable
                        v-ripple
                        @click="$q.screen.width < 1009 ? $emit('toggleLeftDrawer') : null"
                    >
                        <q-item-section avatar>
                            <q-icon :name="subtitle.icon" />
                        </q-item-section>

                        <q-item-section class="flex justify-start">
                            {{ subtitle.name }}
                        </q-item-section>
                    </q-item>
                </Link>
            </template>
        </q-expansion-item>
    </template>
    <Link 
        v-else
        :href="route(link.route)"
    >
        <q-item
            :active="active == link.route"
            clickable
            v-ripple
            @click="$q.screen.width < 1009 ? $emit('toggleLeftDrawer') : null">
            <q-item-section avatar>
                <q-icon :name="link.icon" />
            </q-item-section>

            <q-item-section class="flex justify-start">
                {{ link.title }}
            </q-item-section>
        </q-item>
    </Link>


</template>
