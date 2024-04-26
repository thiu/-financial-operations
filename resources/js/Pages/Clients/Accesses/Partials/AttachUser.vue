<script setup>
import { useClientAccessStore } from '@/Pages/Clients/Accesses/client-access-store';
import { ref } from 'vue';

const store = useClientAccessStore();

defineProps({})

const submit = () => {
    if(!store.form.hasErrors) {
        store.store();
    }
}

const loading = ref(false);
const text = ref('');

</script>

<template>

    <q-dialog v-model="store.modalAttach" transition-show="flip-down" transition-hide="rotate" persistent>
        <q-card>
            
            <q-card-section class="row items-center q-pb-none">
                <div class="text-h6">
                    Vincular Usuário
                </div>
                <q-space />
                <q-btn icon="close" flat round dense v-close-popup />
            </q-card-section>

            <form @submit.prevent="submit">
                <q-card-section>
                    <div class="row">

                        <q-input
                            debounce="5000"
                            label="Procurar"
                            v-model="store.search"
                            class="q-px-sm col-12"
                            @update:model-value="store.searchUser(store.search)"
                        />

                        <q-select
                            :disable="!store.search"
                            clearable
                            hide-selected
                            input-debounce="0"
                            transition-show="scale"
                            transition-hide="scale"
                            use-input
                            fill-input
                            class="q-px-sm col-12"
                            label="Usuário"
                            :options="store.searchedUsers"
                            option-value="id"
                            option-label="name"
                            emit-value
                            map-options
                            v-model="store.form.user_id"
                            :error-message="store.form.errors.user_id"
                            :error="store.form.invalid('user_id')"
                        >
                            <template v-slot:no-option>
                                <q-item>
                                    <q-item-section class="text-grey">
                                        Nenhum resultado.
                                    </q-item-section>
                                </q-item>
                            </template>    
                        </q-select>
                    </div>
                </q-card-section>
                
                <q-card-actions align="between" class="q-pt-none q-px-md q-pb-md">
                    <q-btn
                        color="primary"
                        label="Salvar"
                        type="submit"
                        :disabled="store.form.processing"
                    />
                </q-card-actions>
            </form>

        </q-card>
    </q-dialog>

</template>