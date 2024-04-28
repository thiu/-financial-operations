<script setup>
import { useCreditAnalysisStore } from '@/Pages/Documents/CreditAnalysis/credit-analysis-store';
import DialogConfirmation from '@/Components/DialogConfirmation.vue';

import { ref } from 'vue';

const store = useCreditAnalysisStore();

const props = defineProps({
    title: {
        type: String,
        required: true
    },
    subtitle: {
        type: String
    },
    category: {
        type: String,
        required: true
    }
})

const formError = ref(false);

const open = ref(false);

const submit = (category) => store.upload(category);

const destroy = (props) => {
    store.delete(props);
    open.value = false;
}

const show = (url) => window.open(url, '_blank');

const reject = (event) => {
    store[props.category].errors.file = event[0].failedPropValidation == 'accept' 
                            ? 'Permitido apenas arquivos .pdf'
                            : 'Máximo de 20MB de arquivos por vez.'
    formError.value = true
}

</script>

<template>
        <form @submit.prevent="submit(category)">
                <q-item v-ripple>
                    <q-item-section avatar top>
                        <q-avatar icon="folder" color="primary" text-color="white" />
                    </q-item-section>

                    <q-item-section>
                        <q-item-label lines="1">{{ title }}</q-item-label>
                        <q-item-label caption>{{ subtitle }}</q-item-label>
                        <q-file
                            :loading="store[category].processing"
                            :disable="store[category].processing"
                            v-model="store[category].files"
                            label="Escolher Arquivos"
                            multiple
                            use-chips
                            append
                            dense
                            class="full-width"
                            :error="formError"
                            :error-message="store[category].errors.file"
                            hide-bottom-space
                            accept=".pdf, application/pdf"
                            @rejected="reject($event)"
                            max-total-size="20971520"
                            @update:model-value="formError = false, store[category].client_id = store.client.id"
                        />
                    </q-item-section>

                    <q-item-section side>
                        <q-btn
                            label="Enviar"
                            color="primary"
                            dense
                            type="submit"
                            :disable="store[category].processing"
                        />
                    </q-item-section>

                </q-item>
        </form>

        <template v-if="store.client">
            <div v-if="store.client[category].length" class="row q-pl-sm text-overline">Documentos Enviados:</div>
                <template v-for="v in store.client[category]">

                    <q-btn-group rounded class="q-ml-sm q-my-xs">
                        <q-btn
                            color="secondary"
                            rounded
                            dense
                            class="q-px-sm"
                            :label="`File #${v.id}`"
                            @click="show(v.url)"
                        >
                            <q-tooltip class="bg-secondary text-body2">
                                Visualizar
                            </q-tooltip>
                        </q-btn>
                        <DialogConfirmation
                            dense
                            icon="delete"
                            :title="`Excluir Arquivo ${v.id}?`"
                            @confirmCallBack="destroy(v.id)"
                            color="negative"
                            tooltip="Excluir"
                            class="q-pr-sm"
                        />
                    </q-btn-group>
                </template>
        </template>
        <q-separator class="q-ma-sm" />
</template>
