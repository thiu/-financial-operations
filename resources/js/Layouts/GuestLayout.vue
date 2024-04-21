<script setup>
</script>

<template>
    <q-layout view="hHh lpR fFf">
        <q-page-container>
            <q-page class="flex flex-center" :class="{ 'bg-grey-2': !$q.dark.isActive }">
                <main>
                    <slot></slot>
                </main>
            </q-page>
        </q-page-container>
    </q-layout>
</template>
