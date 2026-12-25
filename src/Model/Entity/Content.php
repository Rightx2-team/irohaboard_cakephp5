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
 * @property int $course_id
 * @property int $user_id
 * @property string $title
 * @property string|null $url
 * @property string|null $file_name
 * @property string $kind
 * @property string|null $body
 * @property int|null $timelimit
 * @property int|null $pass_rate
 * @property int|null $question_count
 * @property int $wrong_mode
 * @property int $status
 * @property \Cake\I18n\DateTime|null $opened
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property \Cake\I18n\DateTime|null $deleted
 * @property int $sort_no
 * @property string|null $comment
 * @property \App\Model\Entity\Course|null $course
 * @property \App\Model\Entity\User|null $user
 */
class Content extends Entity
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
