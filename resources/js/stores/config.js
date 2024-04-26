import { defineStore } from 'pinia'
import { useQuasar } from 'quasar'
import { usePage } from '@inertiajs/vue3';

export const useConfigStore = defineStore('config', {
    state: () => ({
        q: useQuasar(),
        darkMode: usePage().props.auth.user.dark_mode,
        leftDrawerOpen: false,
        active: '',
        breadcrumbs: {},
        loading: false,
    }),
    actions: {
        toggleLeftDrawer () {
            this.leftDrawerOpen = !this.leftDrawerOpen;
        },
        toggleDarkMode (value) {
            if(this.darkMode != value) {
                axios.put(route('profile.darkmode'));
            }
            this.q.dark.toggle();
        },
        notify(message, type) {
            this.q.notify({
                progress: true,
                message: message,
                type: type,
                actions: [
                    { label: 'fechar', color: 'white', handler: () => { /* ... */ } }
                ],
                html: true
            });
        },
        notifyErrors(props) {
            let message = '';
            Object.values(props).forEach(v => {
                message += `${v} <br>`;
            })
            this.notify(message, 'negative');
        },
        rejectFile(event) {
            return event[0].failedPropValidation == 'accept' 
                            ? 'Permitido apenas arquivos de imagem.'
                            : 'Tamanho do arquivo deve ser menor que 2048 kilobytes.'
        }
    }
})
