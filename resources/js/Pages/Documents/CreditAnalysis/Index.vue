<script setup>
import { Head, router, Link } from '@inertiajs/vue3';
import { ref, onUpdated, onMounted } from 'vue';

import ApplicationTitle from '@/Components/ApplicationTitle.vue';

import { useCreditAnalysisStore } from '@/Pages/Documents/CreditAnalysis/credit-analysis-store';

const store = useCreditAnalysisStore();

const props = defineProps({
    clients: {
        type: Object,
        required: true
    },
    breadcrumbs: {
        type: Array,
        required: true
    }
})

onMounted(() => {
    store.data = props.clients.data
    store.configStore.breadcrumbs = props.breadcrumbs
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
    
    router.visit(route('documents.credit-analysis.index'), {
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

</script>

<template>
    <div>
        <Head title="Perfil"></Head>

        <ApplicationTitle></ApplicationTitle>

        <q-separator />

        <q-card>
            <q-table
                class="q-px-sm"
                :rows="store.data"
                :rows-per-page-options="[20, 35, 50]"
                :columns="store.columns"
                row-key="id"
                :filter="store.filter"  
                title="Clientes"
                :loading="store.loading"
                @request="onRequest"
                v-model:pagination="pagination"
                v-model:fullscreen="store.isFullscreen"
                grid
            >
                <template v-slot:top-right>

                    <q-input  dense debounce="300" v-model="store.filter" placeholder="Pesquisar">
                        <template v-slot:append>
                            <q-icon name="search" />
                        </template>
                    </q-input>
                </template>

                <template v-slot:item="props">
                    <div class="q-pa-xs col-xs-12 col-sm-6 col-md-4 col-lg-3 grid-style-transition">
                        <q-card bordered flat :class="props.selected ? ($q.dark.isActive ? 'bg-grey-9' : 'bg-grey-2') : ''">
                            <q-card-section class="q-pa-none">
                                <Link :href="route('documents.credit-analysis.client', props.row.id)">
                                    <q-item
                                        v-ripple
                                        clickable
                                    >
                                        <q-item-section avatar>
                                            <q-icon name="business" color="primary" />
                                        </q-item-section>

                                        <q-item-section class="flex justify-start">
                                            {{ props.row.name }}
                                        </q-item-section>
                                    </q-item>
                                </Link>
                            </q-card-section>
                        </q-card>
                    </div>
                </template>

            </q-table>
        </q-card>

    </div>
</template>

<style lang="sass">
</style>