<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Identity\Exception;

final class IdentityException extends \RuntimeException implements \GalacticShrine\Translation\Contracts\TranslatableExceptionInterface
{
    use \GalacticShrine\Translation\Contracts\PublicException;
}
