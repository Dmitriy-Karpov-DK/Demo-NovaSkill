import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createApp} from 'vue';
import Index from './Index.vue';
import './style.css';

mount('install')
    .state(state)
    .each((node, props) => {
        createApp(Index, props).mount(node);
    });
