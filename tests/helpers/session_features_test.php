<?php

namespace MUCRM\Tests\helpers;

use MUCRM\engine\core\config as core_config;
use MUCRM\engine\support\config\config as support_config;
use MUCRM\engine\support\session_features;
use MUCRM\engine\support\session_provider;
use PHPUnit\Framework\TestCase;

class session_features_test extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        support_config::set('system.timestamp', 'America/Sao_Paulo');
        core_config::set('system.timestamp', 'America/Sao_Paulo');
        support_config::set('system.license.master_key', 'test-master-key-session-features');
        core_config::set('system.license.master_key', 'test-master-key-session-features');
    }

    protected function tearDown(): void
    {
        support_config::set('license', null);
        core_config::set('license', null);

        parent::tearDown();
    }

    private function set_runtime(array $payload): void
    {
        support_config::set('license', $payload);
        core_config::set('license', $payload);
    }

    public function test_legacy_without_plugins_field(): void
    {
        $this->set_runtime([
            'domain'  => 'localhost',
            'expires' => '2099-12-31',
        ]);

        $this->assertTrue(session_features::is_active());
        $this->assertFalse(session_features::has_plugin('finance'));
        $this->assertFalse(has_plugin('finance'));
    }

    public function test_active_with_empty_plugins(): void
    {
        $this->set_runtime([
            'domain'  => 'localhost',
            'expires' => '2099-12-31',
            'plugins' => [],
        ]);

        $this->assertTrue(session_features::is_active());
        $this->assertFalse(session_features::has_plugin('finance'));
    }

    public function test_plugin_active_bool(): void
    {
        $this->set_runtime([
            'expires' => '2099-12-31',
            'plugins' => [
                'finance'  => true,
                'rankings' => false,
            ],
        ]);

        $this->assertTrue(session_features::has_plugin('finance'));
        $this->assertTrue(has_plugin('finance'));
        $this->assertTrue(session_provider::has_feature('finance'));
        $this->assertFalse(session_features::has_plugin('rankings'));
        $this->assertTrue(session_features::plugin('finance'));
        $this->assertFalse(session_features::plugin('rankings'));
    }

    public function test_plugin_missing(): void
    {
        $this->set_runtime([
            'expires' => '2099-12-31',
            'plugins' => [
                'finance' => true,
            ],
        ]);

        $this->assertFalse(session_features::has_plugin('rankings'));
        $this->assertNull(session_features::plugin('rankings'));
    }

    public function test_plugin_status_map_format(): void
    {
        $this->set_runtime([
            'expires' => '2099-12-31',
            'plugins' => [
                'finance' => ['status' => true],
                'vip'     => ['status' => false],
            ],
        ]);

        $this->assertTrue(session_features::has_plugin('finance'));
        $this->assertFalse(session_features::has_plugin('vip'));
    }

    public function test_plugin_expires_ignored_when_status_true(): void
    {
        // Compat: se o servidor ainda mandar expires no mapa, ignora.
        $this->set_runtime([
            'expires' => '2099-12-31',
            'plugins' => [
                'finance' => [
                    'status'  => true,
                    'expires' => '2020-01-01',
                ],
            ],
        ]);

        $this->assertTrue(session_features::has_plugin('finance'));
    }

    public function test_main_expired_blocks_plugin(): void
    {
        $this->set_runtime([
            'expires' => '2020-01-01',
            'plugins' => [
                'finance' => true,
            ],
        ]);

        $this->assertFalse(session_features::is_active());
        $this->assertFalse(session_features::has_plugin('finance'));
    }

    public function test_toggle_plugin_status(): void
    {
        $this->set_runtime([
            'expires' => '2099-12-31',
            'plugins' => [
                'finance'  => false,
                'rankings' => true,
            ],
        ]);

        $this->assertFalse(session_features::has_plugin('finance'));
        $this->assertTrue(session_features::has_plugin('rankings'));

        $this->set_runtime([
            'expires' => '2099-12-31',
            'plugins' => [
                'finance'  => true,
                'rankings' => true,
            ],
        ]);

        $this->assertTrue(session_features::has_plugin('finance'));
        $this->assertTrue(session_features::has_plugin('rankings'));
    }

    public function test_tampered_runtime_file_fails_integrity(): void
    {
        $payload = [
            'domain'  => 'localhost',
            'expires' => '2099-12-31',
            'plugins' => [
                'finance' => true,
            ],
        ];

        $content = session_provider::generate($payload);
        $path    = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'mucrm_session_features_' . uniqid('', true) . '.dat';

        file_put_contents($path, $content);

        $valid = session_provider::validate($path);
        $this->assertSame('2099-12-31', $valid['expires']);
        $this->assertTrue($valid['plugins']['finance']);

        $lines    = file($path, FILE_IGNORE_NEW_LINES);
        $tampered = false;

        foreach ($lines as $i => $line) {
            if (!str_starts_with($line, 'SESSION_META_')) {
                continue;
            }

            $prefix = 'SESSION_META_';
            $raw    = gzuncompress(base64_decode(substr($line, strlen($prefix))));
            [$json, $signature] = explode('||', $raw, 2);
            $data               = json_decode($json, true);
            $data['expires']    = '2099-01-01';
            $forged             = json_encode($data) . '||' . $signature;
            $lines[$i]          = $prefix . base64_encode(gzcompress($forged));
            $tampered           = true;
            break;
        }

        $this->assertTrue($tampered);
        file_put_contents($path, implode("\n", $lines));

        try {
            $this->expectException(\Exception::class);
            $this->expectExceptionMessageMatches('/Tamper/i');
            session_provider::validate($path);
        } finally {
            @unlink($path);
        }
    }

    public function test_legacy_plugins_list_format(): void
    {
        $this->set_runtime([
            'expires' => '2099-12-31',
            'plugins' => ['finance', 'rankings'],
        ]);

        $this->assertTrue(session_features::has_plugin('finance'));
        $this->assertTrue(session_features::has_plugin('rankings'));
        $this->assertFalse(session_features::has_plugin('vip'));
    }

    public function test_lifetime_main_license(): void
    {
        $this->set_runtime([
            'expires' => 'lifetime',
            'plugins' => [
                'finance' => true,
            ],
        ]);

        $this->assertTrue(session_features::is_active());
        $this->assertTrue(session_features::has_plugin('finance'));
    }
}
