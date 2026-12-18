import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');

const cssSrc = fs.existsSync(path.join(root, 'resources', 'css', 'clinic.css'))
    ? path.join(root, 'resources', 'css', 'clinic.css')
    : path.join(root, 'resources', 'css', 'app.css');
const cssOut = path.join(root, 'public', 'css', 'app.css');
const jsOut = path.join(root, 'public', 'js', 'app.js');

const jsSources = [
    path.join(root, 'resources', 'js', 'modules', 'delete-modal.js'),
    path.join(root, 'resources', 'js', 'modules', 'dashboard-charts.js'),
    path.join(root, 'resources', 'js', 'modules', 'patients.js'),
    path.join(root, 'resources', 'js', 'modules', 'appointments.js'),
    path.join(root, 'resources', 'js', 'app.js'),
];

function stripModuleSyntax(code) {
    return code
        .replace(/^\s*import\s+.*?;\s*$/gm, '')
        .replace(/^\s*export\s+function\s+/gm, 'function ')
        .trim();
}

function buildAssets() {
    fs.mkdirSync(path.dirname(cssOut), { recursive: true });
    fs.mkdirSync(path.dirname(jsOut), { recursive: true });

    // 1. Copy pure CSS
    fs.copyFileSync(cssSrc, cssOut);

    // 2. Bundle vanilla JS modules into one browser-ready IIFE
    const combined = jsSources
        .filter((file) => fs.existsSync(file))
        .map((file) => `// --- ${path.relative(root, file).replace(/\\/g, '/')} ---\n${stripModuleSyntax(fs.readFileSync(file, 'utf8'))}`)
        .join('\n\n');

    const wrapped = `(function () {\n'use strict';\n\n${combined}\n})();\n`;
    fs.writeFileSync(jsOut, wrapped, 'utf8');

    // 3. Copy local Chart.js UMD bundle if installed via npm (enables 100% offline charts)
    const chartSrc = path.join(root, 'node_modules', 'chart.js', 'dist', 'chart.umd.js');
    const chartOut = path.join(root, 'public', 'js', 'chart.umd.js');
    if (fs.existsSync(chartSrc)) {
        fs.copyFileSync(chartSrc, chartOut);
    }

    console.log(`[Clinic IMS] Assets built -> public/css/app.css & public/js/app.js (${new Date().toLocaleTimeString()})`);
}

buildAssets();

if (process.argv.includes('--watch')) {
    console.log('[Clinic IMS] Watching resources/css and resources/js for changes... Press Ctrl+C to stop.');
    for (const dir of [path.join(root, 'resources', 'css'), path.join(root, 'resources', 'js')]) {
        fs.watch(dir, { recursive: true }, (_eventType, filename) => {
            if (filename) {
                try {
                    buildAssets();
                } catch (err) {
                    console.error('[Clinic IMS] Build error:', err.message);
                }
            }
        });
    }
}
