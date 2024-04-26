<script setup>

import { useCreditAnalysisStore } from '@/Pages/Documents/CreditAnalysis/credit-analysis-store';

const store = useCreditAnalysisStore();

</script>

<template>
        <div class="text-h6 q-mb-sm">IMÓVEL</div>
        
        <q-list bordered padding class="rounded-borders">

            <q-item v-ripple>
                <q-item-section avatar top>
                    <q-avatar icon="folder" color="primary" text-color="white" />
                </q-item-section>

                <q-item-section>
                    <q-item-label lines="1">Cópia matrícula do imóvel</q-item-label>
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
                    <q-item-label lines="1">IPTU ano Vigente</q-item-label>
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
                    <q-item-label lines="1">Fotos do Imóvel</q-item-label>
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
                    <q-item-label lines="1">CND do condomínio</q-item-label>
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
