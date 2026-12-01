<?php

namespace Tests\Feature\Modules;

use App\Models\User;
use App\Modules\Core\Services\ModuleDiscovery;
use App\Modules\Core\Services\ModuleManifest;
use App\Modules\Core\Services\ModuleState;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class ModuleSettingsTest extends TestCase
{
    use RefreshDatabase;

    private string $statePath;

    private string $storagePath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->fakeInstalled();

        $this->statePath = sys_get_temp_dir().'/sgcore-modstate-'.uniqid('', true).'.json';
        $this->storagePath = sys_get_temp_dir().'/sgcore-modstorage-'.uniqid('', true);

        config(['cms.modules.state_file' => $this->statePath]);
        config(['cms.modules.storage_path' => $this->storagePath]);
    }

    protected function tearDown(): void
    {
        File::delete($this->statePath);
        File::deleteDirectory($this->storagePath);

        parent::tearDown();
    }

    /**
     * @param  array<string, mixed>  $settingsSchema
     * @return array<string, mixed>
     */
    private function seedModuleWithSettings(string $slug, array $settingsSchema, ?string $name = null): array
    {
        $modulePath = $this->storagePath.'/'.$slug;
        File::ensureDirectoryExists($modulePath.'/Providers');

        $manifest = [
            'name' => $name ?? Str::title($slug),
            'version' => '1.0.0',
            'requires' => [],
        ];

        if ($settingsSchema !== []) {
            $manifest['settings'] = $settingsSchema;
        }

        File::put($modulePath.'/module.json', json_encode($manifest, JSON_UNESCAPED_SLASHES));
        File::put($modulePath.'/Providers/'.Str::studly($slug).'ServiceProvider.php', '<?php');

        app(ModuleState::class)->rememberInstall($slug, '1.0.0');

        return $manifest;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function whatsappSchema(): array
    {
        return [
            ['key' => 'phone', 'label' => 'Número do WhatsApp', 'type' => 'tel', 'required' => true, 'placeholder' => '5511999999999', 'help' => 'Com DDD.'],
            ['key' => 'message', 'label' => 'Mensagem de início de chat', 'type' => 'textarea', 'default' => 'Olá!'],
            ['key' => 'open_new_tab', 'label' => 'Abrir em nova aba', 'type' => 'checkbox', 'default' => true],
            ['key' => 'position', 'label' => 'Posição', 'type' => 'select', 'options' => ['bottom-right', ['value' => 'bottom-left', 'label' => 'Canto inferior esquerdo']], 'default' => 'bottom-right'],
        ];
    }

    public function test_gear_icon_appears_only_for_modules_that_declare_settings(): void
    {
        $admin = User::factory()->admin()->create();
        $this->seedModuleWithSettings('whatsapp', $this->whatsappSchema(), 'WhatsApp');
        $this->seedModuleWithSettings('sem_config', []);

        $this->actingAs($admin)
            ->get(route('admin.modulos.index'))
            ->assertOk()
            ->assertSee('/admin/modulos/whatsapp/configuracoes')
            ->assertSee(__('modules.configure'))
            ->assertDontSee('/admin/modulos/sem_config/configuracoes');
    }

    public function test_settings_screen_renders_declared_fields_and_defaults(): void
    {
        $admin = User::factory()->admin()->create();
        $this->seedModuleWithSettings('whatsapp', $this->whatsappSchema(), 'WhatsApp');

        $response = $this->actingAs($admin)->get(route('admin.modulos.configuracoes.edit', 'whatsapp'));

        $response->assertOk()
            ->assertSee(__('modules.configure_title'))
            ->assertSee('WhatsApp')
            ->assertSee('Número do WhatsApp')
            ->assertSee('name="settings.phone"', false)
            ->assertSee('type="tel"', false)
            ->assertSee('Mensagem de início de chat')
            ->assertSee('name="settings.message"', false)
            ->assertSee('Olá!')               // default da mensagem
            ->assertSee('name="settings.open_new_tab"', false)
            ->assertSee('value="bottom-right"', false)
            ->assertSee('Canto inferior esquerdo')
            ->assertSee('Com DDD.')
            ->assertSee('name="_token"', false)
            ->assertSee(route('admin.modulos.configuracoes.update', 'whatsapp'));
    }

    public function test_module_without_settings_returns_404(): void
    {
        $admin = User::factory()->admin()->create();
        $this->seedModuleWithSettings('sem_config', []);

        $this->actingAs($admin)
            ->get(route('admin.modulos.configuracoes.edit', 'sem_config'))
            ->assertNotFound();

        $this->actingAs($admin)
            ->post(route('admin.modulos.configuracoes.update', 'sem_config'), ['settings' => []])
            ->assertNotFound();
    }

    public function test_unknown_module_returns_404(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.modulos.configuracoes.edit', 'inexistente'))
            ->assertNotFound();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->seedModuleWithSettings('whatsapp', $this->whatsappSchema());

        $this->get(route('admin.modulos.configuracoes.edit', 'whatsapp'))
            ->assertRedirect(route('login'));
    }

    public function test_editor_cannot_access_module_settings(): void
    {
        $editor = User::factory()->editor()->create();
        $this->seedModuleWithSettings('whatsapp', $this->whatsappSchema());

        $this->actingAs($editor)
            ->get(route('admin.modulos.configuracoes.edit', 'whatsapp'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.modulos.configuracoes.update', 'whatsapp'), ['settings' => ['phone' => '123']])
            ->assertForbidden();
    }

    public function test_save_settings_persists_namespaced_values(): void
    {
        $admin = User::factory()->admin()->create();
        $this->seedModuleWithSettings('whatsapp', $this->whatsappSchema(), 'WhatsApp');

        $this->actingAs($admin)
            ->post(route('admin.modulos.configuracoes.update', 'whatsapp'), [
                'settings' => [
                    'phone' => '5511999999999',
                    'message' => 'Oi, tudo bem?',
                    'open_new_tab' => '1',
                    'position' => 'bottom-left',
                ],
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('settings', ['key' => 'module.whatsapp.phone', 'group' => 'module.whatsapp']);
        $this->assertDatabaseHas('settings', ['key' => 'module.whatsapp.message']);
        $this->assertDatabaseHas('settings', ['key' => 'module.whatsapp.position']);

        // contrato de leitura
        $this->assertSame('5511999999999', module_setting('whatsapp', 'phone'));
        $this->assertSame('Oi, tudo bem?', module_setting('whatsapp', 'message'));
        $this->assertSame('bottom-left', module_setting('whatsapp', 'position'));
        $this->assertSame('1', module_setting('whatsapp', 'open_new_tab'));

        $module = app(ModuleDiscovery::class)->find('whatsapp');
        $this->assertSame('5511999999999', $module->setting('phone'));
    }

    public function test_checkbox_unchecked_stores_zero(): void
    {
        $admin = User::factory()->admin()->create();
        $this->seedModuleWithSettings('whatsapp', $this->whatsappSchema());

        $this->actingAs($admin)
            ->post(route('admin.modulos.configuracoes.update', 'whatsapp'), [
                'settings' => ['phone' => '123', 'open_new_tab' => '0'],
            ])
            ->assertRedirect();

        $this->assertSame('0', module_setting('whatsapp', 'open_new_tab'));
    }

    public function test_untouched_optional_fields_keep_schema_default(): void
    {
        $admin = User::factory()->admin()->create();
        $this->seedModuleWithSettings('whatsapp', $this->whatsappSchema());

        // sem salvar nada: cai no default do schema
        $this->assertSame('Olá!', module_setting('whatsapp', 'message'));
        $this->assertSame('bottom-right', module_setting('whatsapp', 'position'));
        $this->assertSame(true, app(ModuleDiscovery::class)->find('whatsapp')->setting('open_new_tab'));
    }

    public function test_required_field_cannot_be_empty(): void
    {
        $admin = User::factory()->admin()->create();
        $this->seedModuleWithSettings('whatsapp', $this->whatsappSchema());

        $this->actingAs($admin)
            ->post(route('admin.modulos.configuracoes.update', 'whatsapp'), [
                'settings' => ['phone' => '', 'message' => 'oi'],
            ])
            ->assertSessionHasErrors('settings.phone');

        $this->assertDatabaseMissing('settings', ['key' => 'module.whatsapp.phone']);
    }

    public function test_number_select_and_email_validation(): void
    {
        $admin = User::factory()->admin()->create();
        $this->seedModuleWithSettings('cfg', [
            ['key' => 'quantity', 'label' => 'Qtd', 'type' => 'number'],
            ['key' => 'contact', 'label' => 'Email', 'type' => 'email'],
            ['key' => 'mode', 'label' => 'Modo', 'type' => 'select', 'options' => ['a', 'b']],
        ]);

        $this->actingAs($admin)
            ->post(route('admin.modulos.configuracoes.update', 'cfg'), [
                'settings' => ['quantity' => 'não-numero', 'contact' => 'email-invalido', 'mode' => 'z'],
            ])
            ->assertSessionHasErrors(['settings.quantity', 'settings.contact', 'settings.mode']);
    }

    public function test_invalid_settings_schema_makes_manifest_invalid(): void
    {
        $manifest = new ModuleManifest;

        $this->assertNull($manifest->validate(['name' => 'X', 'settings' => [
            ['key' => 'phone', 'type' => 'text'],
        ]]));

        $this->assertNotNull($manifest->validate(['name' => 'X', 'settings' => 'oops']));
        $this->assertNotNull($manifest->validate(['name' => 'X', 'settings' => [['label' => 'sem key']]]));
        $this->assertNotNull($manifest->validate(['name' => 'X', 'settings' => [['key' => 'a', 'type' => 'desconhecido']]]));
        $this->assertNotNull($manifest->validate(['name' => 'X', 'settings' => [['key' => 'a'], ['key' => 'a']]]));
        $this->assertNotNull($manifest->validate(['name' => 'X', 'settings' => [['key' => 'a', 'type' => 'select']]]));
    }

    public function test_module_can_point_settings_button_to_its_own_screen(): void
    {
        $admin = User::factory()->admin()->create();

        Route::get('/meu-config', fn () => 'ok')->name('meu_modulo.configuracoes.edit');
        app('router')->getRoutes()->refreshNameLookups();

        // módulo com tela própria (settings_route), SEM schema "settings"
        $modulePath = $this->storagePath.'/meu_modulo';
        File::ensureDirectoryExists($modulePath.'/Providers');
        File::put($modulePath.'/module.json', json_encode([
            'name' => 'Meu Módulo',
            'version' => '1.0.0',
            'requires' => [],
            'settings_route' => 'meu_modulo.configuracoes.edit',
        ], JSON_UNESCAPED_SLASHES));
        File::put($modulePath.'/Providers/MeuModuloServiceProvider.php', '<?php');
        app(ModuleState::class)->rememberInstall('meu_modulo', '1.0.0');

        $module = app(ModuleDiscovery::class)->find('meu_modulo');

        $this->assertNotNull($module);
        $this->assertTrue($module->valid);
        $this->assertFalse($module->hasSettings());
        $this->assertTrue($module->supportsSettings());
        $this->assertSame(route('meu_modulo.configuracoes.edit'), $module->settingsUrl());

        // engrenagem aponta para a tela própria do módulo
        $this->actingAs($admin)
            ->get(route('admin.modulos.index'))
            ->assertOk()
            ->assertSee(route('meu_modulo.configuracoes.edit'))
            ->assertDontSee('/admin/modulos/meu_modulo/configuracoes');

        // sem schema, a rota gerada pelo CMS não é usada
        $this->actingAs($admin)
            ->get(route('admin.modulos.configuracoes.edit', 'meu_modulo'))
            ->assertNotFound();
    }

    public function test_module_can_point_settings_button_to_a_custom_url(): void
    {
        $admin = User::factory()->admin()->create();

        $modulePath = $this->storagePath.'/meu_modulo';
        File::ensureDirectoryExists($modulePath.'/Providers');
        File::put($modulePath.'/module.json', json_encode([
            'name' => 'Meu Módulo',
            'version' => '1.0.0',
            'settings_url' => '/admin/meu-modulo/ajustes',
        ], JSON_UNESCAPED_SLASHES));
        File::put($modulePath.'/Providers/MeuModuloServiceProvider.php', '<?php');
        app(ModuleState::class)->rememberInstall('meu_modulo', '1.0.0');

        $module = app(ModuleDiscovery::class)->find('meu_modulo');

        $this->assertNotNull($module);
        $this->assertTrue($module->supportsSettings());
        $this->assertSame('/admin/meu-modulo/ajustes', $module->settingsUrl());

        $this->actingAs($admin)
            ->get(route('admin.modulos.index'))
            ->assertOk()
            ->assertSee('/admin/meu-modulo/ajustes');
    }

    public function test_settings_route_and_settings_url_must_be_strings(): void
    {
        $manifest = new ModuleManifest;

        $this->assertNotNull($manifest->validate(['name' => 'X', 'settings_route' => ['nope']]));
        $this->assertNotNull($manifest->validate(['name' => 'X', 'settings_url' => 123]));
        $this->assertNull($manifest->validate(['name' => 'X', 'settings_route' => 'a.b', 'settings_url' => '/x']));
    }
}
