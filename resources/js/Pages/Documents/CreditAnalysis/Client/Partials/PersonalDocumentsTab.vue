<script setup>
import { ref } from 'vue';
import { useForm } from 'laravel-precognition-vue-inertia';

import { useCreditAnalysisStore } from '@/Pages/Documents/CreditAnalysis/credit-analysis-store';
import { useConfigStore } from '@/stores/config';

const configStore = useConfigStore();
const store = useCreditAnalysisStore();

const formRG = useForm('post', route('documents.credit-analysis.upload'), {
    files: [],
    category: 'rg_rne',
    client_id: null
});

const submitRG = () => {
    store.loading = true
    formRG.submit({
        preserveScroll: true,
        onError: (props) => {
            configStore.notifyErrors(props)
            store.loading = false
        },
        onSuccess: (res) => {
            store.client = res.props.client
            configStore.notify(res.props.flash.message, 'positive')
            formRG.reset()
            formRGError.value = false
            store.loading = false
        }
    });
};

const formRGError = ref(false);

const rejected = (event) => {
    formRG.errors.file = event[0].failedPropValidation == 'accept' 
                            ? 'Permitido apenas arquivos .pdf'
                            : 'Máximo de 20MB de arquivos por vez.'
    formRGError.value = true
}

</script>

<template>
        <div class="text-h6 q-mb-sm">DOCUMENTAÇÃO PESSOAL</div>
        
        <q-list bordered padding class="rounded-borders">
            
            <form @submit.prevent="submitRG()">

                <q-item v-ripple>
                    <q-item-section avatar top>
                        <q-avatar icon="folder" color="primary" text-color="white" />
                    </q-item-section>

                    <q-item-section>
                        <q-item-label lines="1">RG ou RNE em caso de estrangeiro</q-item-label>
                        <q-item-label caption>Todos os proponentes envolvidos na operação</q-item-label>
                        <q-file
                            :loading="store.loading"
                            v-model="formRG.files"
                            label="Escolher Arquivos"
                            multiple
                            use-chips
                            append
                            dense
                            class="full-width"
                            :error="formRGError"
                            :error-message="formRG.errors.file"
                            hide-bottom-space
                            accept=".pdf, application/pdf"
                            @rejected="rejected($event)"
                            max-total-size="20971520"
                            @update:model-value="formRGError = false, formRG.client_id = store.client.id"
                        />
                    </q-item-section>

                    <q-item-section side>
                        <q-btn
                            label="Enviar"
                            color="primary"
                            dense
                            type="submit"
                        />
                    </q-item-section>

                </q-item>

                <template  v-if="store.client">
                    <span v-if="store.client.rgs_rnes.length" class="q-pl-sm text-overline">Documentos Enviados:</span>

                    <q-card flat class="q-px-xs">
                        <template v-for="v in store.client.rgs_rnes">
                            <a :href="v" target="_blank">
                                <q-badge
                                    class="q-ma-xs"
                                    outline
                                    color="primary"
                                    label="Visualizar"
                                    icon="person"
                                >
                                    <q-icon
                                        name="download"
                                        size="14px"
                                        class="q-ml-xs"
                                    />
                                </q-badge>
                            </a>
                        </template>
                    </q-card>
                </template>
            </form>

            <q-separator class="q-ma-md" />

            <q-item v-ripple>
                <q-item-section avatar top>
                    <q-avatar icon="folder" color="primary" text-color="white" />
                </q-item-section>

                <q-item-section>
                    <q-item-label lines="1">Comprovante de residência atual</q-item-label>
                    <q-item-label caption>(Conta de gás, luz ou conta de telefone - validade de 90 dias)</q-item-label>
                        <q-file
                            v-model="store.files"
                            label="Escolher Arquivos"
                            multiple
                            use-chips
                            dense
                        />
                </q-item-section> 

                <q-item-section side>
                    <q-icon name="info" color="green" />
                </q-item-section>
            </q-item>
            


            <q-separator class="q-ma-md" />


            <q-item v-ripple>
                <q-item-section avatar top>
                    <q-avatar icon="folder" color="primary" text-color="white" />
                </q-item-section>

                <q-item-section>
                    <q-item-label lines="1">Certidão de estado cível</q-item-label>
                    <q-item-label caption>Todos os proponentes envolvidos na operação.</q-item-label>
                        <q-file
                            v-model="store.files"
                            label="Escolher Arquivos"
                            multiple
                            use-chips
                            dense
                        />
                </q-item-section> 

                <q-item-section side>
                    <q-icon name="info" color="green" />
                </q-item-section>
            </q-item>

        </q-list>
</template>
