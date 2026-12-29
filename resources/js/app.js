import './bootstrap';
import '../css/app.css';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';

const appName = import.meta.env.VITE_APP_NAME || 'ParkTrack';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) => {
        const pages = import.meta.glob([
            './pages/**/*.vue',
            '../../Modules/*/resources/js/pages/**/*.vue',
        ]);

        if (name.includes('::')) {
            const [moduleName, pageName] = name.split('::');

            return resolvePageComponent(
                `../../Modules/${moduleName}/resources/js/pages/${pageName}.vue`,
                pages,
            );
        }

        return resolvePageComponent(`./pages/${name}.vue`, pages);
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: '#1D4ED8',
    },
});
