import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createApp} from 'vue';
import MedusaFooterApp from './MedusaFooterApp.vue';
import './style.css';

mount('medusa-footer')
    .state(state)
    .each((node, props) => {
        createApp(MedusaFooterApp, props).mount(node);
    });
