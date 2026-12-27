<?php

namespace Pteroca\PelicanAddon\Http\Controllers;

use App\Models\User;
use Filament\Auth\MultiFactor\MultiFactorChallenge;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Pteroca\PelicanAddon\Services\TokenVerifier;

class AuthorizeController
{
    public function __invoke(Request $request, TokenVerifier $tokens): JsonResponse|RedirectResponse
    {
        $userId = $tokens->userId($request->input('pteroca_sso_token'));
        if ($userId === null) {
            return new JsonResponse(['error' => 'Invalid token'], 401);
        }

        $user = User::query()->find($userId);
        if ($user === null) {
            return new JsonResponse(['error' => 'User not found'], 404);
        }

        if (MultiFactorChallenge::make()->hasEnabledProviders($user)) {
            return new JsonResponse(['error' => 'Cannot login with 2FA enabled'], 403);
        }

        auth()->guard()->login($user);

        return redirect()->to($this->safePath($request->input('pteroca_sso_redirect')));
    }

    /** Only same-origin relative paths are allowed as the target. */
    private function safePath(mixed $path): string
    {
        return is_string($path) && preg_match('#^/(?![/\\\\])[^\\\\\r\n]*$#', $path) === 1 ? $path : '/';
    }
}
