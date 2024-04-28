<script setup>
import FormComponent  from '@/Pages/Documents/CreditAnalysis/Client/Partials/FormComponent.vue';
</script>

<template>
    <div class="text-h6 q-mb-sm">EMPRESÁRIO</div>    
    <form-component
        title="Contrato Social da empresa"    
        category="social_contract"
    ></form-component>

    <form-component
        title="Imposto de Renda do último exercício"    
        subtitle="(Inclusive protocolo de entrega)"
        category="company_income_tax"
    ></form-component>

    <form-component
        title="Extratos bancários da Pessoa Física"    
        subtitle="Dos 6 últimos meses"
        category="individual_bank_statement"
    ></form-component>

    <form-component
        title="Extratos bancários Pessoa Jurídica"    
        subtitle="Dos 6 últimos meses"
        category="legal_entity_bank_statement"
    ></form-component>

    <form-component
        title="Faturamento últimos 12 (doze) meses"    
        subtitle="Emitida pelo contador"
        category="invoicing"
    ></form-component>

    <form-component
        title="IRPJ ou DRE"    
        category="irpj_dre"
    ></form-component>
</template>
