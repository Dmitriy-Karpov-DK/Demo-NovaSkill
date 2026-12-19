import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';
import {createApp} from 'vue';
import PrimeVue from 'primevue/config';
import {definePreset} from '@primeuix/themes';
import Aura from '@primeuix/themes/aura';
import '@shared/css/reset.css';
import ReportApp from './ReportApp.vue';
import './style.css';

const NovaSkillPreset = definePreset(Aura, {
    semantic: {
        primary: {
            50: '#f5f3ff',
            100: '#ede9fe',
            200: '#ddd6fe',
            300: '#c4b5fd',
            400: '#a78bfa',
            500: '#8b5cf6',
            600: '#7c3aed',
            700: '#6d28d9',
            800: '#5b21b6',
            900: '#4c1d95',
            950: '#2e1065',
        },
    },
});

mount('report')
    .state(state)
    .each((node, props) => {
        const app = createApp(ReportApp, props);
        app.use(PrimeVue, {
            theme: {
                preset: NovaSkillPreset,
                options: {
                    darkModeSelector: 'html',
                },
            },
        });
        app.mount(node);
    });
