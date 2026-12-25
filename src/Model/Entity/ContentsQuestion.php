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
 * @property int $content_id
 * @property string $question_type
 * @property string $title
 * @property string $body
 * @property string|null $image
 * @property string|null $options
 * @property string $correct
 * @property int $score
 * @property string|null $explain
 * @property string|null $comment
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property int $sort_no
 * @property \App\Model\Entity\Content|null $content
 */
class ContentsQuestion extends Entity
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
