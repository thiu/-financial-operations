import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createPinia  } from 'pinia';
import { createInertiaApp, router } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy/dist/vue.m';

import { Quasar, Dialog, Notify, LoadingBar } from 'quasar';
import quasarLang from 'quasar/lang/pt-BR';

import '@quasar/extras/roboto-font/roboto-font.css';
import '@quasar/extras/material-icons/material-icons.css';
import 'quasar/src/css/index.sass';

import GuestLayout from '@/Layouts/GuestLayout.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';
const pinia = createPinia();

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: name => {
        const pages = resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue'));
        pages.then(module => {
            module.default.layout = name.startsWith('Auth/') ? GuestLayout : AuthenticatedLayout
        });
        return pages;
    },
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(pinia)
            .use(ZiggyVue, Ziggy)
            .use(Quasar, {
                plugins: {
                    Dialog,
                    Notify,
                    LoadingBar
                },
                lang: quasarLang,
                config: {
                    dark: false,
                    notify: {},
                    loadingBar: {
                        color: 'primary',
                        size: '2px',
                        position: 'top'
                    }
                }
            })
            .mount(el);
    },
});
