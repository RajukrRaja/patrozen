import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import vm from 'node:vm';

const sandbox = { module: { exports: {} } };
vm.runInNewContext(fs.readFileSync(new URL('../../public/js/crm-data-workspace.js', import.meta.url), 'utf8'), sandbox);
const { csvCell, csvDocument, readPreferences, writePreferences, checkState } = sandbox.module.exports;

test('CSV exports escape quotes, separators and spreadsheet formulas', () => {
    assert.equal(csvCell('Patrozen, Inc.'), '"Patrozen, Inc."');
    assert.equal(csvCell('A "quoted" name'), '"A ""quoted"" name"');
    assert.equal(csvCell('  =SUM(A1:A2)'), '"\'=SUM(A1:A2)"');
    assert.equal(csvCell('+919999999999'), '"\'+919999999999"');
    assert.equal(csvDocument(['Name', 'Status'], [['Raju', 'Active']]), '"Name","Status"\r\n"Raju","Active"');
});

test('selection reflects empty, partial and complete pages', () => {
    assert.equal(checkState(0, 0).disabled, true);
    assert.equal(checkState(5, 2).indeterminate, true);
    assert.equal(checkState(5, 2).checked, false);
    assert.equal(checkState(5, 5).checked, true);
    assert.equal(checkState(5, 5).indeterminate, false);
});

test('column preferences are isolated by key and reject malformed values', () => {
    const storage = new Map();
    const adapter = { getItem: key => storage.get(key), setItem: (key, value) => storage.set(key, value) };
    writePreferences(adapter, 'user-1-leads', ['company-1']);
    assert.equal(readPreferences(adapter, 'user-1-leads')[0], 'company-1');
    assert.equal(readPreferences(adapter, 'user-2-leads').length, 0);
    adapter.setItem('user-1-leads', '{"bad":true}');
    assert.equal(readPreferences(adapter, 'user-1-leads').length, 0);
    adapter.setItem('user-1-leads', '["status-2",123,null]');
    assert.equal(readPreferences(adapter, 'user-1-leads').length, 1);
    assert.equal(readPreferences(null, 'user-1-leads').length, 0);
});
