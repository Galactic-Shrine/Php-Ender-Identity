<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Identity;

use GalacticShrine\Ender\Contracts\Identity\IdentifierFactoryInterface;
use GalacticShrine\Ender\Contracts\Identity\IdentifierInterface;
use GalacticShrine\Ender\Identity\Exception\IdentityException;

/** Pluggable identity services. Each application explicitly selects its default factory. */
final class IdentityManager implements IdentifierFactoryInterface
{
    /** @var array<string, IdentifierFactoryInterface> */
    private array $Providers = [];

    public function __construct(private string $DefaultProvider = 'gsid') {}

    public function Register(string $Name, IdentifierFactoryInterface $Provider): void
    {
        if (!preg_match('/\A[a-z][a-z0-9_-]*\z/D', $Name)) {
            throw IdentityException::ForPublicMessage('ender.identity.provider_name_invalid', 'The identifier provider name is invalid.', 'Invalid identifier provider name.');
        }
        $this->Providers[$Name] = $Provider;
    }

    public function Select(string $Name): void
    {
        if (!isset($this->Providers[$Name])) {
            throw IdentityException::ForPublicMessage('ender.identity.provider_unknown', 'The requested identifier provider is unknown.', 'Unknown identity provider: ' . $Name);
        }
        $this->DefaultProvider = $Name;
    }

    public function GetProvider(): string
    {
        return $this->DefaultProvider;
    }

    public function Generate(): IdentifierInterface
    {
        return $this->GetFactory()->Generate();
    }

    public function FromString(string $Value): IdentifierInterface
    {
        return $this->GetFactory()->FromString($Value);
    }

    private function GetFactory(): IdentifierFactoryInterface
    {
        return $this->Providers[$this->DefaultProvider]
            ?? throw IdentityException::ForPublicMessage('ender.identity.provider_unconfigured', 'The identifier provider is not configured.', 'Identity provider is not configured: ' . $this->DefaultProvider);
    }
}
