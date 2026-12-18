import {onMounted, ref} from 'vue';
import highlight from 'highlight.js/lib/core';
import css from 'highlight.js/lib/languages/css';
import javascript from 'highlight.js/lib/languages/javascript';
import php from 'highlight.js/lib/languages/php';
import plaintext from 'highlight.js/lib/languages/plaintext';
import twig from 'highlight.js/lib/languages/twig';
import xml from 'highlight.js/lib/languages/xml';

const languageMap = {
    php: 'php',
    javascript: 'javascript',
    jsx: 'jsx',
    html: 'xml',
    css: 'css',
    twig: 'twig',
};

Object.entries({css, javascript, php, plaintext, twig, xml})
    .forEach(([name, definition]) => highlight.registerLanguage(name, definition));

export const languageClass = (language) => `language-${languageMap[language] ?? 'plaintext'}`;

export const useHighlightExamples = () => {
    const rootElement = ref(null);

    onMounted(() => {
        rootElement.value?.querySelectorAll('pre code').forEach((block) => {
            highlight.highlightElement(block);
        });
    });

    return {
        rootElement,
        languageClass,
    };
};
