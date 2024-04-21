import { defineStore } from 'pinia'
import axios from 'axios';
import { useForm } from 'laravel-precognition-vue-inertia';

import { useConfigStore } from '@/stores/config';

export const useClientContractStore = defineStore('clientContractStore', {
    state: () => ({
        configStore: useConfigStore(),
        data: [],
        fileId: null,
        isFullscreen: false,
        modal: false,
        uploadModal: false,
        visibleColumns: ['client', 'company', 'department', 'number', 'scope', 'actions'],
        columns: [
            { name: 'actions', label: '', align: 'center' },
            { name: 'client', required: false, label: 'Cliente', align: 'center', field: row => row.client, format: val => `${val.name}`, sortable: false },
            { name: 'company', required: false, label: 'Empresa', align: 'center', field: row => row.company, format: val => `${val.name}`, sortable: false },
            { name: 'department', required: false, label: 'Departamento', align: 'center', field: row => row.department, format: val => `${val.description}`, sortable: false },
            { name: 'number', required: false, label: 'Número', align: 'center', field: row => row.number, format: val => `${val}`, sortable: false },
            { name: 'scope', required: false, label: 'Objeto', align: 'center', field: row => row.scope, format: val => `${val}`, sortable: false },
            { name: 'start_at', required: false, label: 'Início', align: 'center', field: row => row.start_at, format: val => `${val}`, sortable: false },
            { name: 'expire_at', required: false, label: 'Vencimento', align: 'center', field: row => row.expire_at, format: val => `${val}`, sortable: false },
            { name: 'signed_at', required: false, label: 'Assinatura', align: 'center', field: row => row.signed_at, format: val => `${val}`, sortable: false },
            { name: 'contact', required: false, label: 'Contato', align: 'center', field: row => row.contact, format: val => `${val}`, sortable: false },
            { name: 'telephone', required: false, label: 'Telefone', align: 'center', field: row => row.telephone, format: val => `${val}`, sortable: false },
            { name: 'email', required: false, label: 'E-mail', align: 'center', field: row => row.email, format: val => `${val}`, sortable: false },
        ],
        form: {}
    }),
    actions: {
        newForm() {
            this.form = useForm('post', route('contracts.clients.store'), {
                description: null
            })
            this.modal = true
        },
        updateForm(data) {
            this.form = useForm('put', route('contracts.clients.update', data.id), {
                id: data.id,
                description: data.description
            })
            this.modal = true
        },
        uploadForm(data) {
            this.fileId = data.id;
            this.uploadModal = true;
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
            axios.put(route('contracts.clients.update', this.form.id), this.form).then(res =>{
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
            axios.delete(route('contracts.clients.destroy', props.id)).then(res => {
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