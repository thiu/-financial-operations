<script setup>
import FormComponent  from '@/Pages/Documents/CreditAnalysis/Client/Partials/FormComponent.vue';
</script>

<template>
     <div class="text-h6 q-mb-sm">RENDA DE ALUGUEL</div>    
    <form-component
        title="Imposto de Renda do último exercício"    
        subtitle="(Inclusive protocolo de entrega)"
        category="rental_income_tax"
    ></form-component>

    <form-component
        title="Contrato de locação em nome do(s) Tomador"  
        category="rental_contract"
    ></form-component>

    <form-component
        title="Extratos bancários da Pessoa Física"    
        subtitle="Ds 6 últimos mese"
        category="rental_bank_statement"
    ></form-component>
</template>
