import { defineStore } from 'pinia'
import axios from 'axios';

import { useForm } from 'laravel-precognition-vue-inertia';
import { copyToClipboard } from 'quasar'

import { useConfigStore } from '@/stores/config';

export const useClientAccessStore = defineStore('clientAccessStore', {
    state: () => ({
        configStore: useConfigStore(),
        data: [],
        client: {},
        search: null,
        searchedUsers: [],
        isFullscreen: false,
        modal: false,
        modalAttach: false,
        passwordModal: false,
        visibleColumns: ['name', 'email', 'cellphone', 'actions'],
        columns: [
            { name: 'actions', label: '', align: 'center' },
            { name: 'name', required: false, label: 'Nome', align: 'center', field: row => row.name, format: val => `${val}`, sortable: true },
            { name: 'email', required: false, label: 'Email', align: 'center', field: row => row.email, format: val => `${val}`, sortable: true },
            { name: 'cellphone', required: false, label: 'Celular', align: 'center', field: row => row.cellphone, format: val => `${val}`, sortable: true }
        ],
        form: {},
    }),
    actions: {
        newForm() {
            this.form = useForm('post', route('clients.accesses.store', this.client.id), {
                name: null,
                email: null,
                password: null,
                cellphone: null
            });
            this.modal = true;
        },
        updateForm(data) {
            this.form = useForm('put', route('clients.accesses.update', {id: data.id, client_id: this.client.id}), {
                id: data.id,
                name: data.name,
                email: data.email,
                cellphone: data.cellphone
            });
            this.modal = true;
        },
        attachUser() {
            this.form = useForm('put', route('clients.accesses.attach', {id: this.client.id}), {
                user_id: null
            });
            this.modalAttach = true;
            this.search = null;
        },
        searchUser(str) {
            if(str === null || str.match(/^ *$/) !== null) {
                this.configStore.notify('Digite uma pesquisa para procurar os usuários', 'negative');
            } else {
                axios.get(route('get.usersbyname', {search: str})).then(res => {
                    this.searchedUsers = res.data            
                }).catch(e => {
                    if(e.response.status == 403) {
                        this.configStore.notify('Ação não autorizada', 'negative');
                    }
                })
            }
        },
        passwordForm(data) {
            this.form = useForm('put', route('clients.accesses.password', data.id), {
                id: data.id,
                password: null
            })
            this.passwordModal = true;
        },
        password() {
            axios.put(route('clients.accesses.password', this.form.id), this.form).then(res => {
                this.configStore.notify(res.data.message, 'positive');
                this.passwordModal = false;                
            }).catch(e => {
                if(e.response.status == 422) {
                    this.configStore.notifyErrors(e.response.data.errors);
                } else {
                    this.configStore.notify(e.response.data.message);
                }
            })
        },
        store() {
            this.form.submit({
                onError: (props) => this.configStore.notifyErrors(props),
                onSuccess: (res) => {
                    this.modal = false;
                    this.modalAttach = false;
                    this.configStore.notify(res.props.flash.message, 'positive');
                    this.form.reset();
                }
            });
        },
        update() {
            axios.put(route('clients.accesses.update', {id: this.form.id, client_id: this.client.id}), this.form).then(res =>{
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
            axios.delete(route('clients.accesses.destroy', props.id)).then(res => {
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
        detach(props) {
            axios.post(route('clients.accesses.detach', this.client.id), {user_id: props.id}).then(res => {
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