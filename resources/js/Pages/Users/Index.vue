<script setup>
import { ref, onUpdated, onMounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';

import ApplicationTitle from '@/Components/ApplicationTitle.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import Form from '@/Pages/Users/Partials/Form.vue';
import Password from './Partials/Password.vue';
import DialogConfirmation from '@/Components/DialogConfirmation.vue';

import { useUserStore } from '@/Pages/Users/user-store';

const store = useUserStore();

const props = defineProps({
    canWrite: {
        type: Boolean,
        required: true
    },
    users: {
        type: Object,
        required: true
    },
    roles: {
        type: Object,
        required: true
    },
    breadcrumbs: {
        type: Array
    }
})

onMounted(() => {
    store.data = props.users.data
    store.roles = props.roles
});

onUpdated(() =>  store.data = props.users.data)

const pagination = ref({
    sortBy: null,
    descending: true,
    page: props.users.current_page,
    rowsPerPage: props.users.per_page,
    rowsNumber: props.users.total
});

const onRequest = (props) => {
    const { page, rowsPerPage, sortBy, descending } = props.pagination;
    
    router.visit(route('users.index'), {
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
        <Head title="Usuários"></Head>

        <breadcrumbs :links="breadcrumbs"></breadcrumbs>

        <ApplicationTitle
            title="Usuários"
            subtitle="Gerencie os usuários do sistema."
        >
            <template v-slot:top>
                <div class="col text-right flex content-center justify-end">
                    <q-btn label="Novo" color="primary" dense @click="store.newForm()" v-if="canWrite" />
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
                        flat
                        round
                        dense
                        :icon="store.isFullscreen ? 'fullscreen_exit' : 'fullscreen'"
                        @click="store.isFullscreen = !store.isFullscreen"
                        class="q-ml-md"
                    />
                </template>
                
                <template v-slot:body-cell-actions="props" v-if="canWrite">
                    <q-td :props="props">
                        <q-btn 
                            v-if="$page.props.auth.user.roles.some(v => v.name == 'super-admin')"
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
                            v-if="$page.props.auth.user.roles.some(v => v.name == 'super-admin')"
                            dense
                            outline
                            icon="delete"
                            title="Excluir Cliente?"
                            @confirmCallBack="destroy(props.row)"
                            color="negative"
                            tooltip="Excluir"
                        />

                    </q-td>
                </template>

            </q-table>
        </q-card>

        <template v-if="canWrite">
            <Form :roles="roles"></Form>
            <Password></Password>
        </template>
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