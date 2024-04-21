<script setup>
import { useEmployeesStore } from '@/Pages/Employees/employee-store';

const store = useEmployeesStore();

defineProps({
    banks: {
        type: Object,
        required: true
    }
});

const submit = () => {
    if(!store.form.hasErrors) {
        store.updateBanks();
    }
};

const addBank = (employee_id) => {
    store.form.bank_accounts.push({
        id: null,
        bank_id: null,
        account: null,
        agency: null,
        pix: null,
        employee_id: employee_id
    })
};

const removeBank = (i) => store.form.bank_accounts.splice(i, 1);

</script>

<template>

    <q-dialog v-model="store.bankModal" transition-show="flip-down" transition-hide="rotate" persistent>
        <q-card>
            
            <q-card-section class="row items-center q-pb-none">
                <div class="text-h6">
                    Contas Bancárias
                </div>
                <q-space />
                <q-btn icon="close" flat round dense v-close-popup />
            </q-card-section>
            
            <form @submit.prevent="submit">

                <q-card
                    class="q-ma-md bg-grey-1"
                    flat
                    bordered
                    v-for="(account, i) in store.form.bank_accounts"
                >
                    <q-card-section class="row items-center q-pt-sm q-pb-none">
                        <div class="text-subtitle2">
                            Conta {{ i+1 }}
                        </div>
                        <q-space />
                        <q-btn icon="delete" flat round dense color="primary" @click="removeBank(i)" />
                    </q-card-section>
                    <q-card-section class="q-py-sm">
                        <div class="row">
                            <q-select
                                class="q-px-sm col-12 col-sm-6"
                                label="Banco"
                                v-model="store.form.bank_accounts[i].bank_id"
                                :options="banks"
                                option-value="id"
                                option-label="name"
                                emit-value
                                map-options
                                transition-show="scale"
                                transition-hide="scale"
                            />
                            <q-input
                                class="q-px-sm col-12 col-sm-6"
                                label="Agência" 
                                v-model="store.form.bank_accounts[i].agency"
                                hide-bottom-space
                            />
                            <q-input
                                class="q-px-sm col-12 col-sm-6"
                                label="Conta" 
                                v-model="store.form.bank_accounts[i].account"
                                hide-bottom-space
                            />
                            <q-input
                                class="q-px-sm col-12 col-sm-6"
                                label="PIX" 
                                v-model="store.form.bank_accounts[i].pix"
                                hide-bottom-space
                            />
                        </div>
                    </q-card-section> 
                </q-card>
                
                <q-card-actions align="between" class="q-pt-none q-pr-md q-pb-md">
                    <q-btn
                        class="q-ml-sm"
                        color="secondary"
                        label="Adicionar"
                        @click="addBank(store.form.id)"
                    />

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