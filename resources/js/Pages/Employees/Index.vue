<script setup>
import { ref, onUpdated, onMounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';

import ApplicationTitle from '@/Components/ApplicationTitle.vue';
import Form from '@/Pages/Employees/Partials/Form.vue';
import BankForm from './Partials/BankForm.vue';
import DialogConfirmation from '@/Components/DialogConfirmation.vue';

import { useEmployeesStore } from '@/Pages/Employees/employee-store';

const store = useEmployeesStore();

const props = defineProps({
    canWrite: {
        type: Boolean,
        required: true
    },
    countries: {
        type: Object,
        required: true
    },
    employees: {
        type: Object,
        required: true
    },
    managers: {
        type: Object,
        required: true
    },
    departments: {
        type: Object,
        required: true
    },
    companies: {
        type: Object,
        required: true
    },
    banks: {
        type: Object,
        required: true
    },
    workSchedules: {
        type: Object,
        required: true
    }
})

onMounted(() => store.data = props.employees.data);
onUpdated(() => store.data = props.employees.data);

const pagination = ref({
    sortBy: null,
    descending: true,
    page: props.employees.current_page,
    rowsPerPage: props.employees.per_page,
    rowsNumber: props.employees.total
});

const onRequest = (props) => {
    const { page, rowsPerPage, sortBy, descending } = props.pagination;
    
    router.visit(route('employees.index'), {
        method: 'post',
        data: {
            page: page,
            search: store.filter,
            sort: sortBy,
            descending: descending,
            per_page: rowsPerPage
        },
        replace: true,
        preserveState: true,
        preserveScroll: true,
        only: ['employees'],
        headers: {},
        errorBag: null,
        forceFormData: false,
        onStart: () => store.loading = true,
        onProgress: () => store.loading = true,
        onFinish: () =>  store.loading = false
    });

    pagination.value.page = page;
    pagination.value.rowsPerPage = rowsPerPage;
    pagination.value.sortBy = sortBy;
    pagination.value.descending = descending;
}
const destroy = (props) => store.delete(props);
    
</script>

<template>
    <div>
        <Head title="Colaboradores"></Head>
        
        <ApplicationTitle
            title="Colaboradores"
            subtitle="Gerencie os colaboradores da empresa."
        >
            <template v-slot:top v-if="canWrite">
                <div class="col text-right flex content-center justify-end">
                    <q-btn label="Novo" color="primary" dense @click="store.newForm()" />
                </div>
            </template>
        </ApplicationTitle>

        <q-separator class="q-mb-sm" />
        
        <q-card>
            <q-table
                flat
                bordered
                :class="{ 'my-sticky-header-table' : !store.isFullscreen }"
                :rows="store.data"
                :rows-per-page-options="[20, 35, 50]"
                :columns="store.columns"
                row-key="id"
                :visible-columns="store.visibleColumns"
                :filter="store.filter"  
                title="Clientes"
                :loading="store.loading"
                @request="onRequest"
                v-model:pagination="pagination"
                v-model:fullscreen="store.isFullscreen"
            >
                <template v-slot:top>
                    <q-select
                        v-model="store.visibleColumns"
                        multiple
                        outlined
                        dense
                        options-dense
                        :display-value="$q.lang.table.columns"
                        emit-value
                        map-options
                        :options="store.columns.filter(f => f.name != 'actions')"
                        option-value="name"
                        options-cover
                        style="min-width: 150px"
                    />

                    <q-space />
                    
                    <q-input  dense debounce="300" v-model="store.filter" placeholder="Pesquisar">
                        <template v-slot:append>
                            <q-icon name="search" />
                        </template>
                    </q-input>

                    <q-btn
                        flat round dense
                        :icon="store.isFullscreen ? 'fullscreen_exit' : 'fullscreen'"
                        @click="store.isFullscreen = !store.isFullscreen"
                        class="q-ml-md"
                    />
                </template>
                
                <template v-slot:body-cell-actions="props" v-if="canWrite">
                    <q-td :props="props">
                        <q-btn
                            square
                            color="secondary"
                            outline
                            dense
                            icon="edit"
                            class="q-mr-sm"
                            @click="store.updateForm(props.row)"
                        >
                            <q-tooltip class="bg-secondary text-body2">
                                Editar
                            </q-tooltip>
                        </q-btn>

                        <q-btn
                            square
                            color="info"
                            outline
                            dense
                            icon="account_balance"
                            class="q-mr-sm"
                            @click="store.bankForm(props.row)"
                        >
                            <q-tooltip class="bg-info text-body2">
                                Contas
                            </q-tooltip>
                        </q-btn>

                        <DialogConfirmation
                            dense
                            outline
                            icon="delete"
                            title="Excluir Colaborador?"
                            @confirmCallBack="destroy(props.row)"
                            color="primary"
                            tooltip="Excluir"
                        ></DialogConfirmation>

                    </q-td>
                </template>

            </q-table>
        </q-card>

       <Form
            v-if="canWrite"
            :countries="countries"
            :managers="managers"
            :departments="departments"
            :companies="companies"
            :workSchedules="workSchedules"
        ></Form>

        <BankForm :banks="banks"></BankForm>
    </div>
</template>

<style lang="sass">

.q-dark .my-sticky-header-table thead tr:first-child 
    background-color:  $dark

.my-sticky-header-table
  max-height: 77vh

  thead tr:first-child 
    background-color: #fff

  thead tr th
    position: sticky
    z-index: 1
  thead tr:first-child th
    top: 0

  &.q-table--loading thead tr:last-child th
    top: 48px

  tbody
    scroll-margin-top: 48px
</style>