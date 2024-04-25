<script setup>
import { usePage, useForm as inertiaForm } from '@inertiajs/vue3';
import { useForm } from 'laravel-precognition-vue-inertia';
import { ref } from 'vue';

import { useConfigStore } from '@/stores/config';
import DialogConfirmation from '@/Components/DialogConfirmation.vue';

const configStore = useConfigStore();

const form = useForm('post', route('profile.update'), {
    name: usePage().props.auth.user.name,
    cellphone: usePage().props.auth.user.cellphone,
    file: null,
    _method: 'put'
});

const options = [
    'Masculino', 'Feminino', 'Neutro'
];

const submit = () => {
    form.submit({
        preserveScroll: true,
        onError: () => configStore.notify('Campos obrigatórios não preenchidos', 'negative'),
        onSuccess: (res) => {
            configStore.notify(res.props.flash.message, 'positive')
            form.reset('file')
            fileError.value = false
        }
    });
};

const confirmation = () => {
    const formDestoy = inertiaForm({});
    formDestoy.post(route('profile.destroy.photo'), {
        onError: () => Object.values(form.errors).forEach(value => configStore.notify(value)),
        onSuccess: (res) => configStore.notify(res.props.flash.message, 'positive')
    });
};

const fileError = ref(false);

const rejected = (event) => {
    form.errors.file = configStore.rejectFile(event)
    fileError.value = true
}


</script>

<template>
    <div class="row q-mb-md">
        <div class="col">
            <div class="text-subtitle1">Perfil</div>
            <div class="text-caption text-grey-8">Informações pessoais</div>
        </div>
    </div>
    
    <form @submit.prevent="submit">
        <div class="row">
            <div class="col-xs-12 col-sm-3 flex justify-center q-mb-sm">
                <q-avatar rounded size="85px" >
                    <q-img
                        :src="$page.props.auth.user.avatar"
                        spinner-color="white"
                    >
                        <template v-slot:loading>
                            <q-spinner-ios />
                        </template>
                      </q-img>
                </q-avatar>
            </div>
            <div class="col-xs-12 col-sm-9">
                <div class="row">
                    <q-file
                        clearable
                        dense
                        v-model="form.file"
                        label="Foto de Perfil"
                        class="full-width"
                        :error="fileError"
                        :error-message="form.errors.file"
                        hide-bottom-space
                        accept=".jpg, image/*"
                        max-file-size="2000000"
                        @rejected="rejected($event)"
                        @update:model-value="fileError = false"
                    >
                    <template v-slot:append>
                        <q-icon name="attachment"/>
                    </template>
                </q-file>
                </div>
                <div class="row flext justify-end q-mt-sm" v-if="$page.props.auth.user.photo">
                    <DialogConfirmation
                        dense
                        flat
                        title="Excluir foto de perfil?"
                        label="Remover"
                        @confirmCallBack="confirmation()"
                    ></DialogConfirmation>
                </div>
            </div>
        </div>
        <q-input
            v-model="form.name"
            label="Nome Completo"
            class="full-width q-mb-sm"
            @blur="form.validate('name')"
            :error-message="form.errors.name"
            :error="form.invalid('name')"
            hide-bottom-space
        /> 
        <q-input
            label="Celular" 
            v-model="form.cellphone"
            class="full-width q-mb-sm"
            @blur="form.validate('cellphone')"
            :error-message="form.errors.cellphone"
            :error="form.invalid('cellphone')"
            hide-bottom-space
            mask="(##) #####-####"
        />  
        <q-input
            :model-value="$page.props.auth.user.email"
            label="E-mail"
            class="full-width q-mb-sm"
            :disable="true"
            hide-bottom-space
        />
        <div class="row q-mb-sm q-mt-md flex justify-end">
            <q-btn
                color="primary"
                label="Salvar"
                type="submit"
                :disabled="form.hasErrors || form.processing || !form.isDirty"
            />
        </div>
    </form>
</template>
