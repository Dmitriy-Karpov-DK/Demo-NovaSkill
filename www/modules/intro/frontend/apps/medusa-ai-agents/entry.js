import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createApp} from 'vue';
import MedusaAiAgentsApp from './MedusaAiAgentsApp.vue';
import './style.css';

mount('medusa-ai-agents')
    .state(state)
    .each((node, props) => {
        createApp(MedusaAiAgentsApp, props).mount(node);
    });
