import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createApp} from 'vue';
import MedusaContractApp from './MedusaContractApp.vue';
import './style.css';
import 'highlight.js/styles/github-dark.min.css';

mount('medusa-contract')
    .state(state)
    .each((node, props) => {
        createApp(MedusaContractApp, props).mount(node);
    });
