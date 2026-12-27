<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\User;

final class AdminController extends StorePanelController
{
    /**
     * GET /admin/users — szkielet strony; listę kont pobiera public/js/users.js z /api/users.
     */
    public function users(): void
    {
        $this->requireRole(User::ROLE_ADMIN);

        $this->renderStore('admin-users', [
            'pageTitle' => 'Konta stanowisk',
            'scripts' => ['/js/users.js'],
        ], 'users');
    }
}
