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

const submit = (category) => store.upload(category);

const destroy = (props) =>  store.delete(props);

const show = (url) => window.open(url, '_blank');

const reject = (event) => {
    store[props.category].errors.file = event[0].failedPropValidation == 'accept' 
                            ? 'Permitido apenas arquivos .pdf'
                            : 'Máximo de 20MB de arquivos por vez.'
    formError.value = true
}

</script>

<template>
        <q-card class="q-my-md q-py-sm">
     
            <q-card-section class="q-pa-none">
                <form @submit.prevent="submit(category)">
                        <q-item v-ripple>
                            <q-item-section avatar>
                                <q-icon
                                    :name="store.client && store[`${category}_files`].length > 0 ? 'check_circle' : 'warning'"
                                    size="xl"
                                    :color="store.client && store[`${category}_files`].length > 0 ? 'positive' : 'negative'"
                                />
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
                                    :error="formError"
                                    :error-message="store[category].errors.file"
                                    hide-bottom-space
                                    accept=".jpg, .pdf, image/*"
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
            </q-card-section> 
            
             <q-card-actions vertical v-if="store.client">
                    <div
                        v-if="store[`${category}_files`].length"
                        class="row q-pl-xs text-overline"
                    >Arquivos Enviados:</div>

                    <div class="row">
                        <template v-for="v in store[`${category}_files`]">
                            <q-btn-group class="q-ma-xs q-pa-none">
                                <q-btn
                                    color="secondary"
                                    dense
                                    :label="`File #${v.id}`"
                                    @click="show(v.s3_path)"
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
                                    class="q-px-none"
                                />
                            </q-btn-group>
                        </template>
                    </div>
            </q-card-actions>  

        </q-card>
</template>
