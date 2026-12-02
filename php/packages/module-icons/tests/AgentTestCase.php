<?php

declare(strict_types=1);

namespace WebxUi\Icons\Tests;

use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Mcp\Server\Testing\TestResponse;
use WebxUi\Auth\Models\CmsUser;
use WebxUi\Auth\Models\Role;
use WebxUi\Mcp\Registry\ToolRegistry;
use WebxUi\Mcp\Server\RegistryTool;
use WebxUi\Mcp\Server\WebxServer;

/**
 * The module as an agent reaches it: a tool called through the registry, as an administrator.
 */
abstract class AgentTestCase extends TestCase
{
    /** A theme-default icon: a name the site may not take. */
    protected const string THEME_ICON = 'calendar';

    /** One colour, black: what a catalogue sends. */
    protected const string DECK = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="#000" d="M3 8h18v3H3z"/><path fill="#000" d="M5 11h2v8H5zm12 0h2v8h-2z"/></svg>';

    /**
     * A super administrator, or one with these permissions.
     *
     * @param  list<string>  $permissions
     */
    protected function admin(bool $super = true, array $permissions = []): CmsUser
    {
        static $count = 0;
        $count++;

        $user = CmsUser::query()->create([
            'name' => "Admin {$count}",
            'email' => "admin-{$count}@example.test",
            'password' => 'correct-horse-battery',
            'is_super' => $super,
            'is_active' => true,
        ]);

        if (! $super) {
            $role = Role::query()->create(['slug' => "role-{$count}", 'name' => 'Role', 'permissions' => $permissions]);
            $user->roles()->attach($role->getKey());
        }

        return $user;
    }

    /**
     * @param  array<string, mixed>  $arguments
     */
    protected function agent(string $tool, array $arguments = [], ?CmsUser $as = null): TestResponse
    {
        $bound = new RegistryTool($this->app->make(ToolRegistry::class)->tool($tool));

        return WebxServer::actingAs($as ?? $this->admin(), 'cms')->tool($bound, $arguments);
    }

    /**
     * @return array<string, mixed>
     */
    protected function content(TestResponse $response): array
    {
        $decoded = null;

        $response->assertStructuredContent(static function (AssertableJson $json) use (&$decoded): void {
            $decoded = $json->etc()->toArray();
        });

        return is_array($decoded) ? $decoded : [];
    }
}
