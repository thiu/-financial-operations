<script setup>
import { useUserStore } from '@/Pages/Users/user-store';
import { ref } from 'vue';

const store = useUserStore();

defineProps({
    roles: {
        type: Object,
        required: true
    }
})

const submit = () => {
    if(!store.form.hasErrors) {
        if(store.form.id) {
            store.update();
        } else {
            store.store();
        }
    }
}

const isPwd = ref(true);
</script>

<template>

    <q-dialog v-model="store.modal" transition-show="flip-down" transition-hide="rotate" persistent>
        <q-card>
            
            <q-card-section class="row items-center q-pb-none">
                <div class="text-h6">
                    <template v-if="store.form.id">Edição</template> 
                    <template v-else>Cadastro</template> 
                    de Usuário
                </div>
                <q-space />
                <q-btn icon="close" flat round dense v-close-popup />
            </q-card-section>

            <form @submit.prevent="submit">
                <q-card-section>
                    <div class="row">
                        <q-input
                            class="q-px-sm col-12"
                            label="Nome" 
                            v-model="store.form.name"
                            @blur="store.form.validate('name')"
                            :error-message="store.form.errors.name"
                            :error="store.form.invalid('name')"
                            hide-bottom-space
                        />
                        <q-input
                            class="q-px-sm col-12"
                            label="E-mail" 
                            v-model="store.form.email"
                            @blur="store.form.validate('email')"
                            :error-message="store.form.errors.email"
                            :error="store.form.invalid('email')"
                            hide-bottom-space
                        />   
                        <q-input
                            class="q-px-sm col-12"
                            label="Celular" 
                            v-model="store.form.cellphone"
                            @blur="store.form.validate('cellphone')"
                            :error-message="store.form.errors.cellphone"
                            :error="store.form.invalid('cellphone')"
                            hide-bottom-space
                            mask="(##) #####-####"
                        />        
                        <q-input
                            v-if="!store.form.id"
                            class="q-px-sm col-12"
                            label="Senha" 
                            v-model="store.form.password"
                            :type="isPwd ? 'password' : 'text'"
                            @blur="store.form.validate('password')"
                            :error-message="store.form.errors.password"
                            :error="store.form.invalid('password')"
                            hide-bottom-space
                        >
                            <template v-slot:after>
                                <q-icon
                                    dense
                                    :name="isPwd ? 'visibility_off' : 'visibility'"
                                    class="cursor-pointer"
                                    @click="isPwd = !isPwd"
                                />
                            </template>
                        </q-input>
                        <q-checkbox
                            class="q-pt-sm col-12"
                            v-model="store.form.admin"
                            label="Super Admin"
                            color="primary"
                        />
                        <template v-if="!store.form.admin">
                            <q-select
                                class="q-px-sm col-12"
                                label="Permissões Visuais"
                                v-model="store.form.show_roles"
                                multiple
                                :options="roles.filter(v => v.startsWith('sh'))"
                                hide-bottom-space
                            />
                            <q-select
                                class="q-px-sm col-12"
                                label="Permissões de Escrita"
                                v-model="store.form.manage_roles"
                                multiple
                                :options="roles.filter(v => v.startsWith('ma'))"
                                hide-bottom-space
                            />
                        </template>
                    </div>
                </q-card-section>
                
                <q-card-actions align="between" class="q-pt-none q-px-md q-pb-md">

                    <q-btn
                        v-if="!store.form.id"
                        color="secondary"
                        label="Gerar"
                        @click="store.generatePassword(), store.form.validate('password')"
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