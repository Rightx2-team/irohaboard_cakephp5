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

namespace App\View;

use Cake\View\View;

/**
 * AppView - Base class for all Views. / AppView - 全Viewの基底クラス
 * In CakePHP5, the session is managed via $this->request->getSession(). / CakePHP5ではセッションは $this->request->getSession() で操作する。
 */
class AppView extends View
{
    /**
     * Load the application view helpers.
     */
    public function initialize(): void
    {
        parent::initialize();

        // Load custom Helper. / カスタムHelperの読み込み
        $this->loadHelper('AppForm');
    }

    // -------------------------------------------------------------------------
    // Session operations / セッション操作
    // -------------------------------------------------------------------------

    /**
     * Read a value from the current session.
     */
    public function readSession(string $key): mixed
    {
        return $this->request->getSession()->read($key) ?? '';
    }

    /**
     * Remove a value from the current session.
     */
    public function deleteSession(string $key): void
    {
        $this->request->getSession()->delete($key);
    }

    /**
     * Check whether the session contains the requested key.
     */
    public function hasSession(string $key): bool
    {
        return $this->request->getSession()->check($key);
    }

    /**
     * Store a value in the current session.
     */
    public function writeSession(string $key, mixed $value): void
    {
        $this->request->getSession()->write($key, $value);
    }

    // -------------------------------------------------------------------------
    // Authenticated user information / 認証ユーザ情報
    // In CakePHP5, use the $loginedUser variable (set by the Controller) from the View. / CakePHP5ではViewからは $loginedUser 変数（Controllerでsetした値）を使う。
    // Methods are kept for compatibility. / ただし互換性のためメソッドも残す。
    // -------------------------------------------------------------------------

    /**
     * Read the user or one of its fields from the session.
     */
    public function readAuthUser(?string $key = null): mixed
    {
        $user = $this->request->getSession()->read('Auth.User');

        if (!$user) {
            return null;
        }

        if ($key === null) {
            return $user;
        }

        return $user[$key] ?? null;
    }

    /**
     * Check whether an authenticated user is available.
     */
    public function isLogined(): bool
    {
        return $this->readAuthUser() !== null;
    }

    // -------------------------------------------------------------------------
    // Page type check / ページ種別チェック
    // -------------------------------------------------------------------------

    /**
     * Check whether the current request uses the administration prefix.
     */
    public function isAdminPage(): bool
    {
        return $this->request->getParam('prefix') === 'Admin';
    }

    /**
     * Check whether the current action edits an existing record.
     */
    public function isEditPage(): bool
    {
        return in_array($this->request->getParam('action'), ['edit', 'adminEdit'], true);
    }

    /**
     * Check whether the current action displays a learning record.
     */
    public function isRecordPage(): bool
    {
        return in_array($this->request->getParam('action'), ['record', 'adminRecord'], true);
    }

    /**
     * Check whether the current action displays a login page.
     */
    public function isLoginPage(): bool
    {
        return in_array($this->request->getParam('action'), ['login', 'adminLogin'], true);
    }

    /**
     * Check whether the request uses HTTPS.
     */
    public function isHTTPS(): bool
    {
        return $this->request->is('https');
    }

    /**
     * Check whether the client address belongs to a local network.
     */
    public function isLocalIP(): bool
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';

        if ($ip === '::1') {
            return true;
        }

        return (bool)preg_match('/^(127\.|10\.|192\.168\.|172\.(1[6-9]|2[0-9]|3[0-1])\.)/', $ip);
    }
}
