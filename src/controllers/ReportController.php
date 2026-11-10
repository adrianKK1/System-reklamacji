<?php

declare(strict_types=1);

namespace App\Controller;

final class ReportController extends StorePanelController
{
    public function index(): void
    {
        $this->renderStore('reports', [
            'pageTitle' => 'Statystyki i raporty reklamacji',
            'period' => 'Październik 2026',
            'kpis' => $this->repository->reportKpis(),
            'topModels' => $this->repository->topModels(),
            'byEmployee' => $this->repository->complaintsByEmployee(),
            'shipments' => $this->repository->shipments(),
            'employees' => $this->repository->employees(),
        ], 'reports');
    }
}
