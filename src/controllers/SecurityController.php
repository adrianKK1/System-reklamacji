<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\FakeComplaintRepository;

final class SecurityController extends AppController
{
    public function login(): void
    {
        $repository = new FakeComplaintRepository();

        $this->render('login', [
            'pageTitle' => 'Logowanie do stanowiska',
            'terminal' => 'KRK-01',
            'appVersion' => '1.0.4',
            'profiles' => $repository->loginProfiles(),
        ], 'base');
    }
}
