import { readFileSync, writeFileSync } from 'node:fs';
import vm from 'node:vm';
const module = { exports: {} };
vm.runInNewContext(readFileSync(new URL('../public/js/crm-appearance.js', import.meta.url), 'utf8'), { module });
writeFileSync(new URL('../public/css/crm-appearance-options.css', import.meta.url), module.exports.buildAdvancedCss());
