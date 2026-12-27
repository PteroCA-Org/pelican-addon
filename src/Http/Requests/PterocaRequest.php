<?php

namespace Pteroca\PelicanAddon\Http\Requests;

use App\Http\Requests\Api\Application\ApplicationApiRequest;
use App\Models\Allocation;
use App\Models\Database;
use App\Models\DatabaseHost;
use App\Models\Egg;
use App\Models\Mount;
use App\Models\Node;
use App\Models\Plugin;
use App\Models\Role;
use App\Models\Server;
use App\Models\User;
use App\Models\WebhookConfiguration;
use App\Services\Acl\Api\AdminAcl;

class PterocaRequest extends ApplicationApiRequest
{
    /**
     * A client key gives full access to its account, root administrators included. So only an API key
     * that already has full access may issue one. The list is fixed on purpose: a resource added
     * by a future Pelican release must not lock out the keys that are in use.
     */
    private const RESOURCES = [
        Server::RESOURCE_NAME,
        Node::RESOURCE_NAME,
        Allocation::RESOURCE_NAME,
        User::RESOURCE_NAME,
        Egg::RESOURCE_NAME,
        DatabaseHost::RESOURCE_NAME,
        Database::RESOURCE_NAME,
        Mount::RESOURCE_NAME,
        Role::RESOURCE_NAME,
        Plugin::RESOURCE_NAME,
        WebhookConfiguration::RESOURCE_NAME,
    ];

    protected ?string $resource = User::RESOURCE_NAME;

    protected int $permission = AdminAcl::WRITE;

    public function authorize(): bool
    {
        if (!parent::authorize() || !$this->user()->isRootAdmin()) {
            return false;
        }

        foreach (self::RESOURCES as $resource) {
            if (!$this->canAccess($resource, AdminAcl::WRITE)) {
                return false;
            }
        }

        return true;
    }

    /** @return array<string, string|string[]> */
    public function rules(): array
    {
        return [
            'description' => ['sometimes', 'nullable', 'string', 'max:500'],
            'allowed_ips' => ['sometimes', 'array'],
            'allowed_ips.*' => ['string'],
        ];
    }
}
