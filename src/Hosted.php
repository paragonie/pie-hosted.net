<?php
declare(strict_types=1);
namespace ParagonIE\Hosted;

use FastRoute\{
    Dispatcher,
    RouteCollector
};
use ParagonIE\Hosted\Handler\{
    IndexPage
};
use Slim\Psr7\{
    Headers,
    Response,
    Stream
};
use Slim\ResponseEmitter;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

/**
 * Class Hosted
 * @package ParagonIE\Hosted
 */
final class Hosted
{
    protected static ?Environment $twig = null;

    /**
     * @param Response $response
     * @return void
     */
    public static function finalizeOutput(Response $response): void
    {
        (new ResponseEmitter())->emit($response);
        exit(0);
    }

    /**
     * @param int $statusCode
     * @return Response
     */
    public static function getErrorPage(int $statusCode = 500): Response
    {
        return self::renderResponse(
            'error.twig',
            ['status' => $statusCode],
            null,
            $statusCode
        );
    }

    /**
     * @return \FastRoute\Dispatcher
     */
    public static function getRouteDispatcher(): Dispatcher
    {
        return \FastRoute\simpleDispatcher(function(RouteCollector $r) {
            $r->addRoute('GET', '/', IndexPage::class);
        });
    }

    public static function getTwig(): Environment
    {
        return self::$twig ??= new Environment(
            new FilesystemLoader(HOSTED_ROOT . '/templates')
        );
    }

    /**
     * All-in-one Response builder
     *
     * @param string $template
     * @param array $templateVariables
     * @param Headers|null $headers
     * @param int $statusCode
     * @return Response
     */
    public static function renderResponse(
        string $template,
        array $templateVariables = [],
        ?Headers $headers = null,
        int $statusCode = 200
    ): Response {
        return new Response(
            $statusCode,
            $headers,
            self::stringToStream(
                self::render($template, $templateVariables)
            )
        );
    }

    /**
     * @param string $template
     * @param array $args
     * @return string
     */
    public static function render(string $template, array $args = []): string
    {
        return self::getTwig()->render(
            $template,
            $args
        );
    }

    /**
     * @param string $input
     * @return Stream
     * @throws \Error
     */
    public static function stringToStream(string $input): Stream
    {
        $stream = \fopen('php://temp', 'w+');
        if (!\is_resource($stream)) {
            throw new \Error('Could not create stream');
        }
        \fwrite($stream, $input);
        \rewind($stream);
        return new Stream($stream);
    }
}
