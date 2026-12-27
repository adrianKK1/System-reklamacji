<?php

declare(strict_types=1);

namespace App\Controller;

abstract class AppController
{
    /**
     * Renderuje widok. Jeśli podano layout, widok trafia do niego jako zmienna $content.
     */
    protected function render(string $template, array $variables = [], ?string $layout = null): void
    {
        $content = $this->renderToString($template, $variables);

        if ($layout === null) {
            echo $content;
            return;
        }

        echo $this->renderToString('layouts/' . $layout, ['content' => $content] + $variables);
    }

    protected function renderNotFound(): void
    {
        http_response_code(404);
        $this->render('not-found', ['pageTitle' => 'Nie znaleziono strony'], 'base');
    }

    /**
     * Strona błędu 500 — bez szczegółów wyjątku (te trafiają tylko do logów).
     */
    protected function renderServerError(): void
    {
        http_response_code(500);
        $this->render('error', ['pageTitle' => 'Błąd serwera'], 'base');
    }

    /**
     * Przekierowanie HTTP (domyślnie 302 Found) pod wskazany adres w aplikacji.
     * Po udanym POST używamy 303 See Other (wzorzec Post/Redirect/Get).
     */
    protected function redirect(string $path, int $statusCode = 302): void
    {
        header('Location: ' . $path, true, $statusCode);
    }

    /**
     * Odpowiedź API: kod, nagłówek i JSON; kończy żądanie.
     */
    protected function json(array $payload, int $statusCode = 200): never
    {
        $body = json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo $body;
        exit;
    }

    protected function noContent(): never
    {
        http_response_code(204);
        exit;
    }

    /**
     * Pole tekstowe z $_POST. Brak pola lub inny typ (np. tablica) → pusty string.
     */
    protected function postString(string $key): string
    {
        $value = $_POST[$key] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    /**
     * Pole wielokrotnego wyboru z $_POST (np. damages[]).
     * Zwraca tylko elementy typu string; brak pola lub zły typ → pusta tablica.
     *
     * @return string[]
     */
    protected function postArray(string $key): array
    {
        $value = $_POST[$key] ?? [];

        if (!is_array($value)) {
            return [];
        }

        return array_values(array_map(
            'trim',
            array_filter($value, static fn (mixed $item): bool => is_string($item)),
        ));
    }

    /**
     * Parametr tekstowy z $_GET (filtry, komunikaty po przekierowaniu).
     */
    protected function queryString(string $key, string $default = ''): string
    {
        $value = $_GET[$key] ?? $default;

        return is_string($value) ? trim($value) : $default;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
    }

    protected function isGet(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET';
    }

    /**
     * Uwierzytelnianie: bez aktywnej sesji → 303 na /login i koniec żądania.
     */
    protected function requireLogin(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login', 303);
            exit;
        }
    }

    /**
     * Autoryzacja: zalogowany, ale rola spoza listy → 403 i koniec żądania.
     */
    protected function requireRole(string ...$roles): void
    {
        $this->requireLogin();

        if (!in_array($_SESSION['user_role'] ?? '', $roles, true)) {
            http_response_code(403);
            $this->render('forbidden', ['pageTitle' => 'Brak dostępu'], 'base');
            exit;
        }
    }

    /**
     * Jeden token CSRF na sesję; widoki wstawiają go w ukryte pole csrfToken.
     */
    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    protected function isCsrfTokenValid(string $token): bool
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Skrót do bezpiecznego wypisywania danych w widokach: <?= $this->e($value) ?>
     */
    protected function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Atrybuty dostępności pola z błędem walidacji (WCAG 3.3.1):
     * <input ...<?= $this->errorAttributes($errors, 'customer_name', 'customer-name') ?>>
     */
    protected function errorAttributes(array $errors, string $field, string $id): string
    {
        if (!isset($errors[$field])) {
            return '';
        }

        return ' aria-invalid="true" aria-describedby="' . $this->e($id) . '-error"';
    }

    /**
     * Komunikat błędu pod polem. <span>, bo pola są w <p class="field">, a <p> nie może zawierać <p>.
     */
    protected function errorMessage(array $errors, string $field, string $id): string
    {
        if (!isset($errors[$field])) {
            return '';
        }

        return '<span class="field__error" id="' . $this->e($id) . '-error">' . $this->e($errors[$field]) . '</span>';
    }

    private function renderToString(string $template, array $variables): string
    {
        $templatePath = dirname(__DIR__, 2) . '/public/views/' . $template . '.html.php';

        if (!is_file($templatePath)) {
            throw new \RuntimeException('View not found: ' . $template);
        }

        extract($variables, EXTR_SKIP);

        ob_start();
        try {
            require $templatePath;
        } catch (\Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }

        return (string) ob_get_clean();
    }
}
