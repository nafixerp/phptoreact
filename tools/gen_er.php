<?php
$tables = json_decode(file_get_contents('docs/migration/_tables.json'), true);
$joins = [];
foreach (glob('backend/app/Http/Controllers/*.php') as $f) {
    $src = file_get_contents($f);
    // ->join('t as a', 'x.col', '=', 'y.col')  /  ->leftJoin(...)
    preg_match_all("/->(?:left|right|inner)?[Jj]oin\(\s*['\"]([a-z0-9_]+)(?:\s+as\s+([a-z0-9_]+))?['\"]\s*,\s*['\"]([a-z0-9_.]+)['\"]\s*,\s*['\"]?=?['\"]?\s*,?\s*['\"]([a-z0-9_.]+)['\"]/i", $src, $m, PREG_SET_ORDER);
    foreach ($m as $x) {
        $joins[] = ['file'=>basename($f,'.php'),'table'=>strtolower($x[1]),'l'=>strtolower($x[3]),'r'=>strtolower($x[4])];
    }
    // raw SQL joins
    preg_match_all("/JOIN\s+`?([a-z0-9_]+)`?\s+(?:AS\s+)?([a-z0-9_]*)\s*ON\s+([a-z0-9_.]+)\s*=\s*([a-z0-9_.]+)/i", $src, $m2, PREG_SET_ORDER);
    foreach ($m2 as $x) $joins[] = ['file'=>basename($f,'.php'),'table'=>strtolower($x[1]),'l'=>strtolower($x[3]),'r'=>strtolower($x[4])];
}
$pairs = [];
foreach ($joins as $j) {
    $lc = explode('.', $j['l']); $rc = explode('.', $r=$j['r']);
    $key = $j['table'].'|'.end($lc).'|'.end($rc);
    $pairs[$key] = ($pairs[$key] ?? 0) + 1;
}
arsort($pairs);
echo count($joins)." join expressions, ".count($pairs)." distinct patterns\n";
file_put_contents('docs/migration/_joins.json', json_encode($pairs, JSON_PRETTY_PRINT));
$i=0; foreach ($pairs as $k=>$v) { if($i++>=30) break; echo "$v  $k\n"; }
