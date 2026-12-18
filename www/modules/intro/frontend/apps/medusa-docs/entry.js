import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createApp} from 'vue';
import MedusaDocsApp from './MedusaDocsApp.vue';
import './style.css';

mount('medusa-docs')
    .state(state)
    .each((node, props) => {
        createApp(MedusaDocsApp, props).mount(node);
    });
