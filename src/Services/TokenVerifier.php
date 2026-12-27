<?php

namespace Pteroca\PelicanAddon\Services;

use Carbon\FactoryImmutable;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Exception as JwtException;
use Lcobucci\JWT\Signer\Hmac\Sha256;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\UnencryptedToken;
use Lcobucci\JWT\Validation\Constraint\SignedWith;
use Lcobucci\JWT\Validation\Constraint\LooseValidAt;

final class TokenVerifier
{
    /** The Pelican user id carried by a valid token, or null. */
    public function userId(?string $token): ?int
    {
        $secret = (string) config('pteroca.sso_secret', '');
        if ($secret === '' || $token === null || $token === '') {
            return null;
        }

        try {
            $config = Configuration::forSymmetricSigner(new Sha256, InMemory::plainText($secret));
            $parsed = $config->parser()->parse($token);
            // LooseValidAt accepts a token without an expiry, so its presence is checked here.
            if (! $parsed instanceof UnencryptedToken || ! $parsed->claims()->has('exp') || ! $config->validator()->validate(
                $parsed,
                new SignedWith($config->signer(), $config->verificationKey()),
                new LooseValidAt(new FactoryImmutable),
            )) {
                return null;
            }

            $user = $parsed->claims()->get('user');

            return is_array($user) && is_numeric($user['id'] ?? null) ? (int) $user['id'] : null;
        } catch (JwtException) {
            return null;
        }
    }
}
