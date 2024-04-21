<script setup>
import { useClientContractStore } from '@/Pages/Contracts/Clients/client-contract-store';
import { useForm } from 'laravel-precognition-vue-inertia';

const store = useClientContractStore();

const uploadFiles = (files) => {
    useForm('post', route('contracts.clients.upload'), {
        uploads: files,
        id: store.fileId
    }).submit({
        onError: (props) => store.configStore.notifyErrors(props),
        onSuccess: (res) => {
            store.uploadModal = false;
            store.configStore.notify(res.props.flash.message, 'positive');
        }
    });
}

const onRejected = (rejectedEntries) => {
    store.configStore.notify(`${rejectedEntries.length} arquivo(s) fora do formato permitido`, 'negative');
}
</script>

<template>

    <q-dialog v-model="store.uploadModal" transition-show="flip-down" transition-hide="rotate">
        <q-card>
            <q-uploader
                :factory="uploadFiles"
                label="Upload de Arquivos"
                multiple
                batch
                :loading="true"
                accept="'image/jpeg, .pdf"
                max-total-size="10000000"
                max-files="5"
                no-thumbnails
                @rejected="onRejected"
            />
        </q-card>
    </q-dialog>

</template>