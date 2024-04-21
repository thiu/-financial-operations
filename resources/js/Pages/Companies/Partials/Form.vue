<script setup>
import { useCompanyStore } from '@/Pages/Companies/company-store';
const store = useCompanyStore();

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
                    de Empresa
                </div>
                <q-space />
                <q-btn icon="close" flat round dense v-close-popup />
            </q-card-section>

            <form @submit.prevent="submit">
                <q-card-section class="q-py-sm">
                    <div class="row">
                        <q-input
                            class="q-px-sm col-12 col-sm-6"
                            label="Nome" 
                            v-model="store.form.name"
                            @blur="store.form.validate('name')"
                            :error-message="store.form.errors.name"
                            :error="store.form.invalid('name')"
                            hide-bottom-space
                        />
                        <q-input
                            class="q-px-sm col-12 col-sm-6"
                            label="Nome Fantasia" 
                            v-model="store.form.fantasy_name"
                            @blur="store.form.validate('fantasy_name')"
                            :error-message="store.form.errors.fantasy_name"
                            :error="store.form.invalid('fantasy_name')"
                            hide-bottom-space
                        />
                        <q-input
                            class="q-px-sm col-12 col-sm-6"
                            label="CNPJ" 
                            v-model="store.form.cnpj"
                            @blur="store.form.validate('cnpj')"
                            :error-message="store.form.errors.cnpj"
                            :error="store.form.invalid('cnpj')"
                            hide-bottom-space
                            mask="##.###.###/####-##"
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
                        <q-input
                            class="q-px-sm col-12"
                            label="Endereço" 
                            v-model="store.form.address"
                            @blur="store.form.validate('address')"
                            :error-message="store.form.errors.address"
                            :error="store.form.invalid('address')"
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