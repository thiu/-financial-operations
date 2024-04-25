<script setup>

import { useCreditAnalysisStore } from '@/Pages/Documents/CreditAnalysis/credit-analysis-store';

const store = useCreditAnalysisStore();

</script>

<template>
        <div class="text-h6 q-mb-sm">DOCUMENTAÇÃO PESSOAL</div>
        
        <q-list bordered padding class="rounded-borders">

            <q-item v-ripple>
                <q-item-section avatar top>
                    <q-avatar icon="folder" color="primary" text-color="white" />
                </q-item-section>

                <q-item-section>
                    <q-item-label lines="1">RG ou RNE em caso de estrangeiro</q-item-label>
                    <q-item-label caption>Todos os proponentes envolvidos na operação</q-item-label>
                    <q-file
                        v-model="store.files"
                        label="Escolher Arquivos"
                        multiple
                        use-chips
                        dense
                    />
                </q-item-section>

                <q-item-section side>
                    <q-btn label="Enviar" color="primary" dense @click="store.upload()" />
                </q-item-section>
            </q-item>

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
