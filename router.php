<?php
/**
 * Single-port development router for MHPTS.
 *
 * Public application:  /
 * Administration:      /system/
 */

$projectRoot = __DIR__;
$uriPath = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

$retiredRoutes = ['/payment/', '/booking/bookings.php', '/_debug_user.php'];
foreach ($retiredRoutes as $retiredRoute) {
    if ($uriPath === $retiredRoute || ($retiredRoute === '/payment/' && str_starts_with($uriPath, $retiredRoute))) {
        http_response_code(404);
        exit('Page not found.');
    }
}

if (str_contains($uriPath, "\0") || preg_match('#(?:^|/)\.\.(?:/|$)#', $uriPath)) {
    http_response_code(400);
    exit('Invalid request path.');
}

if ($uriPath === '/system') {
    header('Location: /system/');
    exit;
}

$isSystem = str_starts_with($uriPath, '/system/');
$relativePath = $isSystem ? substr($uriPath, strlen('/system/')) : ltrim($uriPath, '/');
$applicationRoot = $isSystem ? $projectRoot . '/system' : $projectRoot . '/web';

if ($relativePath === '' || str_ends_with($relativePath, '/')) {
    $relativePath .= 'index.php';
}

$target = $applicationRoot . '/' . $relativePath;
$realRoot = realpath($applicationRoot);
$realTarget = realpath($target);

if ($realTarget === false || !is_file($realTarget) || !str_starts_with($realTarget, $realRoot . DIRECTORY_SEPARATOR)) {
    http_response_code(404);
    exit('Page not found.');
}

if (strtolower(pathinfo($realTarget, PATHINFO_EXTENSION)) === 'php') {
    $_SERVER['SCRIPT_FILENAME'] = $realTarget;
    $_SERVER['SCRIPT_NAME'] = $uriPath;
    $_SERVER['PHP_SELF'] = $uriPath;
    chdir($applicationRoot);
    require $realTarget;
    return;
}

$mimeTypes = [
    'css' => 'text/css; charset=utf-8', 'js' => 'application/javascript; charset=utf-8',
    'json' => 'application/json; charset=utf-8', 'png' => 'image/png', 'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg', 'gif' => 'image/gif', 'svg' => 'image/svg+xml',
    'ico' => 'image/x-icon', 'woff' => 'font/woff', 'woff2' => 'font/woff2',
    'ttf' => 'font/ttf', 'map' => 'application/json'
];
$extension = strtolower(pathinfo($realTarget, PATHINFO_EXTENSION));
header('Content-Type: ' . ($mimeTypes[$extension] ?? 'application/octet-stream'));
header('Content-Length: ' . filesize($realTarget));
readfile($realTarget);
