<?php

declare(strict_types=1);

/*
 * Konfiguracja połączenia z bazą (lab 7).
 * Wartości pochodzą ze zmiennych środowiskowych usługi php w docker-compose.yaml
 * (te z kolei z .env). Domyślne wartości odpowiadają domyślnym w compose,
 * więc w repozytorium nie ma prawdziwego hasła.
 */

define('DB_USERNAME', getenv('DB_USER') ?: 'docker');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: 'docker');
define('DB_HOST', getenv('DB_HOST') ?: 'db'); // nazwa usługi w Docker Compose, nie localhost
define('DB_PORT', (int) (getenv('DB_PORT') ?: 5432));
define('DB_NAME', getenv('DB_NAME') ?: 'db');
