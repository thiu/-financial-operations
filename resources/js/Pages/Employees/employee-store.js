import { defineStore } from 'pinia'
import axios from 'axios';
import { useForm } from 'laravel-precognition-vue-inertia';

import { useConfigStore } from '@/stores/config';

export const useEmployeesStore = defineStore('employeeStore', {
    state: () => ({
        configStore: useConfigStore(),
        data: [],
        modal: false,
        bankModal: false,
        isFullscreen: false,
        visibleColumns: ['name', 'email', 'actions'],
        columns: [
            { name: 'actions', label: '', align: 'center' },
            { name: 'name', required: false, label: 'Nome', align: 'center', field: row => row.name, format: val => `${val}`, sortable: true },
            { name: 'email', required: false, label: 'Email', align: 'center', field: row => row.email, format: val => `${val}`, sortable: true },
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
    getters: {
        payment() {
            let pay = 0;
            if(this.form.trust_position && !this.form.surcharge) {
                pay = this.form.salary*1.4;
            }
            if(this.form.surcharge && !this.form.trust_position) {
                pay = this.form.salary*1.33;
            } 
            if(!this.form.trust_position && !this.form.surcharge) {
                pay = this.form.salary;
            }
            if(this.form.trust_position && this.form.surcharge) {
                pay = this.form.salary*1.73;
            }
            if(this.form.additional > 0) {
                console.log('pqp')
                pay = parseFloat(pay) + parseFloat(this.form.additional);
            }
            return pay;
        }
    },
    actions: {
        newForm() {
            this.form = useForm('post', route('employees.store'), {
                name: null,
                birthday: null,
                maritial_status: null,
                cpf: null,
                rg: null,
                email: null,
                telephone: null,
                cellphone: null,
                emergency_contact: null,
                emergency_telephone: null,
                country_id: null,
                state_id: null,
                city_id: null,
                address: null,
                contract: null,
                salary: 0,
                admission_date: null,
                manager: null,
                is_manager: false,
                manager_id: null,
                department_id: null,
                company_id: null,
                trust_position: false,
                surcharge: false,
                additional: 0
            })
            this.modal = true
        },
        updateForm(data) {
            this.searchStates(data.city.state.country_id)
            this.searchCities(data.city.state.id)
            this.form = useForm('put', route('employees.update', data.id), {
                id: data.id,
                name: data.name,
                birthday: data.birthday,
                maritial_status: data.maritial_status,
                cpf: data.cpf,
                rg: data.rg,
                email: data.email,
                telephone: data.telephone,
                cellphone: data.cellphone,
                emergency_contact: data.emergency_contact,
                emergency_telephone: data.emergency_telephone,
                country_id: data.city.state.country_id,
                state_id: data.city.state.id,
                city_id: data.city_id,
                address: data.address,
                contract: data.contract,
                salary: data.salary,
                admission_date: data.admission_date,
                is_manager: data.is_manager,
                manager_id: data.manager ? data.manager.id : null,
                department_id: data.department_id,
                company_id: data.company_id,
                work_schedule_id: data.work_schedule_id,
                trust_position: data.trust_position,
                surcharge: data.surcharge,
                additional: data.additional
            });
            this.modal = true;
        },
        bankForm(data) {
            this.form = useForm('put', route('employees.banks', data.id), {
                id: data.id,
                bank_accounts: []
            });
            data.bank_accounts.forEach(v => {
                this.form.bank_accounts.push({
                    id: v.id,
                    bank_id: v.bank_id,
                    account: v.account,
                    agency: v.agency,
                    pix: v.pix,
                    employee_id: data.id
                });
            })
            this.bankModal = true;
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
            axios.put(route('employees.update', this.form.id), this.form).then(res =>{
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
        updateBanks() {
            axios.put(route('employees.banks', this.form.id), this.form).then(res => {
                this.configStore.notify(res.data.message, 'positive');
                let i = this.data.findIndex(v => v.id == this.form.id);
                this.data.splice(i, 1, res.data.data);
                this.bankModal = false;           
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
            axios.delete(route('employees.destroy', props.id)).then(res => {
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