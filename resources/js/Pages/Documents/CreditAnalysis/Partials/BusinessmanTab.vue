<script setup>

import { useCreditAnalysisStore } from '@/Pages/Documents/CreditAnalysis/credit-analysis-store';

const store = useCreditAnalysisStore();

</script>

<template>
        <div class="text-h6 q-mb-sm">EMPRESÁRIO</div>
        
        <q-list bordered padding class="rounded-borders">

            <q-item v-ripple>
                <q-item-section avatar top>
                    <q-avatar icon="folder" color="primary" text-color="white" />
                </q-item-section>

                <q-item-section>
                    <q-item-label lines="1">Contrato Social da empresa</q-item-label>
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
                    <q-item-label lines="1">Imposto de Renda do último exercício</q-item-label>
                    <q-item-label caption>(Inclusive protocolo de entrega)</q-item-label>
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
                    <q-item-label lines="1">Extratos bancários da Pessoa Física</q-item-label>
                    <q-item-label caption>dos 6 últimos meses</q-item-label>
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
                    <q-item-label lines="1">Extratos bancários Pessoa Jurídica</q-item-label>
                    <q-item-label caption>dos 6 últimos meses</q-item-label>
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
                    <q-item-label lines="1">Faturamento últimos 12 (doze) meses emitida pelo contador</q-item-label>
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
                    <q-item-label lines="1">IRPJ ou DRE</q-item-label>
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
