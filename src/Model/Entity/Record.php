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
 * @property int $content_id
 * @property int|null $full_score
 * @property int|null $pass_score
 * @property int|null $score
 * @property int|null $is_passed
 * @property int|null $is_complete
 * @property int|null $progress
 * @property int|null $understanding
 * @property int|null $study_sec
 * @property \Cake\I18n\DateTime $created
 * @property list<\App\Model\Entity\RecordsQuestion> $records_questions
 * @property \App\Model\Entity\Course|null $course
 * @property \App\Model\Entity\User|null $user
 * @property \App\Model\Entity\Content|null $content
 */
class Record extends Entity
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
