import { defineStore } from 'pinia'
import axios from 'axios';
import { useForm } from 'laravel-precognition-vue-inertia';

import { useConfigStore } from '@/stores/config';

export const useCompanyStore = defineStore('companyStore', {
    state: () => ({
        configStore: useConfigStore(),
        data: [],
        isFullscreen: false,
        modal: false,
        visibleColumns: ['name', 'fantasy_name', 'cnpj', 'actions'],
        columns: [
            { name: 'actions', label: '', align: 'center' },
            { name: 'name', required: false, label: 'Razão Social', align: 'center', field: row => row.name, format: val => `${val}`, sortable: true },
            { name: 'fantasy_name', required: false, label: 'Nome Fantasia', align: 'center', field: row => row.fantasy_name, format: val => `${val}`, sortable: true },
            { name: 'cnpj', required: false, label: 'CNPJ', align: 'center', field: row => row.cnpj, format: val => `${val}`, sortable: false  },
            { name: 'address', required: false, label: 'Endereço', align: 'center', field: row => row.address, format: val => `${val}`, sortable: true }
        ],
        states: [],
        stateOptions: [],
        cities: [],
        cityOptions: [],
        form: {
            country_id: null,
            state_id: null,
            city_id: null
        }
    }),
    actions: {
        newForm() {
            this.form = useForm('post', route('companies.store'), {
                name: null,
                fantasy_name: null,
                cnpj: null,
                address: null,
                country_id: null,
                state_id: null,
                city_id: null
            })
            this.modal = true
        },
        updateForm(data) {
            this.searchStates(data.city.state.country_id)
            this.searchCities(data.city.state.id)
            this.form = useForm('put', route('companies.update', data.id), {
                id: data.id,
                name: data.name,
                fantasy_name: data.fantasy_name,
                cnpj: data.cnpj,
                address: data.address,
                country_id: data.city.state.country_id,
                state_id: data.city.state.id,
                city_id: data.city_id
            })
            this.modal = true
        },
        searchStates(id) {
            this.clearStatesCities();
            axios.get(route('get.states', {id: id})).then(res => {
                this.states = res.data;
                this.stateOptions = res.data;
            })
        },
        filterStates(val, update) {
            update(() => {
                const needle = val.toLowerCase();
                this.states = this.stateOptions.filter(v => v.name.toLowerCase().indexOf(needle) > -1);
            })
        },
        searchCities(id) {
            this.clearCities();
            axios.get(route('get.cities', {id: id})).then(res => {
                this.cities = res.data;
                this.cityOptions = res.data;
            })
        },
        filterCities(val, update) {
            update(() => {
                const needle = val.toLowerCase();
                this.cities = this.cityOptions.filter(v => v.name.toLowerCase().indexOf(needle) > -1);
            })
        },
        clearStatesCities() {
            this.states = [];
            this.cities = [];
            this.form.state_id = null;
            this.form.city_id = null;
        },
        clearCities() {
            this.cities = [];
            this.form.city_id = null;
        },
        store() {
            this.form.submit({
                onError: (props) => this.configStore.notifyErrors(props),
                onSuccess: (res) => {
                    this.modal = false;
                    this.configStore.notify(res.props.flash.message, 'positive');
                    this.form.reset();
                }
            });
        },
        update() {
            axios.put(route('companies.update', this.form.id), this.form).then(res =>{
                this.configStore.notify(res.data.message, 'positive');
                let i = this.data.findIndex(v => v.id == this.form.id);
                this.data.splice(i, 1, res.data.data);
                this.modal = false;
                this.form.reset();
            }).catch(e => {
                if(e.response.status == 422) {
                    this.configStore.notifyErrors(e.response.data.errors);
                } else {
                    this.configStore.notify(e.response.data.message);
                }
            })
        },
        delete(props) {
            axios.delete(route('companies.destroy', props.id)).then(res => {
                this.configStore.notify(res.data.message, 'positive');
                let i = this.data.findIndex(v => v.id == props.id);
                this.data.splice(i, 1);
                this.modal = false;                
            }).catch(e => {
                if(e.response.status == 403) {
                    this.configStore.notify('Ação não autorizada', 'negative');
                }
            })
        }
    }
})