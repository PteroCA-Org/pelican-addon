<?php

namespace Pteroca\PelicanAddon\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Pteroca\PelicanAddon\Http\Requests\PterocaRequest;

class VersionController
{
    public function __invoke(PterocaRequest $request): JsonResponse
    {
        $manifest = json_decode((string) file_get_contents(plugin_path('pteroca', 'plugin.json')), true);

        return new JsonResponse(['version' => $manifest['version'] ?? null, 'panel_version' => config('app.version')]);
    }
}
