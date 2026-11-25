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
     * Przekierowanie HTTP (domyślnie 302 Found) pod wskazany adres w aplikacji.
     */
    protected function redirect(string $path, int $statusCode = 302): void
    {
        header('Location: ' . $path, true, $statusCode);
    }

    /**
     * Skrót do bezpiecznego wypisywania danych w widokach: <?= $this->e($value) ?>
     */
    protected function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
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
