import fs from 'fs';
const SP = process.argv[2];
let mod = fs.readFileSync(SP+'/modmap.js','utf8').replace(/^const moduleConfigMap = /,'').replace(/;\s*$/,'');
const moduleConfigMap = eval('('+mod+')');
const m = (label,id,icon,key) => ({label,id,icon,key});
let spec = fs.readFileSync(SP+'/menuspec.js','utf8').replace(/^const menuSpec = /,'').replace(/;\s*$/,'');
const menuSpec = eval(spec);
const ids = Object.keys(moduleConfigMap);
console.log('moduleConfigMap entries:', ids.length);
let n=0, leaves=[];
const walk=(nodes,path)=>{for(const x of nodes||[]){const p=[...path,x.label];
  if(x.children) walk(x.children,p); else {n++; leaves.push({label:x.label,id:x.id||null,icon:x.icon||null,key:x.key||null,path:p});}}}
for(const t of menuSpec){ walk(t.items,[t.label]); }
console.log('menuSpec leaves:', n, '| with id:', leaves.filter(l=>l.id).length);
const missing = leaves.filter(l=>l.id && !moduleConfigMap[l.id]);
console.log('leaves whose id is NOT in moduleConfigMap:', missing.length);
console.log(missing.slice(0,15).map(x=>x.id).join(', '));
fs.writeFileSync('docs/migration/_modules.json', JSON.stringify({moduleConfigMap, menuSpec, leaves},null,2));
