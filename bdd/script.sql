
CREATE DATABASE PPE;
USE PPE;

-- TABLE JOUEUR
CREATE TABLE joueur(
    id INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    pseudo VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    mdp VARCHAR(255) NOT NULL,
    professionnel ENUM('amateur', 'professionnel'),
    date_creation DATETIME NOT NULL,
    statut_verification BOOLEAN NOT NULL DEFAULT 0,
    date_verification DATETIME,
    cgu BOOLEAN NOT NULL DEFAULT 0,
    PRIMARY KEY(id)
);

-- TABLE ENSEIGNE
CREATE TABLE enseigne(
    id INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mdp VARCHAR(255) NOT NULL,
    logo VARCHAR(255),
    categorie ENUM('editeur', 'plateforme', 'media', 'evenement', 'sponsor') NOT NULL DEFAULT 'sponsor',
    statut_compte ENUM('en attente', 'accepte', 'refuse') NOT NULL DEFAULT 'en attente',
    description TEXT,
    cgu BOOLEAN NOT NULL DEFAULT 0,
    PRIMARY KEY(id)
);

-- TABLE JEU
CREATE TABLE jeu(
    id INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    categorie VARCHAR(255),
    description TEXT,
    version VARCHAR(100),
    img_logo VARCHAR(255),
    img_poster VARCHAR(255),
    img_banniere VARCHAR(255),
    plateforme VARCHAR(255),
    PRIMARY KEY(id)
);

-- TABLE TOURNOI
CREATE TABLE tournoi(
    id INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    description TEXT,
    prix_acces DECIMAL(10,2) DEFAULT 0,
    cash_prize DECIMAL(10,2) DEFAULT 0,
    nb_place INT NOT NULL,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME NOT NULL,
    statut VARCHAR(50),
    type_tournoi VARCHAR(100),
    type_organisateur VARCHAR(50),
    id_jeu INT NOT NULL,
    id_joueur_organisateur INT,
    id_enseigne_organisatrice INT,
    PRIMARY KEY(id),
    FOREIGN KEY(id_jeu) REFERENCES jeu(id),
    FOREIGN KEY(id_joueur_organisateur) REFERENCES joueur(id),
    FOREIGN KEY(id_enseigne_organisatrice) REFERENCES enseigne(id)
);

-- TABLE INSCRIPTION
CREATE TABLE inscription(
    id INT NOT NULL AUTO_INCREMENT,
    id_joueur INT NOT NULL,
    id_tournoi INT NOT NULL,
    date_inscription DATETIME NOT NULL,
    PRIMARY KEY(id),
    UNIQUE(id_joueur, id_tournoi),
    FOREIGN KEY(id_joueur) REFERENCES joueur(id),
    FOREIGN KEY(id_tournoi) REFERENCES tournoi(id)
);

-- TABLE PORTEFEUILLE
CREATE TABLE portefeuille(
    id INT NOT NULL AUTO_INCREMENT,
    date_creation DATETIME NOT NULL,
    solde DECIMAL(10,2) NOT NULL DEFAULT 0,
    id_joueur INT UNIQUE,
    id_enseigne INT UNIQUE,
    PRIMARY KEY(id),
    FOREIGN KEY(id_joueur) REFERENCES joueur(id),
    FOREIGN KEY(id_enseigne) REFERENCES enseigne(id)
);

-- TABLE STRIPE
CREATE TABLE stripe(
    id INT NOT NULL AUTO_INCREMENT,
    montant_euros DECIMAL(10,2) NOT NULL,
    montant_credit INT NOT NULL,
    devise VARCHAR(10) NOT NULL DEFAULT 'eur',
    mode_paiement VARCHAR(50) NOT NULL DEFAULT 'simule',
    stripe_payment_id VARCHAR(255) NOT NULL UNIQUE,
    date_paiement DATETIME NOT NULL,
    statut_paiement ENUM('en_attente', 'paye', 'echoue', 'rembourse') NOT NULL DEFAULT 'en_attente',
    id_portefeuille INT NOT NULL,
    PRIMARY KEY(id),
    FOREIGN KEY(id_portefeuille) REFERENCES portefeuille(id)
);

-- TABLE RESULTAT
CREATE TABLE resultat(
    id INT NOT NULL AUTO_INCREMENT,
    classement INT NOT NULL,
    score INT,
    gain_credit INT DEFAULT 0,
    statut_attribution VARCHAR(50),
    date_attribution DATETIME,
    id_inscription INT NOT NULL UNIQUE,
    PRIMARY KEY(id),
    FOREIGN KEY(id_inscription) REFERENCES inscription(id)
);

-- TABLE MOUVEMENT_CREDIT
CREATE TABLE mouvement_credit(
    id INT NOT NULL AUTO_INCREMENT,
    type_mouvement ENUM('achat', 'inscription', 'gain', 'dotation', 'creation', 'remboursement') NOT NULL,
    montant INT NOT NULL,
    description TEXT,
    source VARCHAR(255),
    date_mouvement DATETIME NOT NULL,
    id_portefeuille INT NOT NULL,
    id_stripe INT UNIQUE,
    id_resultat INT,
    id_inscription INT,
    PRIMARY KEY(id),
    FOREIGN KEY(id_portefeuille) REFERENCES portefeuille(id),
    FOREIGN KEY(id_stripe) REFERENCES stripe(id),
    FOREIGN KEY(id_resultat) REFERENCES resultat(id),
    FOREIGN KEY(id_inscription) REFERENCES inscription(id)
);

-- TABLE OFFRES
CREATE TABLE offres(
    id INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    credits INT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    populaire BOOLEAN NOT NULL DEFAULT 0,
    PRIMARY KEY(id)
);

INSERT INTO offres (nom, credits, prix, populaire) VALUES
('STARTER', 50, 5.00, 0),
('JOUEUR', 100, 10.00, 1),
('FLEXEUR', 300, 25.00, 0),
('ULTIME', 1000, 75.00, 0);

INSERT INTO enseigne (nom, email, mdp, logo, categorie, statut_compte, description, cgu) VALUES
('Capcom', 'contact@capcom-partenaire.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'editeur', 'accepte', 'Editeur officiel de licences de combat et tournois homologues.', 1),
('Steam', 'contact@steam-partenaire.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'plateforme', 'accepte', 'Plateforme PC partenaire pour l hebergement et la distribution des jeux.', 1),
('Twitch', 'contact@twitch-partenaire.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'media', 'accepte', 'Diffusion officielle des finales et evenements majeurs.', 1),
('ESL', 'contact@esl-partenaire.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'evenement', 'accepte', 'Organisation et arbitrage des tournois majeurs.', 1),
('PlayStation', 'contact@playstation-partenaire.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'plateforme', 'accepte', 'Partenaire console officiel pour les tournois en ligne.', 1),
('Red Bull Gaming', 'contact@redbull-partenaire.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'sponsor', 'accepte', 'Sponsor officiel des cashprizes et evenements speciaux.', 1);

INSERT INTO portefeuille (date_creation, solde, id_joueur, id_enseigne)
SELECT NOW(), 5000, NULL, id FROM enseigne WHERE statut_compte = 'accepte';

INSERT INTO mouvement_credit (type_mouvement, montant, description, source, date_mouvement, id_portefeuille)
SELECT 'dotation', 5000, 'Dotation partenaire validé', 'validation_partenaire', NOW(), id FROM portefeuille WHERE id_enseigne IS NOT NULL;
