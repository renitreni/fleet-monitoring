import test, { before, after } from 'node:test';
import assert from 'node:assert/strict';
import React from 'react';
import { renderToStaticMarkup } from 'react-dom/server';
import { createServer } from 'vite';
import react from '@vitejs/plugin-react';
import { fileURLToPath } from 'node:url';

let server;
let HealthScore;
let describeFactor;
let barHeights;

before(async () => {
    server = await createServer({
        configFile: false,
        plugins: [react()],
        resolve: { alias: { '@': fileURLToPath(new URL('../../resources/js', import.meta.url)) } },
        server: { middlewareMode: true, hmr: false },
        appType: 'custom',
    });
    ({ default: HealthScore, describeFactor } = await server.ssrLoadModule('/resources/js/Components/HealthScore.jsx'));
    ({ barHeights } = await server.ssrLoadModule('/resources/js/Components/CostSection.jsx'));
});

after(async () => {
    await server?.close();
});

test('describeFactor explains known and per-type penalties', () => {
    assert.equal(describeFactor('oil_overdue'), 'Oil change is overdue');
    assert.equal(describeFactor('tires_overdue'), 'Tires is overdue');
    assert.equal(describeFactor('brakes_due_soon'), 'Brakes is due soon');
    assert.equal(describeFactor('mystery'), 'mystery');
});

test('HealthScore shows the score, label and penalties', () => {
    const html = renderToStaticMarkup(
        React.createElement(HealthScore, {
            health: { score: 65, label: 'fair', factors: [{ key: 'stale_mileage', penalty: 10 }] },
        })
    );

    assert.match(html, />65</);
    assert.match(html, /Fair/);
    assert.match(html, /−10 · Mileage has not been updated/);
});

test('HealthScore celebrates a perfect score', () => {
    const html = renderToStaticMarkup(
        React.createElement(HealthScore, { health: { score: 100, label: 'good', factors: [] } })
    );

    assert.match(html, /Everything is up to date/);
});

test('barHeights scales months relative to the biggest spend', () => {
    assert.deepEqual(barHeights([{ total: 50 }, { total: 100 }, { total: 0 }]), [50, 100, 0]);
    assert.deepEqual(barHeights([{ total: 0 }, { total: 0 }]), [0, 0]);
});
