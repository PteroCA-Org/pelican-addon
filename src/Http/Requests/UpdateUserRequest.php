<?php

namespace Pteroca\PelicanAddon\Http\Requests;

use App\Models\User;

class UpdateUserRequest extends PterocaRequest
{
    /** @return array<string, string|string[]> */
    public function rules(): array
    {
        $rules = collect(User::getRulesForUpdate($this->parameter('user', User::class)))
            ->only(['email', 'username', 'password'])
            ->map(fn (array $rules) => ['sometimes', ...$rules])
            ->all();

        return [...$rules, 'root_admin' => ['sometimes', 'boolean']];
    }
}
