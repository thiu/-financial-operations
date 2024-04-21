<script setup>
import { ref } from "vue";
import { useForm } from 'laravel-precognition-vue-inertia';
import { useQuasar } from 'quasar';

import { Head, Link, usePage } from '@inertiajs/vue3';
import ApplicationLogo from "@/Components/ApplicationLogo.vue";

const $q = useQuasar();

defineProps({
    canResetPassword: {
        type: Boolean,
    }
});

const notify = (message, type) => $q.notify({
    progress: true,
    message: message,
    type: type,
    actions: [
        { label: 'fechar', color: 'white', handler: () => { /* ... */ } }
    ]
});

const isPwd = ref(true);

const form = useForm('post', route('login'), {
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.submit({
        preserveScroll: true,
        onError: () => Object.values(usePage().props.errors).forEach(value => notify(value, 'negative')),
        onSuccess: () => {
            form.reset()
        }
    });
};
</script>

<template>
    <div>
        <Head title="Log in"></Head>

        <div class="row">
            <div class="col text-center">
                <ApplicationLogo></ApplicationLogo>
            </div>
        </div>

        <form @submit.prevent="submit">
            <q-card class="q-pa-md shadow-2 q-mt-md" bordered style="min-width: 350px;">
                <q-card-section class="text-center q-pa-sm">
                    <div class="text-h5 text-weight-bold">PORTAL</div>
                    <div class="text-grey-7">Entre para acessar sua conta</div>
                </q-card-section>
                <q-card-section class="q-pa-sm">
                    <q-input
                        v-model="form.email"
                        label="E-mail"
                        hide-bottom-space
                    >
                        <template v-slot:label>
                            <div class="row items-center all-pointer-events">
                                <q-icon class="q-mr-xs" color="grey-6" size="24px" name="mail" /> E-mail
                            </div>
                        </template>
                    </q-input>
                    <q-input
                        v-model="form.password"
                        label="Senha"
                        :type="isPwd ? 'password' : 'text'"
                        hide-bottom-space
                    >
                        <template v-slot:label>
                            <div class="row items-center all-pointer-events">
                                <q-icon class="q-mr-xs" color="grey-6" size="24px" name="lock" /> Senha
                            </div>
                        </template>
                        <template v-slot:after>
                            <q-icon
                                dense
                                :name="isPwd ? 'visibility_off' : 'visibility'"
                                class="cursor-pointer"
                                @click="isPwd = !isPwd"
                            />
                        </template>
                    </q-input>
                    <q-checkbox
                        dense
                        v-model="form.remember"
                        label="Lembrar-me"
                        color="red"
                        class="q-mt-md"
                    />
                </q-card-section>
                <q-card-section>
                    <q-btn
                        type="submit"
                        color="primary"
                        rounded
                        size="md"
                        label="Entrar"
                        no-caps
                        class="full-width"
                    ></q-btn>
                </q-card-section>
                <q-card-section class="text-center q-py-none">
                    <div class="text-grey-8">Não lembra sua senha?
                        <Link
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-weight-bold"
                            style="text-decoration: none"
                        >
                            Recuperar.
                        </Link>
                    </div>
                </q-card-section>
            </q-card>
        </form>
    </div>
</template>
