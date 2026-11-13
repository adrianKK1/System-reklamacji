<?php

declare(strict_types=1);

namespace App\Controller;

/**
 * Paczki do centrali — zwroty i reklamacje internetowe wysyłane kurierem do R-GOL.
 */
final class ShipmentController extends StorePanelController
{
    public function index(): void
    {
        $this->renderStore('shipments', [
            'pageTitle' => 'Paczki do centrali',
            'shipments' => $this->repository->shipments(),
            'employees' => $this->repository->employees(),
        ], 'shipments');
    }
}
