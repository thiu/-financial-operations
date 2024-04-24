<script setup>
import { useUserStore } from '@/Pages/Users/user-store';
import { ref } from 'vue';

const store = useUserStore();

const submit = () => {
    if(!store.form.hasErrors) {
        store.password();
    }
}

const isPwd = ref(true);
</script>

<template>

    <q-dialog v-model="store.passwordModal" transition-show="flip-down" transition-hide="rotate" persistent>
        <q-card>
            
            <q-card-section class="row items-center q-pb-none">
                <div class="text-h6">
                    Atualizar senha
                </div>
                <q-space />
                <q-btn icon="close" flat round dense v-close-popup />
            </q-card-section>

            <form @submit.prevent="submit">
                <q-card-section>
                    <div class="row">
                        <q-input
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
                    </div>
                </q-card-section>
                
                <q-card-actions align="between" class="q-pt-none q-px-md q-pb-md">
                    <q-btn
                        color="secondary"
                        label="Gerar"
                        @click="store.generatePassword(), store.form.validate('password')"
                    />
                    <q-btn
                        color="primary"
                        label="Salvar"
                        type="submit"
                        :disabled="store.form.processing || !store.form.isDirty"
                    />
                </q-card-actions>
            </form>

        </q-card>
    </q-dialog>

</template>