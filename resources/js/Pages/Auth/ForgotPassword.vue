<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { useForm } from 'laravel-precognition-vue-inertia';
import { useQuasar } from 'quasar';

import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const $q = useQuasar();

const notify = (message, type) => $q.notify({
    progress: true,
    message: message,
    type: type,
    actions: [
        { label: 'fechar', color: 'white', handler: () => {} }
    ]
});

const form = useForm('post', route('password.email'), {
    email: ''
});

const submit = () => {
    form.submit({
        preserveScroll: true,
        onError: () => notify(form.errors.email, 'negative'),
        onSuccess: () => {
            notify('E-mail de redefinição enviado com sucesso', 'positive'),
            form.reset()
        }
    });
};

</script>

<template>
    <div>
        <Head title="Esqueceu a Senha"></Head>

        <div class="row">
            <div class="col text-center">
                <ApplicationLogo></ApplicationLogo>
            </div>
        </div>

        <form @submit.prevent="submit">
            <q-card class="q-pa-md shadow-2 q-my-md" bordered style="min-width: 350px;">
                <q-card-section class="text-center q-pa-sm">
                    <div class="text-grey-9 text-h5 text-weight-bold">Recuperar Acesso</div>
                    <div class="text-grey-8">Encontre sua conta</div>
                </q-card-section>
                <q-card-section class="q-pa-sm">
                    <q-input
                        v-model="form.email"
                        label="E-mail"
                        @blur="form.validate('email')"
                        :error-message="form.errors.email"
                        :error="form.invalid('email')"
                        hide-bottom-space
                    >
                        <template v-slot:label>
                            <div class="row items-center all-pointer-events">
                                <q-icon class="q-mr-xs" color="grey-6" size="24px" name="mail" /> E-mail
                            </div>
                        </template>
                    </q-input>
                </q-card-section>
                <q-card-section class="q-pa-sm">
                    <div class="row">
                        <div class="col text-left">
                            <q-btn
                                type="submit"
                                style="border-radius: 8px;"
                                color="primary"
                                rounded
                                size="md"
                                label="Procurar"
                                no-caps
                            ></q-btn>
                        </div>
                        <div class="col text-right">
                            <Link :href="route('login.form')">
                                <q-btn
                                    type="submit"
                                    style="border-radius: 8px;"
                                    color="secondary"
                                    rounded
                                    size="md"
                                    label="Voltar"
                                    no-caps
                                ></q-btn>
                            </Link>
                        </div>
                    </div>
                </q-card-section>
            </q-card>
        </form>
    </div>
</template>
