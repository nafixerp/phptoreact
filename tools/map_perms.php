<?php
require 'backend/vendor/autoload.php';
$app = require 'backend/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$routes = json_decode(file_get_contents('docs/migration/_routes.json'), true);
$map = [];
foreach ($routes as $r) {
    $uri = $r['uri'];
    if (str_contains($uri, '{')) $uri = preg_replace('/\{[^}]+\}/', '1', $uri);
    $req = Illuminate\Http\Request::create('/'.ltrim($uri,'/'), 'GET');
    try { $p = App\Enums\Permission::matchPermissionForRequest($req); }
    catch (\Throwable $e) { $p = null; }
    $map[$r['uri']] = $p;
}
file_put_contents('docs/migration/_route_perms.json', json_encode($map, JSON_PRETTY_PRINT));
$with = count(array_filter($map)); 
echo "Routes with a resolved permission: $with / ".count($map)."\n";
$perms = array_unique(array_filter(array_values($map)));
sort($perms);
echo "Distinct permissions reachable from routes: ".count($perms)."\n";
