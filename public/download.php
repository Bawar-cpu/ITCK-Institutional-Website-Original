<?php
// Standalone reproduction of the vulnerable route in routes/web.php:
//
//   Route::get('/research/files/{path}', function ($path) {
//       $file = public_path('research_static/files/' . $path);
//       if (file_exists($file)) { return response()->file($file); }
//       abort(404);
//   })->where('path', '.*');
//
// Same exact bug, same exact folder target (research_static/files),
// just reachable by plain Apache with no .htaccess/mod_rewrite/vhost
// required — so it works the same way vulntest/public/download.php did.
//
// CWE-22 — Path Traversal / Improper Limitation of a Pathname to a
// Restricted Directory. No check for ".." anywhere below.

$path = $_GET['path'] ?? '';

// __DIR__ here is this project's real public/ folder.
$file = __DIR__ . '/research_static/files/' . $path;

if (file_exists($file)) {
    header('Content-Type: text/plain');
    readfile($file);
} else {
    http_response_code(404);
    echo "404 Not Found";
}
