<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

class UsersController extends AppController
{
    /**
     * Load the components used by this controller.
     */
    public function initialize(): void
    {
        parent::initialize();
        $this->Authentication->allowUnauthenticated(['login', 'adminLogin']);
    }

    /**
     * Redirect to the learner course list.
     */
    public function index(): ?Response
    {
        return $this->redirect('/users_courses');
    }

    /**
     * Display the login form and process authentication results.
     */
    public function login(): ?Response
    {
        if ($this->request->is('post')) {
            $result = $this->Authentication->getResult();
            if ($result && $result->isValid()) {
                $path = $this->request->getUri()->getPath();
                $redirect = $this->Authentication->getLoginRedirect();
                if (!$redirect) {
                    $redirect = str_contains($path, '/admin') ? '/admin/users' : '/users_courses';
                }

                return $this->redirect($redirect);
            }
            $this->Flash->error(__('ログインIDまたはパスワードが正しくありません'));
        }
        $this->set('username', '');
        $this->set('password', '');

        return null;
    }

    /**
     * Display the administrator login form and process authentication results.
     */
    public function adminLogin(): ?Response
    {
        return $this->login();
    }

    /**
     * End the current session and redirect to the learner login page.
     */
    public function logout(): ?Response
    {
        $target = $this->Authentication->logout() ?? '/users/login';

        return $this->redirect($target);
    }

    /**
     * End the current session and redirect to the administrator login page.
     */
    public function adminLogout(): ?Response
    {
        $target = $this->Authentication->logout() ?? '/admin/users/login';

        return $this->redirect($target);
    }

    // ==================== Admin screen / 管理画面 ====================

    /**
     * List users in the administration area.
     */
    public function adminIndex(): void
    {
        $usersTable = $this->fetchTable('Users');

        $query = $usersTable->find();

        $username = $this->request->getQuery('username', '');
        $name = $this->request->getQuery('name', '');
        $group_id = $this->request->getQuery('group_id', '');

        if ($username !== '') {
            $query->where(['username LIKE' => '%' . $username . '%']);
        }
        if ($name !== '') {
            $query->where(['name LIKE' => '%' . $name . '%']);
        }

        $query->orderBy(['Users.created' => 'DESC']);

        $this->paginate = ['limit' => 20];
        $users = $this->paginate($query);

        $groupsTable = $this->fetchTable('Groups');
        $groups = $groupsTable->find('list', keyField: 'id', valueField: 'title')->toArray();

        $this->set(compact('users', 'groups', 'username', 'name', 'group_id'));
    }

    /**
     * Create an entry in users.
     */
    public function adminAdd(): ?Response
    {
        $usersTable = $this->fetchTable('Users');
        $user = $usersTable->newEmptyEntity();

        if ($this->request->is('post')) {
            $userData = $this->request->getData();

            if (($userData['new_password'] ?? '') !== ($userData['new_password2'] ?? '')) {
                $this->Flash->error(__('パスワードが一致しません'));
            } else {
                if (!empty($userData['new_password'])) {
                    $userData['password'] = $userData['new_password'];
                }

                $user = $usersTable->patchEntity($user, $userData, [
                    'associated' => ['Groups', 'Courses'],
                ]);
                if ($usersTable->save($user)) {
                    $this->Flash->success(__('ユーザを追加しました'));

                    return $this->redirect(['action' => 'adminIndex']);
                }
                $this->Flash->error(__('保存に失敗しました'));
            }
        }

        $groups = $this->fetchTable('Groups')->find('list', keyField: 'id', valueField: 'title')->toArray();
        $courses = $this->fetchTable('Courses')->find('list', keyField: 'id', valueField: 'title')->toArray();
        $this->set(compact('user', 'groups', 'courses'));
        $this->set('username', '');

        return $this->render('admin_edit');
    }

    /**
     * Edit an entry in users.
     */
    public function adminEdit(int $id): ?Response
    {
        $usersTable = $this->fetchTable('Users');
        $user = $usersTable->get($id, contain: ['Groups', 'Courses']);

        if ($this->request->is(['post', 'put'])) {
            $userData = $this->request->getData();

            if (!empty($userData['new_password'])) {
                $userData['password'] = $userData['new_password'];
            } else {
                unset($userData['password']);
            }

            $user = $usersTable->patchEntity($user, $userData, [
                'associated' => ['Groups', 'Courses'],
            ]);
            if ($usersTable->save($user)) {
                $this->Flash->success(__('ユーザを更新しました'));

                return $this->redirect(['action' => 'adminIndex']);
            }
            $this->Flash->error(__('保存に失敗しました'));
        }

        $groups = $this->fetchTable('Groups')->find('list', keyField: 'id', valueField: 'title')->toArray();
        $courses = $this->fetchTable('Courses')->find('list', keyField: 'id', valueField: 'title')->toArray();
        $this->set(compact('user', 'groups', 'courses'));
        $this->set('username', $user->username);

        return null;
    }

    /**
     * Delete an entry from users.
     */
    public function adminDelete(int $id): ?Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $usersTable = $this->fetchTable('Users');
        $user = $usersTable->get($id);

        if ($usersTable->delete($user)) {
            $this->Flash->success(__('ユーザを削除しました'));
        } else {
            $this->Flash->error(__('削除に失敗しました'));
        }

        return $this->redirect(['action' => 'adminIndex']);
    }

    /**
     * Delete the selected user's learning records.
     */
    public function adminClear(int $id): ?Response
    {
        $this->request->allowMethod(['post']);
        $usersTable = $this->fetchTable('Users');
        $usersTable->deleteUserRecords($id);
        $this->Flash->success(__('学習履歴を削除しました'));

        return $this->redirect(['action' => 'adminEdit', $id]);
    }

    /**
     * Prepare the user import screen.
     */
    public function adminImport(): void
    {
        $this->set('err_msg', '');
    }

    /**
     * Display account settings and process password changes.
     */
    public function adminSetting(): ?Response
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            return $this->redirect(['action' => 'adminLogin']);
        }

        $usersTable = $this->fetchTable('Users');
        $user = $usersTable->get($identity->getIdentifier());

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();
            $userData = $data['data']['User'] ?? $data['User'] ?? $data;

            if (!empty($userData['new_password'])) {
                if (($userData['new_password'] ?? '') !== ($userData['new_password2'] ?? '')) {
                    $this->Flash->error(__('パスワードが一致しません'));
                } else {
                    $user = $usersTable->patchEntity($user, ['password' => $userData['new_password']]);
                    if ($usersTable->save($user)) {
                        $this->Flash->success(__('パスワードを変更しました'));

                        return $this->redirect(['action' => 'adminSetting']);
                    }
                    $this->Flash->error(__('保存に失敗しました'));
                }
            }
        }

        $this->set(compact('user'));

        return null;
    }

    // ==================== Learner screen / 受講者画面 ====================

    /**
     * Display account settings for the current learner.
     */
    public function setting(): ?Response
    {
        return $this->adminSetting();
    }
}
