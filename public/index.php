<?php
declare(strict_types=1);
use ParagonIE\Hosted\Hosted;

require_once \dirname(__DIR__) . '/autoload.php';

error_reporting(E_ALL);
ini_set('display_errors', 'On');

$dispatcher = Hosted::getRouteDispatcher();

$httpMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = \rawurldecode(\explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0]);

// Let PHP's development server serve existing stylesheets and scripts.
if (PHP_SAPI === 'cli-server'
    && \preg_match('/\.(js|css)$/i', $uri)
    && \is_file(__DIR__ . $uri)
) {
    return false;
}

$routeInfo = $dispatcher->dispatch($httpMethod, $uri);
switch ($routeInfo[0]) {
    case FastRoute\Dispatcher::NOT_FOUND:
        $response = Hosted::getErrorPage(404);
        break;
    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
        $response = Hosted::getErrorPage(405);
        break;
    case FastRoute\Dispatcher::FOUND:
        $handler = $routeInfo[1];
        $vars = $routeInfo[2];
        if (\class_exists($handler)) {
            $handler = new $handler();
        }
        $response = \is_callable($handler) ? $handler(...$vars) : Hosted::getErrorPage();
        break;
    default:
        $response = Hosted::getErrorPage();
}
Hosted::finalizeOutput($response);
