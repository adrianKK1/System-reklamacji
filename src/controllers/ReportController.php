<?php

declare(strict_types=1);

namespace App\Controller;

final class ReportController extends StorePanelController
{
    public function index(): void
    {
        $this->requireLogin();

        $periods = $this->repository->reportPeriods();
        $period = $this->queryString('period');

        // Biała lista z <select>; nieznana wartość → okres domyślny (pierwszy)
        if (!array_key_exists($period, $periods)) {
            $period = (string) array_key_first($periods);
        }

        // TODO lab 7: dane raportu zależne od wybranego okresu (zapytanie SQL).
        $this->renderStore('reports', [
            'pageTitle' => 'Statystyki i raporty reklamacji',
            'periods' => $periods,
            'period' => $period,
            'kpis' => $this->repository->reportKpis(),
            'topModels' => $this->repository->topModels(),
            'byEmployee' => $this->repository->complaintsByEmployee(),
        ], 'reports');
    }
}
