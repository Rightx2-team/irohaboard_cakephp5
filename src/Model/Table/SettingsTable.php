<?php
/**
 * iroha Board Project
 *
 * @author        Kotaro Miura
 * @copyright     2015-2021 iroha Soft, Inc. (https://irohasoft.jp)
 * @link          https://irohaboard.irohasoft.jp
 * @license       https://www.gnu.org/licenses/gpl-3.0.en.html GPL License
 */
declare(strict_types=1);

namespace App\Model\Table;

use Cake\Validation\Validator;

/**
 * @extends \App\Model\Table\AppTable<\App\Model\Entity\Setting>
 */
class SettingsTable extends AppTable
{
    /**
     * Configure the table, its associations and its behaviors.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('ib_settings');
        $this->addBehavior('Timestamp');
        $this->setPrimaryKey('id');
    }

    /**
     * Define the default validation rules for this table.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator->notEmptyString('setting_key');
        $validator->notEmptyString('setting_value');

        return $validator;
    }

    /**
     * Get the list of system setting values. / システム設定の値のリストを取得
     *
     * @return array<string, string> List of setting values (associative array). / 設定値リスト（連想配列）
     */
    public function getSettings(): array
    {
        $rows = $this->rawQuery('SELECT setting_key, setting_value FROM ib_settings');

        $result = [];
        foreach ($rows as $row) {
            $result[$row['setting_key']] = $row['setting_value'];
        }

        return $result;
    }

    /**
     * Save system settings. / システム設定を保存
     *
     * @param array<string, string> $settings List of setting values to save (associative array). / 保存する設定値リスト（連想配列）
     */
    public function setSettings(array $settings): void
    {
        foreach ($settings as $key => $value) {
            $this->rawQuery(
                'UPDATE ib_settings SET setting_value = :setting_value WHERE setting_key = :setting_key',
                ['setting_key' => $key, 'setting_value' => $value],
            );
        }
    }
}
