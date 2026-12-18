import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createApp} from 'vue';
import MedusaCapabilitiesApp from './MedusaCapabilitiesApp.vue';
import './style.css';

mount('medusa-capabilities')
    .state(state)
    .each((node, props) => {
        createApp(MedusaCapabilitiesApp, props).mount(node);
    });
