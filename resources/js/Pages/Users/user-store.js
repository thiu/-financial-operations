import { defineStore } from 'pinia'
import axios from 'axios';

import { useForm } from 'laravel-precognition-vue-inertia';
import { copyToClipboard } from 'quasar'

import { useConfigStore } from '@/stores/config';

export const useUserStore = defineStore('userStore', {
    state: () => ({
        configStore: useConfigStore(),
        data: [],
        isFullscreen: false,
        modal: false,
        passwordModal: false,
        visibleColumns: ['id', 'name', 'email', 'actions'],
        columns: [
            { name: 'actions', label: '', align: 'center' },
            { name: 'id', required: false, label: 'ID', align: 'center', style: 'width: 70px;', field: row => row.id, format: val => `${val}`, sortable: true },
            { name: 'name', required: false, label: 'Nome', align: 'center', field: row => row.name, format: val => `${val}`, sortable: true },
            { name: 'email', required: false, label: 'E-mail', align: 'center', field: row => row.email, format: val => `${val}`, sortable: true },
        ],
        form: {}
    }),
    actions: {
        newForm() {
            this.form = useForm('post', route('users.store'), {
                name: null,
                email: null,
                cellphone: null,
                password: null,
                admin: false,
                show_roles: [],
                manage_roles: []
            });
            this.modal = true;
        },
        updateForm(data) {
            this.form = useForm('put', route('users.update', data.id), {
                id: data.id,
                name: data.name,
                email: data.email,
                cellphone: data.cellphone,
                admin: false,
                show_roles: [],
                manage_roles: []
            });
            data.roles.forEach(v => {
                if(v.name == 'super-admin') {
                    this.form.admin = true;
                }
                if(v.name.startsWith('sh')) {
                    this.form.show_roles.push(v.name);
                } else if(v.name.startsWith('ma')) {
                    this.form.manage_roles.push(v.name);
                }
            });
            this.modal = true;
        },
        passwordForm(data) {
            this.form = useForm('put', route('users.password', data.id), {
                id: data.id,
                password: null
            })
            this.passwordModal = true;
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
            axios.put(route('users.update', this.form.id), this.form).then(res =>{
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
            axios.delete(route('users.destroy', props.id)).then(res => {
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
        password() {
            axios.put(route('users.password', this.form.id), this.form).then(res => {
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