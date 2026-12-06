<?php

namespace App\Controllers;

use App\Configuration;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;
use App\Auth\StudioIdentity;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Authenticates a user and processes the login request.
     *
     * This action handles user login attempts. If the login form is submitted, it attempts to authenticate the user
     * with the provided credentials. Upon successful login, the user is redirected to the admin dashboard.
     * If authentication fails, an error message is displayed on the login page.
     *
     * @return Response The response object which can either redirect on success or render the login view with
     *                  an error message on failure.
     * @throws Exception If the parameter for the URL generator is invalid throws an exception.
     */
    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirectAfterLogin();
        }

        $message = null;

        if ($request->isPost()) {
            $username = $request->post('username');
            $password = $request->post('password');

            if (is_string($username) && is_string($password)
                && $this->app->getAuthenticator()->login(trim($username), $password)) {
                return $this->redirectAfterLogin();            }

            $message = 'Nesprávne prihlasovacie meno alebo heslo.';
        }

        return $this->html(compact('message'));
    }

    /**
     * Logs out the current user.
     *
     * This action terminates the user's session and redirects them to a view. It effectively clears any authentication
     * tokens or session data associated with the user.
     *
     * @return ViewResponse The response object that renders the logout view.
     */

    public function logout(Request $request): Response
    {
        if (!$this->user->isLoggedIn()) {
            return $this->redirect(Configuration::LOGIN_URL);
        }

        $session = $this->app->getSession();

        if ($request->isPost()) {
            $expected = $session->get('logout_token');
            $submitted = $request->post('token');

            if (!is_string($expected) || !is_string($submitted)
                || !hash_equals($expected, $submitted)) {
                throw new \Framework\Http\HttpException(403);
            }

            $this->app->getAuthenticator()->logout();
            return $this->redirect(Configuration::LOGIN_URL);
        }

        $token = $session->get('logout_token');
        if (!is_string($token)) {
            $token = bin2hex(random_bytes(32));
            $session->set('logout_token', $token);
        }

        return $this->html(compact('token'));
    }

    private function redirectAfterLogin(): Response
    {
        $identity = $this->app->getAuthenticator()->getUser()->getIdentity();

        $route = $identity instanceof StudioIdentity && $identity->isAdmin()
            ? 'admin.index'
            : 'home.index';

        return $this->redirect($this->url($route));
    }
}
