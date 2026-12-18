import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createApp} from 'vue';
import MedusaHeroApp from './MedusaHeroApp.vue';
import './style.css';

mount('medusa-hero')
    .state(state)
    .each((node, props) => {
        createApp(MedusaHeroApp, props).mount(node);
    });
