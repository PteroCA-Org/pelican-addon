<?php

namespace Pteroca\PelicanAddon\Http\Controllers;

use App\Models\ApiKey;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Pteroca\PelicanAddon\Http\Requests\PterocaRequest;

class ApiKeyController
{
    public function store(PterocaRequest $request, User $user): JsonResponse
    {
        $token = $user->createToken($request->input('description'), $request->input('allowed_ips', []));
        $key = $token->accessToken;

        return new JsonResponse([
            'object' => ApiKey::RESOURCE_NAME,
            'attributes' => [
                'identifier' => $key->identifier,
                'description' => $key->memo,
                'allowed_ips' => $key->allowed_ips,
                'last_used_at' => null,
                'created_at' => $key->created_at->toAtomString(),
            ],
            'meta' => ['secret_token' => $token->plainTextToken],
        ]);
    }

    public function delete(PterocaRequest $request, User $user, string $identifier): Response
    {
        $user->apiKeys()->where('key_type', ApiKey::TYPE_ACCOUNT)->where('identifier', $identifier)->firstOrFail()->delete();

        return new Response('', 204);
    }
}
