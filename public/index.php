<?php

declare(strict_types=1);

use App\Controller\AdminController;
use App\Controller\ComplaintController;
use App\Controller\CustomerController;
use App\Controller\DefaultController;
use App\Controller\ExpertController;
use App\Controller\NotificationController;
use App\Controller\ReportController;
use App\Controller\SecurityController;
use App\Controller\ShipmentController;
use App\Controller\UserApiController;
use App\Routing;

require_once dirname(__DIR__) . '/vendor/autoload.php';

// Sesja (lab 9): konfiguracja w jednym miejscu, przed jakimkolwiek HTML
$isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$routing = new Routing();

// Panel sklepu ALP (widoki webowe)
$routing->get('/', DefaultController::class, 'index');
$routing->get('/login', SecurityController::class, 'login');
$routing->post('/login', SecurityController::class, 'authenticate');
$routing->post('/logout', SecurityController::class, 'logout');
$routing->get('/complaints', ComplaintController::class, 'index');
$routing->post('/complaints', ComplaintController::class, 'store');
$routing->post('/complaints/notify', DefaultController::class, 'markNotified');
$routing->get('/complaints/new', ComplaintController::class, 'create');
$routing->get('/complaints/{id}/finalize', ComplaintController::class, 'finalize');
$routing->post('/complaints/{id}/finalize', ComplaintController::class, 'settle');
$routing->get('/complaints/{id}/print', ComplaintController::class, 'print');
$routing->get('/reports', ReportController::class, 'index');
$routing->get('/shipments', ShipmentController::class, 'index');
$routing->post('/shipments', ShipmentController::class, 'store');

// Panel rzeczoznawcy GROM (widok webowy)
$routing->get('/expert', ExpertController::class, 'index');
$routing->post('/expert/{id}/verdict', ExpertController::class, 'storeVerdict');

// Panel administratora i API kont (lab 11)
$routing->get('/admin/users', AdminController::class, 'users');
$routing->get('/api/users', UserApiController::class, 'index');
$routing->patch('/api/users/{id}/block', UserApiController::class, 'block');
$routing->delete('/api/users/{id}', UserApiController::class, 'delete');

// Widoki mobilne
$routing->get('/m/complaints', ComplaintController::class, 'mobileIndex');
$routing->get('/m/sms', NotificationController::class, 'sms');
$routing->post('/m/sms', NotificationController::class, 'markSent');
$routing->get('/m/expert/{id}', ExpertController::class, 'mobileVerdict');
$routing->post('/m/expert/{id}', ExpertController::class, 'storeMobileVerdict');
$routing->get('/status/{id}', CustomerController::class, 'status');
$routing->get('/status/{id}/decision', CustomerController::class, 'decision');

try {
    $routeFound = $routing->dispatch(
        $_SERVER['REQUEST_METHOD'] ?? 'GET',
        $_SERVER['REQUEST_URI'] ?? '/',
    );

    if (!$routeFound) {
        (new DefaultController())->notFound();
    }
} catch (\Throwable $exception) {
    // Szczegóły tylko do logu serwera (docker compose logs php) — użytkownik widzi przyjazny komunikat
    error_log((string) $exception);

    // Usuwamy ewentualny częściowo wyrenderowany HTML
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    if (!headers_sent()) {
        header_remove('Location');
    }

    try {
        (new DefaultController())->serverError();
    } catch (\Throwable $renderException) {
        error_log((string) $renderException);
        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/plain; charset=UTF-8');
        }
        echo 'Wystąpił błąd serwera. Spróbuj ponownie później.';
    }
}
