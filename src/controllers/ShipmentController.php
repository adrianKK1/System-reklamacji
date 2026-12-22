<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\User;
use App\Validator\ShipmentValidator;

/**
 * Paczki do centrali — zwroty i reklamacje internetowe wysyłane kurierem do R-GOL.
 */
final class ShipmentController extends StorePanelController
{
    public function index(): void
    {
        $this->requireRole(User::ROLE_STORE, User::ROLE_ADMIN);

        $this->renderShipments();
    }

    /** POST /shipments — rejestracja paczki do centrali (PRG). */
    public function store(): void
    {
        $this->requireRole(User::ROLE_STORE, User::ROLE_ADMIN);

        $old = [
            'customer' => $this->postString('customer'),
            'order' => $this->postString('order'),
            'employee' => $this->postString('employee'),
            'employee_other' => $this->postString('employee_other'),
        ];

        $errors = (new ShipmentValidator($this->repository->employees()))->validate($old);

        if ($errors !== []) {
            http_response_code(422);
            $this->renderShipments($old, $errors);
            return;
        }

        // TODO lab 7: zapis paczki w bazie.
        $this->redirect('/shipments?created=1', 303);
    }

    private function renderShipments(array $old = [], array $errors = []): void
    {
        $this->renderStore('shipments', [
            'pageTitle' => ($errors !== [] ? 'Popraw błędy: ' : '') . 'Paczki do centrali',
            'shipments' => $this->repository->shipments(),
            'employees' => $this->repository->employees(),
            'created' => $this->queryString('created') === '1',
            'old' => $old,
            'errors' => $errors,
        ], 'shipments');
    }
}
