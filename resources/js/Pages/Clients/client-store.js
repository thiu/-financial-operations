import { defineStore } from 'pinia'
import axios from 'axios';

import { useForm } from 'laravel-precognition-vue-inertia';
import { copyToClipboard } from 'quasar'

import { useConfigStore } from '@/stores/config';

export const useClientStore = defineStore('clientStore', {
    state: () => ({
        configStore: useConfigStore(),
        data: [],
        isFullscreen: false,
        modal: false,
        userModal: false,
        visibleColumns: ['name', 'cnpj', 'contact', 'email', 'actions'],
        columns: [
            { name: 'actions', label: '', align: 'center' },
            { name: 'name', required: false, label: 'Nome', align: 'center', field: row => row.name, format: val => `${val}`, sortable: true },
            { name: 'cnpj', required: false, label: 'CNPJ', align: 'center', field: row => row.cnpj, format: val => `${val}`, sortable: false  },
            { name: 'contact', required: false, label: 'Contato', align: 'center', field: row => row.contact, format: val => `${val}`, sortable: true },
            { name: 'email', required: false, label: 'Email', align: 'center', field: row => row.email, format: val => `${val}`, sortable: true },
            { name: 'telephone', required: false, label: 'Telefone', align: 'center', field: row => row.telephone, format: val => `${val}`, sortable: false },
            { name: 'cellphone', required: false, label: 'Celular', align: 'center', field: row => row.cellphone, format: val => `${val}`, sortable: false },
            { name: 'city', required: false, label: 'Local', align: 'center', field: row => row.city, format: val => `${val.name} / ${val.state.abbreviation}`, sortable: false },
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
            this.form = useForm('post', route('clients.store'), {
                name: null,
                cnpj: null,
                contact: null,
                email: null,
                telephone: null,
                cellphone: null,
                state_id: null,
                country_id: null,
                city_id: null
            });
            this.modal = true;
        },
        updateForm(data) {
            this.searchStates(data.city.state.country_id);
            this.searchCities(data.city.state.id);
            this.form = useForm('put', route('clients.update', data.id), {
                id: data.id,
                name: data.name,
                cnpj: data.cnpj,
                contact: data.contact,
                email: data.email,
                telephone: data.telephone,
                cellphone: data.cellphone,
                country_id: data.city.state.country_id,
                state_id: data.city.state.id,
                city_id: data.city_id
            });
            this.modal = true;
        },
        userForm(data) {
            this.form = useForm('post', route('clients.user.store', data.id), {
                name: null,
                email: null,
                password: null
            });

            this.userModal = true;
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
            axios.put(route('clients.update', this.form.id), this.form).then(res =>{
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
            axios.delete(route('clients.destroy', props.id)).then(res => {
                this.configStore.notify(res.data.message, 'positive');
                let i = this.data.findIndex(v => v.id == props.id);
                this.data.splice(i, 1);
                this.modal = false;                
            }).catch(e => {
                if(e.response.status == 403) {
                    this.configStore.notify('Ação não autorizada', 'negative');
                }
            })
        },
        generatePassword() {
            let password = ''
            const keys = {
                string: "abcdefghijklmnopqrstuvwxyz",
                number: "0123456789",
                symbol: "!@#$%?"
            }
            for (let i = 0; i < 3; i++) {
                password += keys.string[Math.floor(Math.random() * keys.string.length)].toUpperCase();
            }
            password += keys.symbol[Math.floor(Math.random() * keys.symbol.length)];
            for (let i = 0; i < 4; i++) {
                password += keys.number[Math.floor(Math.random() * keys.number.length)];
            }
            for (let i = 0; i < 3; i++) {
                password += keys.string[Math.floor(Math.random() * keys.string.length)];
            }
            password += keys.symbol[Math.floor(Math.random() * keys.symbol.length)];
            this.form.password = password
            copyToClipboard(password).then(() => this.configStore.notify('Senha copiada para área de trasnferência!') )
        }
    }
})