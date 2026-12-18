import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();
const watchMode = process.argv.includes('--watch');

function copyRecursive(src, dest) {
    if (!fs.existsSync(src)) return;
    fs.mkdirSync(dest, { recursive: true });
    for (const entry of fs.readdirSync(src, { withFileTypes: true })) {
        const srcPath = path.join(src, entry.name);
        const destPath = path.join(dest, entry.name);
        if (entry.isDirectory()) {
            copyRecursive(srcPath, destPath);
        } else {
            fs.copyFileSync(srcPath, destPath);
        }
    }
}

function syncAll() {
    copyRecursive(path.join(root, 'resources', 'css'), path.join(root, 'public', 'css'));
    copyRecursive(path.join(root, 'resources', 'js'), path.join(root, 'public', 'js'));

    const chartSrc = path.join(root, 'node_modules', 'chart.js', 'dist', 'chart.umd.js');
    if (fs.existsSync(chartSrc)) {
        const vendorDir = path.join(root, 'public', 'js', 'vendor');
        fs.mkdirSync(vendorDir, { recursive: true });
        fs.copyFileSync(chartSrc, path.join(vendorDir, 'chart.umd.js'));
    }

    console.log(`[assets] Synced CSS and JS to public/ (${new Date().toLocaleTimeString()})`);
}

syncAll();

if (watchMode) {
    console.log('[assets] Watching resources/css and resources/js for changes... Press Ctrl+C to stop.');
    for (const dir of ['css', 'js']) {
        const target = path.join(root, 'resources', dir);
        if (fs.existsSync(target)) {
            fs.watch(target, { recursive: true }, () => {
                try {
                    syncAll();
                } catch (err) {
                    console.error('[assets] Sync error:', err.message);
                }
            });
        }
    }
}
