<script setup>
import { ref, onUpdated, onMounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3'

import ApplicationTitle from '@/Components/ApplicationTitle.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import Form from '@/Pages/Clients/Partials/Form.vue';
import DialogConfirmation from '@/Components/DialogConfirmation.vue';

import { useClientStore } from '@/Pages/Clients/client-store';

const store = useClientStore();

const props = defineProps({
    canWrite: {
        type: Boolean,
        required: true
    },
    clients: {
        type: Object,
        required: true
    },
    countries: {
        type: Array,
        required: true
    },
    breadcrumbs: {
        type: Array
    }
})

onMounted(() => {
    store.data = props.clients.data;
    store.configStore.breadcrumbs = props.breadcrumbs;
});
onUpdated(() => store.data = props.clients.data);

const pagination = ref({
    sortBy: null,
    descending: true,
    page: props.clients.current_page,
    rowsPerPage: props.clients.per_page,
    rowsNumber: props.clients.total
});

const onRequest = (props) => {
    const { page, rowsPerPage, sortBy, descending } = props.pagination;
    
    router.visit(route('clients.index'), {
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
        only: ['clients'],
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
        <Head title="Clientes"></Head>

        <breadcrumbs :links="breadcrumbs"></breadcrumbs>
  
        <ApplicationTitle
            title="Clientes"
            subtitle="Gerencie os clientes da empresa."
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
                            color="primary"
                            outline
                            dense
                            icon="edit"
                            class="q-mr-sm"
                            @click="store.updateForm(props.row)"
                        >
                            <q-tooltip class="bg-primary text-body2">
                                Editar
                            </q-tooltip>
                        </q-btn>

                        <Link :href="route('clients.accesses.index', props.row.id)">
                            <q-btn
                                square
                                color="info"
                                outline
                                dense
                                icon="person"
                                class="q-mr-sm"
                            >
                                <q-tooltip class="bg-info text-body2">
                                    Acessos
                                </q-tooltip>
                            </q-btn>
                        </Link>

                        <DialogConfirmation
                            dense
                            outline
                            icon="delete"
                            title="Excluir Cliente?"
                            @confirmCallBack="destroy(props.row)"
                            color="negative"
                            tooltip="Excluir"
                        ></DialogConfirmation>

                    </q-td>
                </template>

            </q-table>
        </q-card>

        <Form :countries="countries" v-if="canWrite"></Form>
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