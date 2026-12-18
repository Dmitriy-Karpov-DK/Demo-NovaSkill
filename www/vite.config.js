import {fileURLToPath, URL} from 'node:url';
import {join} from 'node:path';
import {readdirSync, readFileSync, statSync} from 'node:fs';
import {defineConfig} from 'vite';
import react from '@vitejs/plugin-react';
import vue from '@vitejs/plugin-vue';

function walk(directory) {
    try {
        return readdirSync(directory).flatMap((item) => {
            const path = join(directory, item);
            const stat = statSync(path);

            if (stat.isDirectory()) {
                return walk(path);
            }

            return [path];
        })
    } catch {
        return [];
    }
}

// https://vite.dev/config/
export default defineConfig(({mode}) => {
    let frontendConfigObject = {'src': [], 'out': {}, 'vite': {'alias': {}}};
    let json = {};
    let outDir = null;
    let alias = {};
    let input = [];

    try {
        json = JSON.parse(
            readFileSync(
                fileURLToPath(new URL('./config/frontend.json', import.meta.url)), 'utf8'
            )
        );

        if (json?.src) {
            frontendConfigObject.src = [
                ...frontendConfigObject.src,
                ...json.src,
            ];
        }

        if (json?.out) {
            frontendConfigObject.out = json.out;
        }

        if (json?.vite?.alias) {
            frontendConfigObject.vite.alias = Object.assign(frontendConfigObject.vite.alias, json.vite.alias);
        }
    } catch {
    }

    try {
        let modulesRoot = fileURLToPath(new URL('./modules', import.meta.url));
        let modules = readdirSync(modulesRoot).flatMap((item) => {
            const path = join(modulesRoot, item);
            const stat = statSync(path);

            if (stat.isDirectory()) {
                return [path];
            }

            return [];
        });

        for (let module of modules) {
            try {
                json = JSON.parse(
                    readFileSync(
                        module + '/config/frontend.json', 'utf8'
                    )
                );

                if (json?.src) {
                    frontendConfigObject.src = [
                        ...frontendConfigObject.src,
                        ...json.src,
                    ];
                }

                if (json?.vite?.alias) {
                    frontendConfigObject.vite.alias = Object.assign(frontendConfigObject.vite.alias, json.vite.alias);
                }
            } catch {
            }
        }
    } catch {
    }

    for (let src of frontendConfigObject.src) {
        if (!src.path) {
            continue;
        }

        let entries = src.vite?.entries;

        if (entries && !Array.isArray(entries)) {
            continue;
        }

        if (!entries || !entries.length) {
            entries = ['entry.js', 'entry.jsx', 'entry.ts', 'entry.tsx'];
        }

        input = input.concat(
            walk(
                fileURLToPath(new URL('./' + src.path.replace(/^\/+|\/+$/g, ''), import.meta.url))
            ).filter(
                (file) => entries.some((entry) => file.endsWith(join('', entry)))
            )
        );
    }

    if (frontendConfigObject.out?.path) {
        outDir = frontendConfigObject.out.path.replace(/^\/+|\/+$/g, '');
    }

    if (frontendConfigObject.vite?.alias) {
        for (let aliasName in frontendConfigObject.vite.alias) {
            if (frontendConfigObject.vite.alias.hasOwnProperty(aliasName)) {
                let aliasPath = frontendConfigObject.vite.alias[aliasName];

                alias[aliasName] = fileURLToPath(new URL('./' + aliasPath.replace(/^\/+|\/+$/g, ''), import.meta.url));
            }
        }
    }

    return {
        base: `/${outDir}`,
        plugins: [
            react(),
            vue(),
        ],
        resolve: {
            alias,
        },
        server: {
            cors: true,
        },
        build: {
            outDir,
            assetsDir: '',
            manifest: true,
            rolldownOptions: {
                input,
            },
        },
    };
})
