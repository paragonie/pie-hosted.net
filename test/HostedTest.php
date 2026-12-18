<?php
declare(strict_types=1);
namespace ParagonIE\Hosted\Tests;

use FastRoute\Dispatcher;
use ParagonIE\Hosted\Handler\IndexPage;
use ParagonIE\Hosted\Hosted;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Slim\Psr7\Headers;

final class HostedTest extends TestCase
{
    public function testHomePage(): void
    {
        $route = Hosted::getRouteDispatcher()->dispatch('GET', '/');
        self::assertSame(Dispatcher::FOUND, $route[0]);
        self::assertSame(IndexPage::class, $route[1]);

        $response = (new IndexPage())();
        self::assertSame(200, $response->getStatusCode());
        self::assertStringContainsString('PIE-Hosted Services', (string) $response->getBody());
    }

    public static function errorPages(): array
    {
        return [
            [404, 'Not Found'],
            [405, 'Method Not Allowed'],
            [500, 'Internal Server Error'],
        ];
    }

    #[DataProvider('errorPages')]
    public function testErrorPage(int $status, string $message): void
    {
        $response = Hosted::getErrorPage($status);
        self::assertSame($status, $response->getStatusCode());
        self::assertStringContainsString("HTTP $status / $message", (string) $response->getBody());
    }

    public function testCustomHeaders(): void
    {
        $headers = new Headers(['Content-Language' => 'en']);
        $response = Hosted::renderResponse('index.twig', headers: $headers);
        self::assertSame('en', $response->getHeaderLine('Content-Language'));
    }
}
