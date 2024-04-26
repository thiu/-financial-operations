<script setup>
import { ref, onUpdated, onMounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';

import ApplicationTitle from '@/Components/ApplicationTitle.vue';
import Form from '@/Pages/Clients/Accesses/Partials/Form.vue';
import Password from './Partials/Password.vue';
import AttachUser from './Partials/AttachUser.vue';

import DialogConfirmation from '@/Components/DialogConfirmation.vue';

import { useClientAccessStore } from '@/Pages/Clients/Accesses/client-access-store';

const store = useClientAccessStore();

const props = defineProps({
    canWrite: {
        type: Boolean,
        required: true
    },
    users: {
        type: Object,
        required: true
    },
    client: {
        type: Object,
        required: true
    },
    breadcrumbs: {
        type: Array,
        required: true
    }
})

onMounted(() => {
    store.data = props.users.data
    store.client = props.client
    store.configStore.breadcrumbs = props.breadcrumbs
});

onUpdated(() => store.data = props.users.data);

const pagination = ref({
    sortBy: null,
    descending: true,
    page: props.users.current_page,
    rowsPerPage: props.users.per_page,
    rowsNumber: props.users.total
});

const onRequest = (value) => {
    const { page, rowsPerPage, sortBy, descending } = value.pagination;
    
    router.visit(route('clients.accesses.index', props.client.id), {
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
        only: ['users'],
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

        <ApplicationTitle>
            <template v-slot:top v-if="canWrite">
                <div class="col text-right flex content-center justify-end">
                    <q-btn label="Novo" color="primary" dense @click="store.newForm()" />
                    <q-btn label="Vincular" color="primary" dense class="q-ml-sm" @click="store.attachUser()" />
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
                title="Acessos"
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

                        <q-btn
                            square
                            color="info"
                            outline
                            dense
                            icon="key"
                            class="q-mr-sm"
                            @click="store.passwordForm(props.row)"
                        >
                            <q-tooltip class="bg-info text-body2">
                                Atualizar senha
                            </q-tooltip>
                        </q-btn>

                        <DialogConfirmation
                            class="q-mr-sm"
                            dense
                            outline
                            icon="link_off"
                            title="Desvincular usuário?"
                            @confirmCallBack="store.detach(props.row)"
                            color="accent"
                            tooltip="Desvincular"
                        ></DialogConfirmation>

                        <DialogConfirmation
                            dense
                            outline
                            icon="delete"
                            title="Excluir Acesso?"
                            @confirmCallBack="destroy(props.row)"
                            color="negative"
                            tooltip="Excluir"
                        ></DialogConfirmation>

                    </q-td>
                </template>

            </q-table>
        </q-card> 

        <template v-if="canWrite">
            <Form></Form>
            <Password></Password>
            <AttachUser></AttachUser>
        </template>

    </div>
</template>

<style lang="sass" scoped>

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