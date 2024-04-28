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
        formRGError: false,
    }),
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