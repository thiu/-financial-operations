<script setup>
import { useClientStore } from '@/Pages/Clients/client-store';
const store = useClientStore();

defineProps({
    countries: {
        type: Array,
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
</script>

<template>

    <q-dialog v-model="store.modal" transition-show="flip-down" transition-hide="rotate" persistent>
        <q-card>
            
            <q-card-section class="row items-center q-pb-none">
                <div class="text-h6">
                    <template v-if="store.form.id">Edição</template> 
                    <template v-else>Cadastro</template> 
                    de Cliente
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
                            class="q-px-sm col-12 col-md-6"
                            label="CNPJ" 
                            v-model="store.form.cnpj"
                            @blur="store.form.validate('cnpj')"
                            :error-message="store.form.errors.cnpj"
                            :error="store.form.invalid('cnpj')"
                            hide-bottom-space
                            mask="##.###.###/####-##"
                        />
                        <q-input
                            class="q-px-sm col-12 col-md-6"
                            label="Contato" 
                            v-model="store.form.contact"
                            @blur="store.form.validate('contact')"
                            :error-message="store.form.errors.contact"
                            :error="store.form.invalid('contact')"
                            hide-bottom-space
                        />
                        <q-input
                            class="q-px-sm col-12 col-md-6"
                            label="E-mail" 
                            v-model="store.form.email"
                            @blur="store.form.validate('email')"
                            :error-message="store.form.errors.email"
                            :error="store.form.invalid('email')"
                            hide-bottom-space
                        />
                        <q-input
                            class="q-px-sm col-12 col-md-6"
                            label="Telefone" 
                            v-model="store.form.telephone"
                            @blur="store.form.validate('telephone')"
                            :error-message="store.form.errors.telephone"
                            :error="store.form.invalid('telephone')"
                            hide-bottom-space
                            mask="(##) ####-####"
                        />
                        <q-input
                            class="q-px-sm col-12 col-md-6"
                            label="Celular" 
                            v-model="store.form.cellphone"
                            @blur="store.form.validate('cellphone')"
                            :error-message="store.form.errors.cellphone"
                            :error="store.form.invalid('cellphone')"
                            hide-bottom-space
                            mask="(##) #####-####"
                        />
                        <q-select
                            transition-show="scale"
                            transition-hide="scale"
                            class="q-px-sm col-12 col-md-6"
                            label="País"
                            v-model="store.form.country_id"
                            :options="countries"
                            option-value="id"
                            option-label="name"
                            emit-value
                            map-options
                            @blur="store.searchStates(store.form.country_id), store.form.validate('country_id')"
                            :error-message="store.form.errors.country_id"
                            :error="store.form.invalid('country_id')"
                        />
                        <q-select
                            class="q-px-sm col-12 col-md-6"
                            transition-show="scale"
                            transition-hide="scale"
                            label="Estado"
                            use-input
                            fill-input
                            hide-selected
                            input-debounce="0"
                            :options="store.states"
                            option-value="id"
                            option-label="name"
                            emit-value
                            map-options
                            v-model="store.form.state_id"
                            @filter="store.filterStates"
                            @blur="store.searchCities(store.form.state_id), store.form.validate('state_id')"
                            :error-message="store.form.errors.state_id"
                            :error="store.form.invalid('state_id')"
                        >
                            <template v-slot:no-option>
                                <q-item>
                                    <q-item-section class="text-grey">
                                        Nenhum resultado.
                                    </q-item-section>
                                </q-item>
                            </template>    
                        </q-select>
                        <q-select
                            class="q-px-sm col-12 col-md-6"
                            transition-show="scale"
                            transition-hide="scale"
                            label="Cidade"
                            use-input
                            fill-input
                            hide-selected
                            input-debounce="0"
                            :options="store.cities"
                            option-value="id"
                            option-label="name"
                            emit-value
                            map-options
                            v-model="store.form.city_id"
                            @filter="store.filterCities"
                            @blur="store.form.validate('city_id')"
                            :error-message="store.form.errors.city_id"
                            :error="store.form.invalid('city_id')"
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