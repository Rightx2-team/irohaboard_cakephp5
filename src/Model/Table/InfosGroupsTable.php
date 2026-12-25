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

/**
 * @extends \App\Model\Table\AppTable<\App\Model\Entity\InfosGroup>
 */
class InfosGroupsTable extends AppTable
{
    /**
     * Configure the table, its associations and its behaviors.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('ib_infos_groups');
        $this->addBehavior('Timestamp');
        $this->setPrimaryKey('id');
    }
}
