<script setup>

import FormComponent  from '@/Pages/Documents/CreditAnalysis/Client/Partials/FormComponent.vue';

import { useCreditAnalysisStore } from '@/Pages/Documents/CreditAnalysis/credit-analysis-store';

const store = useCreditAnalysisStore();

</script>

<template>
        <div class="text-h6 q-mb-sm">ASSALARIADO E FUNCIONÁRIO PÚBLICO</div>

        <form-component
            title="Holerites"    
            subtitle="Dos últimos 3 meses"
            category="pay_stub"
        ></form-component>

        <form-component
            title="Imposto de Renda do último exercício"    
            subtitle="(Inclusive protocolo de entrega)"
            category="income_tax"
        ></form-component>
        
</template>
