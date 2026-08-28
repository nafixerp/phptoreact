import fs from 'fs';
let src = fs.readFileSync(process.argv[2],'utf8');
const mdiItem = (label, code) => ({ label, code });
const body = src.replace(/^const MDI_MENU_LAYOUT = /,'').replace(/;\s*$/,'');
const MDI_MENU_LAYOUT = eval(body);
fs.writeFileSync(process.argv[3], JSON.stringify(MDI_MENU_LAYOUT,null,2));
let n=0, perms=new Set();
for (const top of MDI_MENU_LAYOUT) for (const g of (top.groups||[])) for (const it of (g.items||[])) { n++; perms.add(it.code); }
console.log('Top menus:', MDI_MENU_LAYOUT.length, '| items:', n, '| distinct perms:', perms.size);
console.log(MDI_MENU_LAYOUT.map(t=>t.label+' ('+(t.groups||[]).length+' groups)').join('\n'));
