<?php

namespace App\Controllers;

use App\Auth\StudioIdentity;
use Framework\Http\HttpException;
use Framework\Core\BaseController;
use Framework\DB\Connection;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use PDO;

class AdminController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        $identity = $this->user->getIdentity();

        return in_array($action, ['index', 'set_blocked'], true)
            && $identity instanceof StudioIdentity
            && $identity->isAdmin();
    }

    public function index(Request $request): Response
    {
        $statement = Connection::getInstance()->prepare(
            'SELECT id, username, is_blocked FROM users
             WHERE role = ?
             ORDER BY username'
        );
        $statement->execute(['author']);

        $session = $this->app->getSession();
        $token = $session->get('admin_accounts_token');

        if (!is_string($token)) {
            $token = bin2hex(random_bytes(32));
            $session->set('admin_accounts_token', $token);
        }

        return $this->html([
            'accounts' => $statement->fetchAll(PDO::FETCH_ASSOC),
            'token' => $token,
        ]);
    }

    public function set_blocked(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $expectedToken = $this->app->getSession()->get('admin_accounts_token');
        $submittedToken = $request->post('token');

        if (!is_string($expectedToken) || !is_string($submittedToken)
            || !hash_equals($expectedToken, $submittedToken)) {
            throw new HttpException(403);
        }

        $id = filter_var($request->post('id'), FILTER_VALIDATE_INT);
        $blocked = $request->post('is_blocked');

        if ($id === false || $id < 1 || !in_array($blocked, ['0', '1'], true)) {
            throw new HttpException(400);
        }

        $statement = Connection::getInstance()->prepare(
            'UPDATE users SET is_blocked = ? WHERE id = ? AND role = ?'
        );
        $statement->execute([(int) $blocked, $id, 'author']);

        return $this->redirect($this->url('admin.index'));
    }
}