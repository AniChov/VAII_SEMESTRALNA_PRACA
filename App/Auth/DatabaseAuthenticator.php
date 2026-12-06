<?php

namespace App\Auth;

use App\Configuration;
use Framework\Auth\AppUser;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\App;
use Framework\Core\IIdentity;
use Framework\DB\Connection;
use PDO;

final class DatabaseAuthenticator extends SessionAuthenticator
{
    public function __construct(private App $application)
    {
        parent::__construct($application);
    }

    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $statement = Connection::getInstance()->prepare(
            'SELECT username, password_hash, role, is_blocked
             FROM users
             WHERE username = ?'
        );
        $statement->execute([$username]);
        $account = $statement->fetch(PDO::FETCH_ASSOC);

        // Aj pri neexistujúcom účte vykonáme rovnaký výpočet hashu.
        $storedHash = $account === false
            ? str_repeat('0', 32) . ':' . str_repeat('0', 64)
            : $account['password_hash'];

        [$salt, $expectedHash] = explode(':', $storedHash, 2);
        $actualHash = hash_pbkdf2('sha256', $password, hex2bin($salt), 600000, 64);

        if (!hash_equals($expectedHash, $actualHash)
            || $account === false
            || (bool) $account['is_blocked']) {
            return null;
        }

        if (!session_regenerate_id(true)) {
            return null;
        }

        return new StudioIdentity($account['username'], $account['role']);
    }

    public function getUser(): AppUser
    {
        $user = parent::getUser();
        if (!$user->isLoggedIn()) {
            return $user;
        }

        $statement = Connection::getInstance()->prepare(
            'SELECT is_blocked FROM users WHERE username = ?'
        );
        $statement->execute([$user->getName()]);
        $account = $statement->fetch(PDO::FETCH_ASSOC);

        if ($account === false || (bool) $account['is_blocked']) {
            $this->application->getSession()->remove(Configuration::IDENTITY_SESSION_KEY);
            return new AppUser();
        }

        return $user;
    }
}