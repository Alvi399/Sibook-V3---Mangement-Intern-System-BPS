import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import '../css/app.css';
import Layout from './Components/Layout';
import React from 'react';

createInertiaApp({
    resolve: name => {
        const pages = import.meta.glob('./Pages/**/*.tsx', { eager: true });
        let page: any = pages[`./Pages/${name}.tsx`];
        
        // Wrap Dashboard, Presensi, Logbook, Perizinan with Layout by default
        if (name !== 'LandingPage' && name !== 'PermohonanMagang' && !name.startsWith('Auth/')) {
            page.default.layout = page.default.layout || ((pageContent: React.ReactNode) => <Layout>{pageContent}</Layout>);
        }
        
        return page;
    },
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
});
