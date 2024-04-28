<script setup>
import { useCreditAnalysisStore } from '@/Pages/Documents/CreditAnalysis/credit-analysis-store';

import FormComponent  from '@/Pages/Documents/CreditAnalysis/Client/Partials/FormComponent.vue';

const store = useCreditAnalysisStore();

</script>

<template>
        <div class="text-h6 q-mb-sm">DOCUMENTAÇÃO PESSOAL</div>
        
        <q-list bordered padding class="rounded-borders">
            
            <form-component
                title="RG ou RNE em caso de estrangeiro"    
                subtitle="Todos os proponentes envolvidos na operação"
                category="rg_rne"
            ></form-component>

            <form-component
                title="Comprovante de residência atual"    
                subtitle="(Conta de gás, luz ou conta de telefone - validade de 90 dias)"
                category="residential_proof"
            ></form-component>

            <form-component
                title="Certidão de estado cível"    
                subtitle="Todos os proponentes envolvidos na operação."
                category="civil_status"
            ></form-component> 

        </q-list>
</template>
