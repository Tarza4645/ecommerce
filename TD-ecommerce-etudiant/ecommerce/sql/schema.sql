
DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');


CREATE TABLE produit (
    id  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER,
    photo TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('T-shirt', 19.99, 'A comfortable cotton t-shirt.', 4, 'tshirt.jpg', 1),
('Jeans', 49.99, 'Stylish denim jeans.', 5, 'jeans.jpg', 1),
('Dress', 79.99, 'Elegant evening dress.', 5, 'dress.jpg', 2),
('Sneakers', 59.99, 'Casual sneakers for everyday wear.', 4, 'sneakers.jpg', 1),
('Jacket', 99.99, 'Warm winter jacket.', 5, 'jacket.jpg', 2),
('Backpack', 39.99, 'Durable backpack for school or travel.', 4, 'backpack.jpg', 3);