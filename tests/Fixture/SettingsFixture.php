<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class SettingsFixture extends TestFixture
{
    public string $table = 'ib_settings';

    public array $records = [[
        'id' => 1,
        'setting_key' => 'title',
        'setting_value' => 'iroha Board Test',
    ]];
}
