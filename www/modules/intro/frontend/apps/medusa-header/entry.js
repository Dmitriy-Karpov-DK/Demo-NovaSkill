import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createApp} from 'vue';
import MedusaHeaderApp from './MedusaHeaderApp.vue';
import './style.css';

mount('medusa-header')
    .state(state)
    .each((node, props) => {
        createApp(MedusaHeaderApp, props).mount(node);
    });
