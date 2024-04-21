<script setup>
import { useEmployeesStore } from '@/Pages/Employees/employee-store';
import { Money3Component } from 'v-money3'

const store = useEmployeesStore();

defineProps({
    countries: {
        type: Object,
        required: true
    },
    managers: {
        type: Object,
        required: true
    },
    departments: {
        type: Object,
        required: true
    },
    companies: {
        type: Object,
        required: true
    },
    workSchedules: {
        type: Object,
        required: true
    }
})

const config = {
    decimal: ',',
    thousands: '.',
    prefix: 'R$ ',
    precision: 2,
    masked: false
}

const submit = () => {
    if(!store.form.hasErrors) {
        if(store.form.id) {
            store.update();
        } else {
            store.store();
        }
    }
}

const validateManager = () => {
    store.form.manager_id = null
    store.form.hasErrors = false
}

</script>

<template>

    <q-dialog v-model="store.modal" transition-show="flip-down" transition-hide="rotate" persistent :maximized="true">
        <q-card>
            
            <q-card-section class="row items-center q-pb-none">
                <div class="text-h6">
                    <template v-if="store.form.id">Edição</template> 
                    <template v-else>Cadastro</template> 
                    de Colaborador
                </div>
                <q-space />
                <q-btn icon="close" flat round dense v-close-popup />
            </q-card-section>
            
            <form @submit.prevent="submit">
                
                <q-card-section class="row items-center q-pb-none">
                    <q-icon name="account_circle" color="primary" size="sm" left/>
                    <span class="text-subtitle2">Dados Pessoais</span>
                </q-card-section>

                <q-card-section class="q-py-sm">
                    <div class="row">
                        <q-input
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="Nome" 
                            v-model="store.form.name"
                            @blur="store.form.validate('name')"
                            :error-message="store.form.errors.name"
                            :error="store.form.invalid('name')"
                            hide-bottom-space
                        />
                        <q-input
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="Nascimento"
                            v-model="store.form.birthday"
                            mask="##/##/####"
                            @blur="store.form.validate('birthday')"
                            :error-message="store.form.errors.birthday"
                            :error="store.form.invalid('birthday')"
                            hide-bottom-space
                        >
                            <template v-slot:append>
                                <q-icon
                                    name="event"
                                    class="cursor-pointer"
                                >
                                <q-popup-proxy
                                        cover
                                        transition-show="scale"
                                        transition-hide="scale"
                                    >
                                        <q-date
                                            v-model="store.form.birthday"
                                            mask="DD/MM/YYYY"
                                            emit-immediately
                                        >
                                            <div class="row items-center justify-end">
                                                <q-btn
                                                    v-close-popup
                                                    label="Close"
                                                    color="primary"
                                                    flat
                                                />
                                            </div>
                                        </q-date>
                                    </q-popup-proxy>
                                </q-icon>
                            </template>
                        </q-input>
                        <q-input
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="CPF" 
                            v-model="store.form.cpf"
                            @blur="store.form.validate('cpf')"
                            :error-message="store.form.errors.cpf"
                            :error="store.form.invalid('cpf')"
                            hide-bottom-space
                            mask="###.###.###-##"
                        />
                        <q-input
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="RG" 
                            v-model="store.form.rg"
                            @blur="store.form.validate('rg')"
                            :error-message="store.form.errors.rg"
                            :error="store.form.invalid('rg')"
                            hide-bottom-space
                        />
                        <q-input
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="E-mail" 
                            v-model="store.form.email"
                            @blur="store.form.validate('email')"
                            :error-message="store.form.errors.email"
                            :error="store.form.invalid('email')"
                            hide-bottom-space
                        />
                        <q-input
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="Telefone" 
                            v-model="store.form.telephone"
                            mask="(##) ####-####"
                        />
                        <q-input
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="Celular" 
                            v-model="store.form.cellphone"
                            mask="(##) #####-####"
                        />
                        <q-select
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            transition-show="scale"
                            transition-hide="scale"
                            label="Estado Cívil"
                            v-model="store.form.maritial_status"
                            :options="['Solteiro', 'Casado', 'Divorciado', 'Viúvo']"
                            emit-value
                            @blur="store.form.validate('maritial_status')"
                            :error-message="store.form.errors.maritial_status"
                            :error="store.form.invalid('maritial_status')"
                        />
                        <q-input
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="Contato de Emergência" 
                            v-model="store.form.emergency_contact"
                        />
                        <q-input
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="Tel. de Emergência" 
                            v-model="store.form.emergency_telephone"
                            mask="(##) #####-####"
                        />
                        <q-select
                            class="q-px-sm col-12 col-sm-4 col-md-3"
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
                            transition-show="scale"
                            transition-hide="scale"
                        />
                        <q-select
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="Estado"
                            v-model="store.form.state_id"
                            :options="store.states"
                            option-value="id"
                            option-label="name"
                            use-input
                            fill-input
                            hide-selected
                            input-debounce="0"
                            emit-value
                            map-options
                            transition-show="scale"
                            transition-hide="scale"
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
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="Cidade"
                            v-model="store.form.city_id"
                            :options="store.cities"
                            option-value="id"
                            option-label="name"
                            use-input
                            fill-input
                            hide-selected
                            input-debounce="0"
                            emit-value
                            map-options
                            transition-show="scale"
                            transition-hide="scale"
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
                            class="q-px-sm col-12 col-sm-8 col-md-9"
                            label="Endereço" 
                            v-model="store.form.address"
                            @blur="store.form.validate('address')"
                            :error-message="store.form.errors.address"
                            :error="store.form.invalid('address')"
                            hide-bottom-space
                        /> 
                    </div>
                </q-card-section> 

                <q-card-section class="row items-center q-py-none">
                    <q-icon name="description" color="primary" size="sm" left/>
                    <span class="text-subtitle2">Contrato</span>
                </q-card-section>

                <q-card-section class="q-py-sm">
                    <div class="row">
                        <q-input
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="Admissão"
                            v-model="store.form.admission_date"
                            mask="##/##/####"
                            @blur="store.form.validate('admission_date')"
                            :error-message="store.form.errors.admission_date"
                            :error="store.form.invalid('admission_date')"
                        >
                            <template v-slot:append>
                                <q-icon
                                    name="event"
                                    class="cursor-pointer"
                                >
                                <q-popup-proxy
                                        cover
                                        transition-show="scale"
                                        transition-hide="scale"
                                    >
                                        <q-date
                                            v-model="store.form.admission_date"
                                            mask="DD/MM/YYYY"
                                            emit-immediately
                                        >
                                            <div class="row items-center justify-end">
                                                <q-btn
                                                    v-close-popup
                                                    label="Close"
                                                    color="primary"
                                                    flat
                                                />
                                            </div>
                                        </q-date>
                                    </q-popup-proxy>
                                </q-icon>
                            </template>
                        </q-input>
                        <q-select
                            transition-show="scale"
                            transition-hide="scale"
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="Contratação"
                            v-model="store.form.contract"
                            :options="['CLT', 'PJ']"
                            emit-value
                            @blur="store.form.validate('contract')"
                            :error-message="store.form.errors.contract"
                            :error="store.form.invalid('contract')"
                        />
                        <q-select
                            transition-show="scale"
                            transition-hide="scale"
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="Departamento"
                            v-model="store.form.department_id"
                            :options="departments"
                            option-value="id"
                            option-label="description"
                            emit-value
                            map-options
                            @blur="store.form.validate('department_id')"
                            :error-message="store.form.errors.department_id"
                            :error="store.form.invalid('department_id')"
                        />
                        <q-select
                            transition-show="scale"
                            transition-hide="scale"
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            label="Empresa"
                            v-model="store.form.company_id"
                            :options="companies"
                            option-value="id"
                            option-label="name"
                            emit-value
                            map-options
                            @blur="store.form.validate('company_id')"
                            :error-message="store.form.errors.company_id"
                            :error="store.form.invalid('company_id')"
                        />
                        <q-select
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            transition-show="scale"
                            transition-hide="scale"
                            label="Carga Horária"
                            v-model="store.form.work_schedule_id"
                            :options="workSchedules"
                            option-value="id"
                            option-label="description"
                            emit-value
                            map-options
                            @blur="store.form.validate('work_schedule_id')"
                            :error-message="store.form.errors.work_schedule_id"
                            :error="store.form.invalid('work_schedule_id')"
                        />
                        <q-field
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            v-model="store.form.salary"
                            label="Salário"
                            @blur="store.form.validate('salary')"
                            :error-message="store.form.errors.salary"
                            :error="store.form.invalid('salary')"
                        >
                            <template v-slot:control="{ id, floatingLabel, modelValue, emitValue }">
                                <Money3Component
                                    :id="id"
                                    class="q-field__input text-right"
                                    :model-value="modelValue"
                                    @update:model-value="emitValue"
                                    v-bind="config"
                                    v-show="floatingLabel"
                                ></Money3Component>
                            </template>
                        </q-field>
                        <q-field
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            v-model="store.form.additional"
                            label="Adicional"
                        >
                            <template v-slot:control="{ id, floatingLabel, modelValue, emitValue }">
                                <Money3Component
                                    :id="id"
                                    class="q-field__input text-right"
                                    :model-value="modelValue"
                                    @update:model-value="emitValue"
                                    v-bind="config"
                                    v-show="floatingLabel"
                                ></Money3Component>
                            </template>
                        </q-field>
                        <q-field
                            class="q-px-sm col-12 col-sm-4 col-md-3"
                            :model-value="store.payment"
                            label="Remuneração"
                            disabled
                            readonly
                        >
                            <template v-slot:control="{ id, floatingLabel, modelValue, emitValue }">
                                <Money3Component
                                    :id="id"
                                    class="q-field__input text-right"
                                    :model-value="modelValue"
                                    @update:model-value="emitValue"
                                    v-bind="config"
                                    v-show="floatingLabel"
                                ></Money3Component>
                            </template>
                        </q-field>
                    </div>
                    <div class="row">
                        <q-toggle
                            class="q-px-sm col-12 col-sm-4"
                            v-model="store.form.surcharge"
                            label="Sobreaviso"
                        />
                        <q-toggle
                            class="q-px-sm col-12 col-sm-4"
                            v-model="store.form.trust_position"
                            label="Cargo de Confiança"
                        />
                        <q-toggle
                            class="q-px-sm col-12 col-sm-4"
                            v-model="store.form.is_manager"
                            label="Gestor"
                            @update:model-value="validateManager"
                        />
                    </div>
                    <div class="row">
                        <q-select
                            v-if="!store.form.is_manager"
                            class="q-px-sm col-12"
                            label="Gestor"
                            v-model="store.form.manager_id"
                            :options="managers"
                            option-value="id"
                            option-label="name"
                            emit-value
                            map-options
                            @blur="store.form.validate('manager_id')"
                            :error-message="store.form.errors.manager_id"
                            :error="store.form.invalid('manager_id')"
                            transition-show="scale"
                            transition-hide="scale"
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