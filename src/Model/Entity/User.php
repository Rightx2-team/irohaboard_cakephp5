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

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $name
 * @property string $role
 * @property string $auth_type
 * @property string $email
 * @property string|null $comment
 * @property \Cake\I18n\DateTime|null $last_logined
 * @property \Cake\I18n\DateTime|null $started
 * @property \Cake\I18n\DateTime|null $ended
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \Cake\I18n\DateTime|null $deleted
 * @property list<\App\Model\Entity\Group> $groups
 * @property list<\App\Model\Entity\Course> $courses
 */
class User extends Entity
{
    /**
     * Fields allowed for mass assignment. / 一括代入を許可するフィールド
     * Must be explicitly specified in CakePHP5. / CakePHP5では明示的に指定が必要
     */
    protected array $_accessible = [
        '*' => true,
        'id' => false,
    ];
}
