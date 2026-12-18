<?php
declare(strict_types=1);
namespace ParagonIE\Hosted\Handler;

use Override;
use ParagonIE\Hosted\HandlerInterface;
use ParagonIE\Hosted\Hosted;

/**
 * Class IndexPage
 * @package ParagonIE\Hosted\Handler
 */
final class IndexPage implements HandlerInterface
{
    #[Override]
    public function __invoke()
    {
        return Hosted::renderResponse('index.twig');
    }
}
