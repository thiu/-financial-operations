import { defineStore } from 'pinia'
import axios from 'axios';
import { useForm } from 'laravel-precognition-vue-inertia';

import { useConfigStore } from '@/stores/config';

export const useDepartmentStore = defineStore('departmentStore', {
    state: () => ({
        configStore: useConfigStore(),
        data: [],
        isFullscreen: false,
        modal: false,
        visibleColumns: ['cost_center', 'description', 'actions'],
        columns: [
            { name: 'actions', label: '', align: 'center' },
            { name: 'cost_center', required: false, label: 'Centro de Custo', align: 'center', field: row => row.cost_center, format: val => `${val}`, sortable: true },
            { name: 'description', required: false, label: 'Descrição', align: 'center', field: row => row.description, format: val => `${val}`, sortable: true }
        ],
        form: {}
    }),
    actions: {
        newForm() {
            this.form = useForm('post', route('departments.store'), {
                cost_center: null,
                description: null
            })
            this.modal = true
        },
        updateForm(data) {
            this.form = useForm('put', route('departments.update', data.id), {
                id: data.id,
                cost_center: data.cost_center,
                description: data.description
            })
            this.modal = true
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
            axios.put(route('departments.update', this.form.id), this.form).then(res =>{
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
            axios.delete(route('departments.destroy', props.id)).then(res => {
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