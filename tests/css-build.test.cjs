const assert = require('node:assert/strict');
const test = require('node:test');
const postcss = require('postcss');
const autoprefixer = require('autoprefixer');
const cssnano = require('cssnano');

function processCSS(css) {
    return postcss([autoprefixer(), cssnano({ preset: 'default' })])
        .process(css, { from: undefined });
}

test('minification preserves custom properties and ordered color fallbacks', async () => {
    const result = await processCSS(`
        .card {
            --accent: #123456;
            color: red;
            color: var(--accent);
        }
    `);
    const declarations = result.root.first.nodes;

    assert.equal(declarations.find(node => node.prop === '--accent').value, '#123456');
    assert.deepEqual(declarations.filter(node => node.prop === 'color').map(node => node.value),
        ['red', 'var(--accent)']);
});

test('SVG optimization applies child, class, and attribute selectors correctly', async () => {
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 48 48">
        <style>g > rect[data-kind="accent"] { fill: #ff0000 } g > .accent { stroke: #0000ff }</style>
        <g><rect class="accent" data-kind="accent" width="48" height="48"/></g>
    </svg>`;
    const result = await processCSS(`.icon { background-image: url("data:image/svg+xml,${encodeURIComponent(svg)}"); }`);
    const value = result.root.first.nodes.find(node => node.prop === 'background-image').value;
    const uri = value.slice(4, -1).trim().replace(/^(['"])(.*)\1$/s, '$2');
    const optimized = decodeURIComponent(uri.slice(uri.indexOf(',') + 1));

    assert.match(uri, /^data:image\/svg\+xml(?:;charset=utf-8)?,/);
    assert.match(optimized, /viewBox=["']0 0 48 48["']/);
    const shape = optimized.match(/<(?:path|rect)\b[^>]*>/)?.[0];
    assert.ok(shape, 'The visible shape must survive SVG optimization');
    const style = shape.match(/\bstyle=(["'])(.*?)\1/)?.[2] ?? '';
    const declarations = postcss.parse(`.shape { ${style} }`).first.nodes;
    const paint = property => shape.match(new RegExp(`\\b${property}=["']([^"']+)["']`))?.[1]
        ?? declarations.find(node => node.prop === property)?.value;
    assert.match(paint('fill'), /^(?:red|#f00|#ff0000)$/);
    assert.match(paint('stroke'), /^(?:blue|#00f|#0000ff)$/);
    assert.doesNotMatch(optimized, /<style\b/);
});

test('minification preserves external SVG URL query parameters and fragments', async () => {
    const result = await processCSS('.icon { background: url("/img/logo.svg?theme=dark#mark"); }');

    assert.ok(result.css.includes('/img/logo.svg?theme=dark#mark'));
});
