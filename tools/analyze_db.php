<?php
$ddl = file_get_contents($argv[1]);
$blocks = preg_split('/(?=^CREATE TABLE )/m', $ddl, -1, PREG_SPLIT_NO_EMPTY);
$tables = [];
foreach ($blocks as $b) {
    if (!preg_match('/^CREATE TABLE `([^`]+)`/', $b, $m)) continue;
    $name = $m[1];
    $cols = []; $pk = []; $keys = []; $uniq = []; $fks = [];
    foreach (explode("\n", $b) as $line) {
        $line = trim(rtrim(trim($line), ','));
        if (preg_match('/^`([^`]+)`\s+(.+)$/', $line, $c)) {
            $def = $c[2];
            $cols[] = [
                'name' => $c[1],
                'type' => preg_match('/^([a-z]+(\([^)]*\))?( unsigned)?)/i', $def, $t) ? $t[1] : $def,
                'null' => stripos($def,'NOT NULL') === false,
                'default' => preg_match("/DEFAULT\s+('[^']*'|[^\s,]+)/i", $def, $d) ? $d[1] : null,
                'extra' => stripos($def,'AUTO_INCREMENT') !== false ? 'auto_increment' : '',
            ];
        } elseif (preg_match('/^PRIMARY KEY \((.+)\)$/', $line, $c)) {
            $pk = array_map(fn($x)=>trim($x,'` '), explode(',', $c[1]));
        } elseif (preg_match('/^UNIQUE KEY `([^`]+)` \((.+)\)$/', $line, $c)) {
            $uniq[$c[1]] = array_map(fn($x)=>trim($x,'` '), explode(',', $c[2]));
        } elseif (preg_match('/^KEY `([^`]+)` \((.+)\)$/', $line, $c)) {
            $keys[$c[1]] = array_map(fn($x)=>trim($x,'` '), explode(',', $c[2]));
        } elseif (preg_match('/FOREIGN KEY \((.+?)\) REFERENCES `([^`]+)` \((.+?)\)/', $line, $c)) {
            $fks[] = ['cols'=>$c[1], 'ref_table'=>$c[2], 'ref_cols'=>$c[3]];
        }
    }
    $tables[strtolower($name)] = compact('name','cols','pk','keys','uniq','fks');
}
file_put_contents($argv[2], json_encode($tables, JSON_PRETTY_PRINT));
echo count($tables)." tables parsed\n";
$totalCols = 0; foreach ($tables as $t) $totalCols += count($t['cols']);
echo "$totalCols columns total\n";
$fk=0; foreach ($tables as $t) $fk += count($t['fks']);
echo "$fk declared foreign keys\n";
