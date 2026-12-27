<?php

namespace Pteroca\PelicanAddon\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\Users\UserUpdateService;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Pteroca\PelicanAddon\Http\Requests\PterocaRequest;
use Pteroca\PelicanAddon\Http\Requests\UpdateUserRequest;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

/**
 * The API of Pelican neither grants the Root Admin role nor changes accounts that have it,
 * so PteroCA could not manage its administrators without these endpoints.
 */
class UserController
{
    public function update(UpdateUserRequest $request, User $user, UserUpdateService $users, ConnectionInterface $connection): JsonResponse
    {
        $data = $request->validated();

        $connection->transaction(function () use ($request, $user, $users, $data) {
            $users->handle($user, collect($data)->except('root_admin')->all());

            // Without the role, the API key PteroCA is using would stop working
            if (isset($data['root_admin']) && !$user->is($request->user())) {
                $data['root_admin'] ? $user->assignRole(Role::getRootAdmin()) : $user->removeRole(Role::getRootAdmin());
            }
        });

        $user->refresh();

        return new JsonResponse([
            'object' => User::RESOURCE_NAME,
            'attributes' => [
                'id' => $user->id,
                'external_id' => $user->external_id,
                'uuid' => $user->uuid,
                'username' => $user->username,
                'email' => $user->email,
                'language' => $user->language,
                'root_admin' => $user->isRootAdmin(),
                'created_at' => $user->created_at->toAtomString(),
                'updated_at' => $user->updated_at->toAtomString(),
            ],
        ]);
    }

    public function delete(PterocaRequest $request, User $user): Response
    {
        if ($user->is($request->user())) {
            throw new AccessDeniedHttpException('The owner of the API key in use cannot be deleted.');
        }

        $user->delete();

        return new Response('', Response::HTTP_NO_CONTENT);
    }
}
