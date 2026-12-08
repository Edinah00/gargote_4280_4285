PRAGMA foreign_keys = ON;  -- désactivé par défaut en SQLite

CREATE TABLE role (
  id   INTEGER PRIMARY KEY AUTOINCREMENT,
  nom  TEXT NOT NULL UNIQUE
);

CREATE TABLE users (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  username      TEXT NOT NULL UNIQUE,
  email         TEXT NOT NULL UNIQUE,
  password_hash TEXT NOT NULL,
  role_id       INTEGER NOT NULL REFERENCES role(id),
  created_at    TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at    TEXT
);

CREATE TABLE category (
  id   INTEGER PRIMARY KEY AUTOINCREMENT,
  nom  TEXT NOT NULL UNIQUE
);

CREATE TABLE customer (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  nom        TEXT NOT NULL,
  email      TEXT UNIQUE,
  telephone  TEXT,
  created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  deleted_at TEXT
);

CREATE TABLE product (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  nom         TEXT NOT NULL,
  prix        INTEGER NOT NULL CHECK (prix >= 0),
  category_id INTEGER NOT NULL REFERENCES category(id) ON DELETE RESTRICT,
  disponible  INTEGER NOT NULL DEFAULT 1 CHECK (disponible IN (0, 1)),
  deleted_at  TEXT
);

CREATE TABLE orders (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  customer_id INTEGER NOT NULL REFERENCES customer(id) ON DELETE RESTRICT,
  user_id     INTEGER NOT NULL REFERENCES users(id)    ON DELETE RESTRICT,
  ordered_at  TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  statut      TEXT NOT NULL DEFAULT 'en_cours'
              CHECK (statut IN ('en_cours', 'payee', 'annulee')),
  total       INTEGER NOT NULL DEFAULT 0 CHECK (total >= 0)
);

CREATE TABLE order_line (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  order_id   INTEGER NOT NULL REFERENCES orders(id)  ON DELETE CASCADE,
  product_id INTEGER NOT NULL REFERENCES product(id) ON DELETE RESTRICT,
  quantity   INTEGER NOT NULL CHECK (quantity > 0),
  unit_price INTEGER NOT NULL CHECK (unit_price >= 0)  -- prix copié à la commande
);

-- Index sur les clés étrangères et colonnes souvent recherchées
CREATE INDEX idx_product_category ON product(category_id);
CREATE INDEX idx_orders_customer  ON orders(customer_id);
CREATE INDEX idx_orders_user      ON orders(user_id);
CREATE INDEX idx_line_order       ON order_line(order_id);
CREATE INDEX idx_customer_nom     ON customer(nom);