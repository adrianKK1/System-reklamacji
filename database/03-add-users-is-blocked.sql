-- Lab 11: blokada konta stanowiska (kolumna role istnieje od 02-create-users.sql).
-- Uruchamiamy jeden raz, po 02-create-users.sql:
--   docker compose exec -T db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB"' < database/03-add-users-is-blocked.sql

ALTER TABLE users ADD COLUMN is_blocked BOOLEAN NOT NULL DEFAULT FALSE;
