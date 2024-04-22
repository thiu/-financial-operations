<script setup>

import { useQuasar } from 'quasar';

const props = defineProps({
    title: {
        type: String,
        required: true
    },
    label: {
        type: String
    },
    color: {
        type: String,
        default: 'negative'
    },
    tooltip: {
        type: String
    }
})

const emits = defineEmits(['confirmCallBack', 'cancelCallBack', 'closeCallBack', 'openCallBack'])

const $q = useQuasar();

const confirm = () => {
    $q.dialog({
        title: props.title,
        message: 'Escreva "confirmar" para prosseguir',
        cancel: true,
        persistent: false,
        prompt: {
            model: '',
            isValid: val => val == 'confirmar', 
            type: 'text' 
        },
    }).onOk(() => {
        emits('confirmCallBack', true)
    }).onOk(() => {
        // console.log('>>>> second OK catcher')
    }).onCancel(() => {
        // console.log('>>>> Cancel')
    }).onDismiss(() => {
        // console.log('I am triggered on both OK and Cancel')
    })
};
</script>

<template>
      <q-btn :label="label" :color="color" @click="confirm" >
        <q-tooltip :class="`bg-${color} text-body2`" v-if="tooltip">
            {{ tooltip }}
        </q-tooltip>
    </q-btn>
</template>
