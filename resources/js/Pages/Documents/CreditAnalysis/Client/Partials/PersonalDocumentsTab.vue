<script setup>
import FormComponent  from '@/Pages/Documents/CreditAnalysis/Client/Partials/FormComponent.vue';
</script>

<template>
    <div class="text-h6 q-mb-sm">DOCUMENTAÇÃO PESSOAL</div>  
              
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
    
</template>
