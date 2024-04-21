<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import { useForm } from 'laravel-precognition-vue-inertia';
import { useQuasar } from 'quasar';

const $q = useQuasar();

import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const notify = (message, type) => $q.notify({
    progress: true,
    message: message,
    type: type,
    actions: [
        { label: 'fechar', color: 'white', handler: () => { /* ... */ } }
    ]
});

const form = useForm('post', route('password.store'), {
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const isPwd = ref(true);
const isPwdConf = ref(true);

const submit = () => {
    form.submit({
        preserveScroll: true,
        onError: () => notify('Campos obrigatórios não preenchidos', 'negative'),
        onFinish: () => form.reset('password', 'password_confirmation')
    });
};

</script>

<template>
    <div>
        <Head title="Resetar Password"></Head>

        <div class="row">
            <div class="col text-center">
                <ApplicationLogo></ApplicationLogo>
            </div>
        </div>

        <form @submit.prevent="submit">
            <q-card class="q-pa-md shadow-2 q-my-md" bordered style="min-width: 350px;">
                <q-card-section class="text-center q-pa-sm">
                    <div class="text-grey-9 text-h5 text-weight-bold">Recuperar Conta</div>
                    <div class="text-grey-8">Redefinir senha de acesso</div>
                </q-card-section>
                <q-card-section class="q-pa-sm">
                    <q-input
                        id="email"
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
                    <q-input
                        id="password"
                        v-model="form.password"
                        :type="isPwd ? 'password' : 'text'"
                        label="Senha"
                        @blur="form.validate('password')"
                        :error-message="form.errors.password"
                        :error="form.invalid('password')"
                        hide-bottom-space
                    >
                        <template v-slot:label>
                            <div class="row items-center all-pointer-events">
                                <q-icon class="q-mr-xs" color="grey-6" size="24px" name="lock" /> Senha
                            </div>
                        </template>
                        <template v-slot:append>
                            <q-icon
                                :name="isPwd ? 'visibility_off' : 'visibility'"
                                class="cursor-pointer"
                                @click="isPwd = !isPwd"
                            />
                        </template>
                    </q-input>
                    <q-input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        :type="isPwdConf ? 'password' : 'text'"
                        label="Confirmar Senha"
                        @blur="form.validate('password')"
                        hide-bottom-space
                    >
                        <template v-slot:label>
                            <div class="row items-center all-pointer-events">
                                <q-icon class="q-mr-xs" color="grey-6" size="24px" name="lock" /> Confirmar Senha
                            </div>
                        </template>
                        <template v-slot:append>
                            <q-icon
                                :name="isPwdConf ? 'visibility_off' : 'visibility'"
                                class="cursor-pointer"
                                @click="isPwdConf = !isPwdConf"
                            />
                        </template>
                    </q-input>
                </q-card-section>
                <q-card-section>
                    <q-btn
                        type="submit"
                        style="border-radius: 8px;"
                        color="primary"
                        rounded
                        size="md"
                        label="Salvar"
                        no-caps
                        class="full-width"
                    ></q-btn>
                </q-card-section>
            </q-card>
        </form>
    </div>
</template>
