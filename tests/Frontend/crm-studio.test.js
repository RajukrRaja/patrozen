import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import vm from 'node:vm';

const sandbox = { module: { exports: {} }, URL };
vm.runInNewContext(fs.readFileSync(new URL('../../public/js/crm-studio.js', import.meta.url), 'utf8'), sandbox);
const { chooseTab, nextTab, normalizeText, initials, safeRecordUrl } = sandbox.module.exports;

test('dashboard selects the remembered tab only when its widgets are enabled', () => {
    assert.equal(chooseTab(['revenue', 'acquisition'], 'acquisition'), 'acquisition');
    assert.equal(chooseTab(['revenue'], 'distribution'), 'revenue');
    assert.equal(chooseTab([], 'revenue'), null);
});

test('dashboard keyboard navigation wraps and skips unavailable tabs', () => {
    const available = ['tasks', 'leads', 'invoices'];
    assert.equal(nextTab(available, 'tasks', 'ArrowLeft'), 'invoices');
    assert.equal(nextTab(available, 'invoices', 'ArrowRight'), 'tasks');
    assert.equal(nextTab(available, 'tasks', 'End'), 'invoices');
    assert.equal(nextTab(available, 'invoices', 'Home'), 'tasks');
    assert.equal(nextTab([], 'tasks', 'ArrowRight'), null);
});

test('record display normalizes whitespace and supports international names', () => {
    assert.equal(normalizeText('  Patrozen\n   CRM  '), 'Patrozen CRM');
    assert.equal(initials(' Raju Kumar '), 'RK');
    assert.equal(initials('प्रिया'), 'प');
    assert.equal(initials(''), '—');
});

test('record drawer navigates only to same-origin HTTP URLs', () => {
    const origin = 'https://patrozen.com';
    assert.equal(safeRecordUrl('/admin/users/42', origin), origin + '/admin/users/42');
    assert.equal(safeRecordUrl('https://patrozen.com/admin/projects/15', origin), origin + '/admin/projects/15');
    assert.equal(safeRecordUrl('https://example.com/admin/users/42', origin), null);
    assert.equal(safeRecordUrl('javascript:alert(1)', origin), null);
    assert.equal(safeRecordUrl('//example.com/admin/users/42', origin), null);
});
