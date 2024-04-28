<script setup>
import FormComponent  from '@/Pages/Documents/CreditAnalysis/Client/Partials/FormComponent.vue';
</script>

<template>
        <div class="text-h6 q-mb-sm">IMÓVEL</div>
              
        <form-component
            title="Cópia matrícula do imóvel"    
            category="property_registration"
        ></form-component>

        <form-component
            title="IPTU ano Vigente"    
            category="iptu"
        ></form-component>

        <form-component
            title="Fotos do Imóvel"    
            category="property_photo"
        ></form-component>

        <form-component
            title="CND do condomínio"    
            category="cnd"
        ></form-component>
        
</template>
