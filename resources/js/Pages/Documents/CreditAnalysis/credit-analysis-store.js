import { defineStore } from 'pinia';

import { useConfigStore } from '@/stores/config';
import { useForm as inertiaForm } from '@inertiajs/vue3';
import { useForm } from 'laravel-precognition-vue-inertia';

export const useCreditAnalysisStore = defineStore('creditAnalysisStore', {
    state: () => ({
        configStore: useConfigStore(),
        selected: 'Documentação Pessoal',
        clients: [],
        client: null,
        columns: [
            { name: 'name', required: false, label: 'Nome', align: 'center', field: row => row.name, format: val => `${val}`, sortable: true }
        ],
        menus: [
            {
                label: 'Documentos',
                children: [
                    {
                        label: 'Documentação Pessoal',
                        icon: 'badge'
                    },
                    {
                        label: 'Assalariado e Funcionário Público',
                        icon: 'engineering'
                    },
                    {
                        label: 'Empressário',
                        icon: 'supervisor_account'
                    },
                    {
                        label: 'Renda de Aluguel',
                        icon: 'real_estate_agent'
                    },
                    {
                        label: 'Imovel',
                        icon: 'home'
                    }
                ]
            }
        ],
        rg_rne: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'rg_rne',
            client_id: null
        }),
        residential_proof: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'residential_proof',
            client_id: null
        }),
        civil_status: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'civil_status',
            client_id: null
        }),
        pay_stub: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'pay_stub',
            client_id: null
        }),
        income_tax: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'income_tax',
            client_id: null
        }),
        social_contract: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'social_contract',
            client_id: null
        }),
        company_income_tax: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'company_income_tax',
            client_id: null
        }),
        individual_bank_statement: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'individual_bank_statement',
            client_id: null
        }),
        legal_entity_bank_statement: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'legal_entity_bank_statement',
            client_id: null
        }),
        invoicing: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'invoicing',
            client_id: null
        }),
        irpj_dre: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'irpj_dre',
            client_id: null
        }),
        rental_income_tax: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'rental_income_tax',
            client_id: null
        }),
        rental_contract: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'rental_contract',
            client_id: null
        }),
        rental_bank_statement: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'rental_bank_statement',
            client_id: null
        }),
        property_registration: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'property_registration',
            client_id: null
        }),
        iptu: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'iptu',
            client_id: null
        }),
        property_photo: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'property_photo',
            client_id: null
        }),
        cnd: useForm('post', route('documents.credit-analysis.upload'), {
            files: [],
            category: 'cnd',
            client_id: null
        }),
    }),
    getters: {
        rg_rne_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'rg_rne')
                : null
        },
        residential_proof_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'residential_proof')
                : null
        },
        civil_status_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'civil_status')
                : null
        },
        pay_stub_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'pay_stub')
                : null
        },
        income_tax_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'income_tax')
                : null
        },
        social_contract_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'social_contract')
                : null
        },
        company_income_tax_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'company_income_tax')
                : null
        },
        individual_bank_statement_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'individual_bank_statement')
                : null
        },
        legal_entity_bank_statement_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'legal_entity_bank_statement')
                : null
        },
        invoicing_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'invoicing')
                : null
        },
        irpj_dre_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'irpj_dre')
                : null
        },
        rental_income_tax_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'rental_income_tax')
                : null
        },
        rental_contract_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'rental_contract')
                : null
        },
        rental_bank_statement_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'rental_bank_statement')
                : null
        },
        property_registration_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'property_registration')
                : null
        },
        iptu_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'iptu')
                : null
        },
        property_photo_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'property_photo')
                : null
        },
        cnd_files() {
            return this.client
                ? this.client.credit_analysis_documents.filter(v => v.category == 'cnd')
                : null
        },
    },
    actions: {
        upload(category) {
            this.loading = true;
            this[category].submit({
                preserveScroll: true,
                onError: (props) => {
                    this.configStore.notifyErrors(props);
                    this.loading = false;
                },
                onSuccess: (res) => {
                    this.client = res.props.client;
                    this.configStore.notify(res.props.flash.message, 'positive');
                    this[category].reset();
                    this.formRGError = false;
                    this.loading = false;
                }
            });
        },
        delete(id) {
            inertiaForm({}).post(route('documents.credit-analysis.destroy', id), {
                onError: () => Object.values(form.errors).forEach(value => this.configStore.notify(value)),
                onSuccess: (res) => {
                    this.configStore.notify(res.props.flash.message, 'positive');
                    this.client = res.props.client;
                }
            })
        }
    }
})