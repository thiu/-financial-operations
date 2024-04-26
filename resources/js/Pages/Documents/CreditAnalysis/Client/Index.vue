<script setup>
import { Head  } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

import ApplicationTitle from '@/Components/ApplicationTitle.vue';
import PersonalDocumentsTab from './Partials/PersonalDocumentsTab.vue';
import SalariedAndPublicEmployeeTab from './Partials/SalariedAndPublicEmployeeTab.vue';
import BusinessmanTab from './Partials/BusinessmanTab.vue';
import RentalIncomeTab from './Partials/RentalIncomeTab.vue';
import PropertyTab from './Partials/PropertyTab.vue';

import { useCreditAnalysisStore } from '@/Pages/Documents/CreditAnalysis/credit-analysis-store';

const store = useCreditAnalysisStore();

const splitterModel = ref(25);

const props = defineProps({
    canWrite: {
        type: Boolean,
        required: true
    },
    client: {
        type: Object,
        required: true
    },
    breadcrumbs: {
        type: Array,
        required: true
    }
})

onMounted(() => {
    store.configStore.breadcrumbs = props.breadcrumbs;
    store.client = props.client;
});

</script>

<template>
    <div>
        <Head title="Perfil"></Head>

        <ApplicationTitle></ApplicationTitle>

        <q-separator />

        <template v-if="$q.screen.width < 880">
            <q-tree
                :nodes="store.menus"
                node-key="label"
                selected-color="primary"
                v-model:selected="store.selected"
                default-expand-all
                no-selection-unset
            />

            <q-tab-panels
                v-model="store.selected"
                animated
                transition-prev="jump-up"
                transition-next="jump-up"
            >
                <q-tab-panel name="Documentos">
                    <div class="text-h6 q-mb-sm">CHECKLIST ANÁLISE DE CRÉDITO</div>
                    <p>Anexar os documentos que possuir da lista acima.</p>
                </q-tab-panel>

                <q-tab-panel name="Documentação Pessoal">
                    <personal-documents-tab></personal-documents-tab>
                </q-tab-panel>

                <!-- <q-tab-panel name="Assalariado e Funcionário Público">
                    <salaried-and-public-employee-tab></salaried-and-public-employee-tab>
                </q-tab-panel>

                <q-tab-panel name="Empressário">
                    <businessman-tab></businessman-tab>
                </q-tab-panel>

                <q-tab-panel name="Renda de Aluguel">
                    <rental-income-tab></rental-income-tab>
                </q-tab-panel>

                <q-tab-panel name="Imovel">
                    <property-tab></property-tab>
                </q-tab-panel> -->

            </q-tab-panels>
        </template>

        <q-splitter v-else v-model="splitterModel" style="height: auto" >

            <template v-slot:before>
                <q-tree
                    :nodes="store.menus"
                    node-key="label"
                    selected-color="primary"
                    v-model:selected="store.selected"
                    default-expand-all
                    no-selection-unset
                />
            </template>

            <template v-slot:after>
                <q-tab-panels
                    v-model="store.selected"
                    animated
                    transition-prev="jump-up"
                    transition-next="jump-up"
                >
                    <q-tab-panel name="Documentos">
                        <div class="text-h6 q-mb-sm">CHECKLIST ANÁLISE DE CRÉDITO</div>
                        <p>Anexar os documentos que possuir da lista ao lado.</p>
                    </q-tab-panel>
                    
                    <q-tab-panel name="Documentação Pessoal">
                        <personal-documents-tab></personal-documents-tab>
                    </q-tab-panel>

                    <q-tab-panel name="Assalariado e Funcionário Público">
                        <salaried-and-public-employee-tab></salaried-and-public-employee-tab>
                    </q-tab-panel>

                    <q-tab-panel name="Empressário">
                        <businessman-tab></businessman-tab>
                    </q-tab-panel>

                    <q-tab-panel name="Renda de Aluguel">
                        <rental-income-tab></rental-income-tab>
                    </q-tab-panel>
                    
                    <q-tab-panel name="Imovel">
                        <property-tab></property-tab>
                    </q-tab-panel>

                </q-tab-panels>
            </template>
        </q-splitter>

    </div>
</template>