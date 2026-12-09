-- Lab 7: tabela reklamacji (jedna encja, bez relacji — użytkownicy i słowniki dojdą w kolejnych labach).
-- Uruchamiamy jeden raz:
--   docker compose exec -T db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB"' < database/01-create-complaints.sql
--
-- Numer protokołu (np. ALP/2026/007) nie jest kolumną — wynika z id i roku przyjęcia (model Complaint::getNumber()).
-- Termin rozpatrzenia (created_at + 14 dni) też jest wyliczany, więc nie przechowujemy go osobno.

CREATE TABLE complaints (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,

    -- źródło zgłoszenia (klucz z FakeComplaintRepository::complaintSources())
    source VARCHAR(20) NOT NULL,

    -- 1. Klient
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_address VARCHAR(255) NULL,
    bank_account VARCHAR(34) NULL,

    -- 2. Produkt i zakup
    product_name VARCHAR(100) NULL,
    manufacturer VARCHAR(100) NULL,
    manufacturer_code VARCHAR(50) NOT NULL,
    optima_code VARCHAR(100) NULL,
    size VARCHAR(100) NULL,
    assortment VARCHAR(30) NOT NULL,
    price NUMERIC(7, 2) NOT NULL,
    receipt_number VARCHAR(50) NOT NULL,
    purchase_date DATE NOT NULL,

    -- 3. Usterka i żądanie klienta
    damages TEXT[] NOT NULL DEFAULT '{}',
    description TEXT NULL,
    claim_type VARCHAR(30) NOT NULL,
    employee VARCHAR(100) NOT NULL,

    -- Przebieg reklamacji
    status VARCHAR(20) NOT NULL DEFAULT 'expert',
    verdict VARCHAR(20) NULL,
    settlement VARCHAR(20) NULL,

    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT complaints_status_check
        CHECK (status IN ('expert', 'repair', 'ready', 'pickup', 'closed')),
    CONSTRAINT complaints_verdict_check
        CHECK (verdict IN ('accepted', 'rejected', 'repair')),
    CONSTRAINT complaints_price_check
        CHECK (price > 0)
);

-- Rejestr filtruje po statusie i sortuje od najnowszych.
CREATE INDEX complaints_status_idx ON complaints (status);
CREATE INDEX complaints_created_at_idx ON complaints (created_at DESC);
