INSERT INTO utilisateur (nom_utilisateur, mot_de_passe_hash, role)
VALUES ('admin', '', 'admin');

-- Insertion des catégories
INSERT INTO categorie (nom)
VALUES
('Entrées'),
('Plats Principaux'),
('Desserts'),
('Boissons');

-- Insertion des plats
INSERT INTO plat (nom, description, prix, id_categorie)
VALUES
(
    'Soupe à l''Oignon',
    'Oignons caramélisés, bouillon de bœuf, fromage gruyère',
    18.00,
    (SELECT id_categorie FROM categorie WHERE nom = 'Entrées')
),
(
    'Foie Gras',
    'Terrine de foie de canard, brioche, confiture de figues',
    24.00,
    (SELECT id_categorie FROM categorie WHERE nom = 'Entrées')
),
(
    'Coq au Vin',
    'Poulet braisé, sauce au vin rouge, petits oignons, champignons',
    38.00,
    (SELECT id_categorie FROM categorie WHERE nom = 'Plats Principaux')
),
(
    'Bœuf Bourguignon',
    'Bœuf mijoté, réduction de vin rouge, légumes racines',
    42.00,
    (SELECT id_categorie FROM categorie WHERE nom = 'Plats Principaux')
);

