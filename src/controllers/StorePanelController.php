<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\FakeComplaintRepository;

/**
 * Bazowy kontroler dla widoków panelu sklepu (boczne menu ALP, nagłówek z punktem).
 */
abstract class StorePanelController extends AppController
{
    protected FakeComplaintRepository $repository;

    public function __construct()
    {
        $this->repository = new FakeComplaintRepository();
    }

    protected function renderStore(string $template, array $variables, string $activeNav): void
    {
        $this->render($template, $variables + [
            'store' => $this->repository->store(),
            'todoCount' => $this->repository->todoCount(),
            'activeNav' => $activeNav,
        ], 'store');
    }
}
