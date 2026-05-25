<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$base = dirname($_SERVER['SCRIPT_NAME'] ?? '');
$base = $base === '\\' || $base === '/' ? '' : str_replace('\\', '/', $base);
if ($base && str_starts_with($path, $base)) {
    $path = substr($path, strlen($base)) ?: '/';
}
$path = '/' . trim($path, '/');
if ($path !== '/') {
    $path = rtrim($path, '/');
}

$routes = [
    '/' => 'home',
    '/vacancies' => 'vacancies',
    '/applicants' => 'applicants',
    '/employers' => 'employers',
    '/news' => 'news',
    '/articles' => 'articles',
    '/programs' => 'programs',
    '/contacts' => 'contacts',
    '/search' => 'search',
    '/login' => 'login',
    '/register' => 'register',
    '/logout' => 'logout',
    '/dashboard' => 'dashboard',
    '/sitemap' => 'sitemap',
    '/404' => '404',
];

$page = $routes[$path] ?? null;

if ($page === null && preg_match('#^/(news|articles|programs|vacancies)/([a-z0-9-]+)$#', $path, $matches)) {
    render_detail($matches[1], $matches[2]);
    exit;
}

if ($page === 'logout') {
    logout_user();
    redirect('/login');
}

if ($page === null) {
    http_response_code(404);
    $page = '404';
}

render_page($page);
