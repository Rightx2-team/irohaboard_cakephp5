<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Entity\User;
use ArrayObject;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\Event\EventInterface;
use Cake\ORM\Query\SelectQuery;
use Cake\Validation\Validator;

/**
 * @extends \App\Model\Table\AppTable<\App\Model\Entity\User>
 */
class UsersTable extends AppTable
{
    /**
     * Configure the table, its associations and its behaviors.
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('ib_users');
        $this->addBehavior('Timestamp');
        $this->setPrimaryKey('id');

        $this->belongsToMany('Courses', [
            'joinTable' => 'ib_users_courses',
            'foreignKey' => 'user_id',
            'targetForeignKey' => 'course_id',
            'saveStrategy' => 'replace',
        ]);
        $this->belongsToMany('Groups', [
            'joinTable' => 'ib_users_groups',
            'foreignKey' => 'user_id',
            'targetForeignKey' => 'group_id',
            'saveStrategy' => 'replace',
        ]);
    }

    /**
     * Define the default validation rules for this table.
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->add('username', [
                'isUnique' => [
                    'rule' => 'validateUnique',
                    'provider' => 'table',
                    'message' => 'Login ID is duplicated',
                ],
                'between' => [
                    'rule' => ['lengthBetween', 4, 32],
                    'message' => 'Login ID must be 4 to 32 characters',
                ],
            ]);

        $validator->notEmptyString('name', 'Name is required');
        $validator->notEmptyString('role', 'Role is required');

        $validator
            ->add('password', [
                'alphaNumericMB' => [
                    'rule' => function ($value) {
                        return $this->alphaNumericMB($value);
                    },
                    'message' => 'Password must be alphanumeric',
                ],
                'between' => [
                    'rule' => ['lengthBetween', 4, 32],
                    'message' => 'Password must be 4 to 32 characters',
                ],
            ]);

        $validator
            ->allowEmptyString('new_password')
            ->add('new_password', [
                'alphaNumericMB' => [
                    'rule' => function ($value) {
                        return $this->alphaNumericMB($value);
                    },
                    'message' => 'Password must be alphanumeric',
                    'on' => function ($context) {
                        return !empty($context['data']['new_password']);
                    },
                ],
                'between' => [
                    'rule' => ['lengthBetween', 4, 32],
                    'message' => 'Password must be 4 to 32 characters',
                    'on' => function ($context) {
                        return !empty($context['data']['new_password']);
                    },
                ],
            ]);

        return $validator;
    }

    /**
     * @param \Cake\ORM\Query\SelectQuery<\App\Model\Entity\User> $query
     * @return \Cake\ORM\Query\SelectQuery<\App\Model\Entity\User>
     */
    public function findSorted(SelectQuery $query): SelectQuery
    {
        return $query->orderByAsc('name');
    }

    /**
     * @param \Cake\Event\EventInterface<\App\Model\Table\UsersTable> $event
     * @param \ArrayObject<string, mixed> $options
     */
    public function beforeSave(EventInterface $event, User $entity, ArrayObject $options): void
    {
        if ($entity->isDirty('password') && $entity->password !== null) {
            $entity->password = (new DefaultPasswordHasher())->hash($entity->password);
        }
    }

    /**
     * Delete learning records and answers belonging to the selected user.
     */
    public function deleteUserRecords(int $user_id): void
    {
        $params = ['user_id' => $user_id];

        $this->rawQuery(
            'DELETE FROM ib_records_questions WHERE record_id IN (SELECT id FROM ib_records WHERE user_id = :user_id)',
            $params,
        );
        $this->rawQuery('DELETE FROM ib_records WHERE user_id = :user_id', $params);
    }
}
