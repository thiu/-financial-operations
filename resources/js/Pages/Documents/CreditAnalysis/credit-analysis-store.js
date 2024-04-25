import { defineStore } from 'pinia'

import { useConfigStore } from '@/stores/config';

export const useCreditAnalysisStore = defineStore('creditAnalysisStore', {
    state: () => ({
        configStore: useConfigStore(),
        selected: 'Documentação Pessoal',
        clients: [],
        visibleColumns: ['name', 'actions'],
        columns: [
            { name: 'name', required: false, label: 'Nome', align: 'center', field: row => row.name, format: val => `${val}`, sortable: true },
            { name: 'actions', label: '', align: 'center' },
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
        files: []
    }),
    actions: {
    }
})