<script setup>
import { useDepartmentStore } from '@/Pages/Departments/department-store';
const store = useDepartmentStore();

const submit = () => {
    if(!store.form.hasErrors) {
        if(store.form.id) {
            store.update();
        } else {
            store.store();
        }
    }
}
</script>

<template>

    <q-dialog v-model="store.modal" transition-show="flip-down" transition-hide="rotate" persistent>
        <q-card>
            
            <q-card-section class="row items-center q-pb-none">
                <div class="text-h6">
                    <template v-if="store.form.id">Edição</template> 
                    <template v-else>Cadastro</template> 
                    de Departamento
                </div>
                <q-space />
                <q-btn icon="close" flat round dense v-close-popup />
            </q-card-section>

            <form @submit.prevent="submit">
                <q-card-section class="q-py-sm">
                    <div class="row">
                        <q-input
                            class="q-px-sm col-12"
                            label="Centro de Custo" 
                            v-model="store.form.cost_center"
                            @blur="store.form.validate('cost_center')"
                            :error-message="store.form.errors.cost_center"
                            :error="store.form.invalid('cost_center')"
                            hide-bottom-space
                        />
                        <q-input
                            class="q-px-sm col-12"
                            label="Descrição" 
                            v-model="store.form.description"
                            @blur="store.form.validate('description')"
                            :error-message="store.form.errors.description"
                            :error="store.form.invalid('description')"
                            hide-bottom-space
                        />
                    </div>
                </q-card-section>
                
                <q-card-actions align="right" class="q-pt-none q-pr-md q-pb-md">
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