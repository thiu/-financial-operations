<script setup>
defineProps({
    size: {
        type: Number,
        default: 250
    }
})

</script>

<template>
    <q-img
        :src="!$q.dark.isActive ? '/img/Logotipo_COYDER_RGB_Negativo.png' : '/img/Logotipo_COYDER_RGB_Positivo.png'"
        spinner-color="white"
        :style="`max-width: ${size}px`"
    />
</template>
