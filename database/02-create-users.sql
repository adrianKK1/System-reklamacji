-- Lab 8: konta stanowisk (jedno na profil logowania: store / expert / admin).
-- Uruchamiamy jeden raz, po 01-create-complaints.sql:
--   docker compose exec -T db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB"' < database/02-create-users.sql
--
-- Hasła tylko jako hashe z password_hash() (bcrypt). Hasła demo: sklep123, grom123, admin123.

CREATE TABLE users (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(20) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- logowanie wybiera konto po roli, więc rola musi być unikalna
    CONSTRAINT users_role_unique UNIQUE (role),
    -- te same wartości co User::roles() w PHP
    CONSTRAINT users_role_check CHECK (role IN ('store', 'expert', 'admin'))
);

INSERT INTO users (name, role, password_hash) VALUES
    ('Sklep ALP', 'store', '$2y$10$iFcqnMhuufeHU1qghkz.Ze3Db/s/hrp.F7qXaeFtThIJXuEDNZjTC'),
    ('Magazyn GROM', 'expert', '$2y$10$xS4Cw9V4Dt1MhEqK4MiJA.eMaXx4diQoSr/0lEC/DymI9Oequm.5K'),
    ('Administrator', 'admin', '$2y$10$WuesCEiu6yiCOLXAFh75/O6AbGo50cioT1q535f45.islKICcxOgK');
