<script setup>
import { useConfigStore } from '@/stores/config';
import { ref } from 'vue';
import { useForm } from 'laravel-precognition-vue-inertia';

const configStore = useConfigStore();

const toggleDarkMode = configStore.toggleDarkMode;

const isPwd = ref(true);
const isPwdNew = ref(true);
const isPwdConf = ref(true);

const form = useForm('put', route('profile.password'), {
    current_password: null,
    password: null,
    password_confirmation: null
})

const submit = () => {
    form.submit({
        preserveScroll: true,
        onError: () => configStore.notify('Campos obrigatórios não preenchidos', 'negative'),
        onSuccess: (res) => {
            configStore.notify(res.props.flash.message, 'positive')
            form.reset()
        }
    });
};

</script>

<template>
    <div class="row q-mb-md">
        <div class="col">
            <div class="text-subtitle1">Configurações</div>
            <div class="text-caption text-grey-8">Preferências de uso e acesso.</div>
        </div>
    </div>

    <div class="row">
        <q-toggle
            v-model="configStore.darkMode"
            @click="toggleDarkMode(!configStore.darkMode)"
            label="Modo Noturno"
         />
    </div>

    <div class="text-subtitle3 text-grey-8 q-mt-md q-mb-sm">Atualizar senha de acesso.</div>

    <form @submit.prevent="submit">
        <div class="row">
            <q-input
                id="current_password"
                :type="isPwd ? 'password' : 'text'"
                label="Senha atual"
                class="full-width"
                v-model="form.current_password"
                @blur="form.validate('current_password')"
                :error-message="form.errors.current_password"
                :error="form.invalid('current_password')"
                hide-bottom-space
            >
                <template v-slot:append>
                    <q-icon
                        :name="isPwd ? 'visibility_off' : 'visibility'"
                        class="cursor-pointer"
                        @click="isPwd = !isPwd"
                    />
                </template>
            </q-input>
            <q-input
                id="password"
                :type="isPwdNew ? 'password' : 'text'"
                label="Nova senha"
                class="full-width"
                v-model="form.password"
                @blur="form.validate('password')"
                :error-message="form.errors.password"
                :error="form.invalid('password')"
                hide-bottom-space
            >
                <template v-slot:append>
                    <q-icon
                        :name="isPwdNew ? 'visibility_off' : 'visibility'"
                        class="cursor-pointer"
                        @click="isPwdNew = !isPwdNew"
                    />
                </template>
            </q-input>
            <q-input
                id="password_confirmation"
                :type="isPwdConf ? 'password' : 'text'"
                label="Confirmar senha"
                class="full-width"
                v-model="form.password_confirmation"
                @blur="form.validate('password_confirmation')"
                :error-message="form.errors.password_confirmation"
                :error="form.invalid('password_confirmation')"
                hide-bottom-space
            >
                <template v-slot:append>
                    <q-icon
                        :name="isPwdConf ? 'visibility_off' : 'visibility'"
                        class="cursor-pointer"
                        @click="isPwdConf = !isPwdConf"
                    />
                </template>
            </q-input>
        </div>
        <div class="row q-mb-sm q-mt-md flex justify-end">
            <q-btn color="primary" label="Salvar" type="submit"/>
        </div>
    </form>

</template>
