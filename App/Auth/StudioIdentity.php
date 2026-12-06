<?php

namespace App\Auth;

use Framework\Core\IIdentity;

final class StudioIdentity implements IIdentity
{
    public function __construct(
        private string $name,
        private string $role
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function canManageProjects(): bool
    {
        return $this->role === 'author';
    }
}
