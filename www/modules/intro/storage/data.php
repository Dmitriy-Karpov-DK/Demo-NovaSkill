<?php

return [
    'twig' => [
        'templates' => [
            'medusa' => [
                'html' => [
                    'lang' => 'ru',
                ],
                'head' => [
                    'title' => 'Medusa — Framework',
                ],
            ],
        ],
    ],
    'vite' => [
        'apps' => [
            'medusa-header' => [
                'brand' => [
                    'name' => 'Medusa',
                    'logoAlt' => 'Логотип Medusa',
                    'linkAriaLabel' => 'Medusa',
                ],
                'statusText' => 'Medusa Framework',
            ],
            'medusa-hero' => [
                'title' => 'Medusa',
                'subtitle' => 'для быстрых и качественных проектов',
                'description' => 'Компактный фреймворк для быстрых веб-проектов: маршруты, API, работа с данными и современный интерфейс — в одной среде.',
                'note' => 'Medusa помогает начать с понятной структуры и развивать продукт без лишней сложности.',
                'docsLink' => [
                    'href' => '/docs',
                    'label' => 'Изучить документацию',
                ],
                'logoAlt' => 'Логотип фреймворка Medusa',
                'logoAriaLabel' => 'Логотип Medusa',
            ],
            'medusa-capabilities' => [
                'eyebrow' => 'Возможности Medusa',
                'title' => 'Фундамент для проекта',
                'description' => 'Маршруты, данные, файлы, очереди и интерфейс уже собраны в единой среде — от первой страницы до фоновых задач.',
                'items' => [
                    [
                        'icon' => '⚙',
                        'title' => 'Старт проекта',
                        'description' => 'Docker-среда, точки конфигурации и структура проекта уже готовы — можно сразу переходить к задаче.',
                    ],
                    [
                        'icon' => '⇄',
                        'title' => 'Маршруты и API',
                        'description' => 'Связывайте URL с обработчиками, читайте параметры запроса и возвращайте готовый результат.',
                    ],
                    [
                        'icon' => '↗',
                        'title' => 'Внешние API',
                        'description' => 'Отправляйте GET, POST, PUT, PATCH и DELETE-запросы, задавайте заголовки и получайте код и тело ответа.',
                    ],
                    [
                        'icon' => '▤',
                        'title' => 'База данных',
                        'description' => 'Выполняйте SQL и передавайте параметры позиционно, по имени или списком — без ручной склейки значений.',
                    ],
                    [
                        'icon' => '▣',
                        'title' => 'Файлы и storage',
                        'description' => 'Работайте с папками и файлами в storage, загружайте файлы, кадрируйте и масштабируйте изображения.',
                    ],
                    [
                        'icon' => '⚡',
                        'title' => 'Redis',
                        'description' => 'Храните значения по ключам с TTL, получайте их в исходном виде и очищайте, когда они больше не нужны.',
                    ],
                    [
                        'icon' => '✉',
                        'title' => 'Почта',
                        'description' => 'Отправляйте письма с заголовками и вложениями, а HTML для них рендерьте Twig-шаблонами.',
                    ],
                    [
                        'icon' => '◎',
                        'title' => 'Локализация',
                        'description' => 'Загружайте словари и берите тексты по ключу — переводы не расползаются по приложению.',
                    ],
                    [
                        'icon' => '≋',
                        'title' => 'Очереди',
                        'description' => 'Объявляйте очереди, отправляйте JSON-сообщения и запускайте обработчики с подтверждением доставки.',
                    ],
                    [
                        'icon' => '◷',
                        'title' => 'CLI и cron',
                        'description' => 'Запускайте CLI-задачи по Docker-crontab: от регулярных проверок до фоновых сценариев.',
                    ],
                    [
                        'icon' => '✦',
                        'title' => 'Утилиты',
                        'description' => 'Генерируйте коды, хэши, UUID и токены, проверяйте email и приводите телефоны к нужному формату.',
                    ],
                    [
                        'icon' => '<>',
                        'title' => 'Интерфейс',
                        'description' => 'Twig рендерит основу страницы, а Vite подключает Vue или React к нужным интерактивным частям.',
                    ],
                ]
            ],
            'medusa-ai-agents' => [
                'eyebrow' => 'Работа с AI-агентами',
                'title' => 'Среда для',
                'accentTitle' => 'AI-агентов',
                'description' => 'Medusa делает устройство интерфейса прозрачным: Twig собирает разметку, Vite подключает интерактивные блоки, а данные передаются по понятному контракту.',
                'workflowLabel' => 'Как агент работает с блоком',
                'workflowSteps' => [
                    [
                        'icon' => '≡',
                        'label' => 'Контекст',
                        'title' => 'Читает карту блока',
                        'description' => 'У каждого блока есть понятный путь: шаблон Twig, Vite-entry и данные для интерфейса.',
                    ],
                    [
                        'icon' => '✎',
                        'label' => 'Правки',
                        'title' => 'Правит без лишнего',
                        'description' => 'Twig отвечает за разметку, Vue или React — за интерактивность. Агент меняет только нужный слой.',
                    ],
                    [
                        'icon' => '✓',
                        'label' => 'Проверка',
                        'title' => 'Сверяет сборку',
                        'description' => 'Сборка готовит стили и скрипты, а mount получает данные именно для своего блока.',
                    ],
                ],
                'principles' => [
                    [
                        'title' => 'Структура вместо поиска',
                        'description' => 'Путь entity/name сразу ведёт к шаблону или entry-файлу нужного блока.',
                    ],
                    [
                        'title' => 'Контракт вместо догадок',
                        'description' => 'State JSON передаёт данные, а mount подключает их к нужному приложению.',
                    ],
                    [
                        'title' => 'Сборка без ручной склейки',
                        'description' => 'Medusa подставляет из Vite manifest готовые preload, стили и скрипты в Twig.',
                    ],
                ],
            ],
            'medusa-contract' => [
                'eyebrow' => 'Рендеринг и интерфейс',
                'stackTitle' => 'Twig, Vue, React',
                'stackDescription' => 'Medusa поддерживает серверный рендеринг через Twig и подключение интерактивных блоков на Vue или React через Vite. Для каждой задачи можно выбрать привычный инструмент.',
                'technologies' => [
                    [
                        'icon' => 'twig',
                        'name' => 'Twig',
                        'description' => 'Шаблонизатор для серверного рендеринга. Собирает HTML-каркас, подключает стили и скрипты, передаёт данные интерактивным компонентам.',
                        'tag' => 'Server-side',
                    ],
                    [
                        'icon' => 'vue',
                        'name' => 'Vue',
                        'description' => 'Берёт данные, которые подготовил Twig, и мягко оживляет интерфейс. Подходит для лёгких, быстрых и отзывчивых страниц.',
                        'tag' => 'Client-side',
                    ],
                    [
                        'icon' => 'react',
                        'name' => 'React',
                        'description' => 'На основе данных из Twig собирает самостоятельные части интерфейса. Подходит для гибких, сложных и масштабируемых продуктов.',
                        'tag' => 'Client-side',
                    ],
                ],
                'examples' => [
                    [
                        'file' => 'Пример содержимого маршрута в www/routes/web.php:',
                        'language' => 'php',
                        'code' => <<<'CODE'
use Medusa\Http\Route;
use Medusa\Http\Request;
use Medusa\Http\Response;
use Medusa\Helpers\Frontend;

Route::get('/greeting', function (Request $request) {
  return new Response\Html(
    Frontend::twig('themes')
      ->include('default', [
        'html' => [
          'lang' => 'ru',
        ],
        'head' => [
          'title' => 'Приветствие',
        ],
      ])
      ->with(
        Frontend::vite('themes')->include('default', [
          'title' => 'Добро пожаловать!',
          'subTitle' => 'Это страница приветствия!',
        ])
      )
      ->html(true),
    200, false
  );
});
CODE
                    ],
                    [
                        'file' => 'Пример содержимого Twig-шаблона www/frontend/themes/default/index.html.twig:',
                        'language' => 'twig',
                        'code' => <<<'CODE'
<!doctype html>
<html lang="{{ html.lang | default('en') }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ head.title | default('Page') }}</title>

  {{ head.preload | join('\n\t') | raw }}

  {{ head.styles | join('\n\t') | raw }}
</head>
<body>
  {{ body.content | join('\n\t') | raw }}

  {{ body.scripts | join('\n\t') | raw }}

  {{ body.state | join('\n\t') | raw }}
</body>
</html>
CODE
                    ],
                    [
                        'file' => 'Пример содержимого entry-файла www/frontend/themes/default/entry.js для Vue-приложения:',
                        'language' => 'javascript',
                        'code' => <<<'CODE'
import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createApp} from 'vue';
import DefaultTheme from './DefaultTheme.vue';
import './style.css';

mount('default')
   .state(state)
   .each((node, props) => {
       createApp(DefaultTheme, props).mount(node);
   });
CODE
                    ],
                    [
                        'file' => 'Аналогичный пример содержимого entry-файла www/frontend/themes/default/entry.jsx для React-приложения:',
                        'language' => 'jsx',
                        'code' => <<<'CODE'
import {mount} from '@shared/js/mount';
import {state} from '@shared/js/state';

import {createRoot} from 'react-dom/client';
import DefaultTheme from './DefaultTheme.jsx';
import './style.css';

mount('default')
   .state(state)
   .each((node, props) => {
       createRoot(node).render(<DefaultTheme {...props} />);
   });
CODE
                    ],
                    [
                        'file' => 'Пример содержимого Vue-компонента www/frontend/themes/default/DefaultTheme.vue:',
                        'language' => 'javascript',
                        'code' => <<<'CODE'
<script setup>
const {title, subTitle} = defineProps(['title', 'subTitle']);
</script>

<template>
 <h1>{{ title }}</h1>
 <p>{{ subTitle }}</p>
</template>
CODE
                    ],
                    [
                        'file' => 'Аналогичный пример содержимого React-компонента www/frontend/themes/default/DefaultTheme.jsx:',
                        'language' => 'jsx',
                        'code' => <<<'CODE'
export default function DefaultTheme({title, subTitle}) {
  return (
    <>
      <h1>{title}</h1>
      <p>{subTitle}</p>
    </>
  );
}
CODE
                    ],
                    [
                        'file' => 'Пример содержимого www/frontend/themes/default/style.css:',
                        'language' => 'css',
                        'code' => <<<'CODE'
h1 {
   color: blue;
}

p {
   color: green;
}
CODE
                    ],
                ],
            ],
            'medusa-footer' => [
                'brand' => [
                    'name' => 'Medusa',
                    'logoAlt' => 'Логотип Medusa',
                ],
                'copyright' => sprintf('© %d Medusa Framework', date('Y')),
            ],
        ],
    ],
    'docs' => [
        'view' => [
            'html' => [
                'lang' => 'ru',
            ],
            'body' => [
                'class' => 'docs-page',
            ],
        ],
        'titleSuffix' => ' — Medusa',
        'header' => [
            'brand' => [
                'name' => 'Medusa',
                'logoAlt' => 'Логотип Medusa',
                'linkAriaLabel' => 'Medusa',
            ],
            'statusText' => 'Документация',
        ],
        'notFound' => [
            'title' => 'Страница не найдена',
            'description' => 'Выберите нужный раздел в навигации документации.',
        ],
        'copy' => [
            'menuLabel' => 'Разделы',
            'navigationLabel' => 'Навигация',
            'tocLabel' => 'Содержание страницы',
            'tocTitle' => 'На этой странице',
            'footer' => 'Medusa — документация для разработчиков.',
        ],
    ],
];
