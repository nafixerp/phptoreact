<?php
$tables = json_decode(file_get_contents('docs/migration/_tables.json'), true);
$usage = array_fill_keys(array_keys($tables), []);
$scan = function(string $dir, array $exts) use (&$usage) {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($it as $f) {
        if (!$f->isFile()) continue;
        $ok=false; foreach($exts as $e) if (str_ends_with($f->getFilename(), $e)) $ok=true;
        if(!$ok) continue;
        $src = file_get_contents($f->getPathname());
        $label = str_replace([$dir.'/','.blade.php','.php'],'',$f->getPathname());
        foreach (array_keys($usage) as $t) {
            if (preg_match('/(?<![a-z0-9_])'.preg_quote($t,'/').'(?![a-z0-9_])/i', $src)) {
                if (!in_array($label, $usage[$t], true)) $usage[$t][] = $label;
            }
        }
    }
};
$scan('backend/app', ['.php']);
$appOnly = array_map(fn($v)=>$v, $usage);
file_put_contents('docs/migration/_table_usage.json', json_encode($usage, JSON_PRETTY_PRINT));
$unused = array_keys(array_filter($usage, fn($v)=>count($v)===0));
echo "Referenced in app/: ".count(array_filter($usage, fn($v)=>count($v)>0))." / ".count($usage)."\n";
echo "Unreferenced: ".count($unused)."\n  ".implode(', ', $unused)."\n";
