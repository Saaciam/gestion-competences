-- ============================================================
--  GDC — Gestion des Compétences
--  Plateforme de recrutement d'un cabinet : candidats, entreprises,
--  appels d'offres, candidatures et tests psychotechniques.
--  MySQL 8.0 · utf8mb4 · toutes les données de démonstration sont fictives.
--  Correspondance avec les tables d'origine (GDCTBxx) : voir README.
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';   -- même fuseau que PHP (Africa/Abidjan = UTC)
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `gdc` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `gdc`;

DROP TABLE IF EXISTS historique, message, reponse_candidat, passage_test, secteur_test, reponse, question,
    type_test, candidature, appel_offre_competence, appel_offre, entreprise, loisir, experience, cursus,
    candidat_competence, candidat, utilisateur, type_contrat, diplome, niveau_maitrise, competence,
    statut_juridique, secteur, situation_matrimoniale, genre, ville, pays;

-- =========================== Référentiels ===========================

CREATE TABLE pays (                                -- GDCTB01
  id_pays CHAR(3) PRIMARY KEY,
  libelle VARCHAR(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE ville (                               -- GDCTB09
  id_ville INT AUTO_INCREMENT PRIMARY KEY,
  libelle  VARCHAR(60) NOT NULL,
  id_pays  CHAR(3) NOT NULL,
  FOREIGN KEY (id_pays) REFERENCES pays (id_pays)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE genre (                               -- GDCTB14
  id_genre CHAR(1) PRIMARY KEY,
  libelle  VARCHAR(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE situation_matrimoniale (              -- GDCTB04
  id_situation CHAR(1) PRIMARY KEY,
  libelle      VARCHAR(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE secteur (                             -- GDCTB40
  id_secteur INT AUTO_INCREMENT PRIMARY KEY,
  libelle    VARCHAR(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE statut_juridique (                    -- GDCTB61
  id_statut_juridique VARCHAR(8) PRIMARY KEY,
  libelle             VARCHAR(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE competence (                          -- GDCTB06
  id_competence INT AUTO_INCREMENT PRIMARY KEY,
  libelle       VARCHAR(80) NOT NULL,
  categorie     ENUM('technique','comportementale') NOT NULL DEFAULT 'technique',
  UNIQUE KEY uk_competence (libelle)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE niveau_maitrise (                     -- GDCTB60
  id_niveau INT PRIMARY KEY,                       -- 1 à 4 : sert aussi de rang
  libelle   VARCHAR(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE diplome (                             -- GDCTB10
  id_diplome INT AUTO_INCREMENT PRIMARY KEY,
  libelle    VARCHAR(80) NOT NULL,
  rang       TINYINT NOT NULL COMMENT 'niveau : 1 = CAP/BEP … 6 = Doctorat'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE type_contrat (                        -- GDCTB11
  id_type_contrat VARCHAR(8) PRIMARY KEY,
  libelle         VARCHAR(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================== Comptes ===========================

CREATE TABLE utilisateur (                         -- GDCTB19 / GDCTB25 / GDCTB68
  id_utilisateur     INT AUTO_INCREMENT PRIMARY KEY,
  email              VARCHAR(150) NOT NULL,
  mot_de_passe       VARCHAR(255) NOT NULL,
  role               ENUM('candidat','entreprise','employe','admin') NOT NULL,
  nom_affiche        VARCHAR(150) NOT NULL,
  actif              TINYINT(1) NOT NULL DEFAULT 1,
  date_creation      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  derniere_connexion DATETIME NULL,
  UNIQUE KEY uk_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================== Candidats & CV ===========================

CREATE TABLE candidat (                            -- GDCTB07
  id_candidat     INT AUTO_INCREMENT PRIMARY KEY,
  id_utilisateur  INT NOT NULL UNIQUE,
  nom             VARCHAR(60) NOT NULL,
  prenom          VARCHAR(80) NOT NULL,
  date_naissance  DATE NULL,
  id_genre        CHAR(1) NULL,
  id_situation    CHAR(1) NULL,
  id_pays         CHAR(3) NULL,
  id_ville        INT NULL,
  telephone       VARCHAR(20) NULL,
  adresse         VARCHAR(150) NULL,
  photo           VARCHAR(200) NOT NULL DEFAULT '',
  titre_profil    VARCHAR(120) NULL COMMENT 'ex. : Développeur web junior',
  presentation    TEXT NULL,
  FOREIGN KEY (id_utilisateur) REFERENCES utilisateur (id_utilisateur) ON DELETE CASCADE,
  FOREIGN KEY (id_genre)     REFERENCES genre (id_genre),
  FOREIGN KEY (id_situation) REFERENCES situation_matrimoniale (id_situation),
  FOREIGN KEY (id_pays)      REFERENCES pays (id_pays),
  FOREIGN KEY (id_ville)     REFERENCES ville (id_ville)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE candidat_competence (                 -- GDCTB16
  id_candidat   INT NOT NULL,
  id_competence INT NOT NULL,
  id_niveau     INT NOT NULL,
  PRIMARY KEY (id_candidat, id_competence),
  FOREIGN KEY (id_candidat)   REFERENCES candidat (id_candidat) ON DELETE CASCADE,
  FOREIGN KEY (id_competence) REFERENCES competence (id_competence) ON DELETE CASCADE,
  FOREIGN KEY (id_niveau)     REFERENCES niveau_maitrise (id_niveau)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE cursus (                              -- GDCTB17
  id_cursus     INT AUTO_INCREMENT PRIMARY KEY,
  id_candidat   INT NOT NULL,
  id_diplome    INT NOT NULL,
  intitule      VARCHAR(150) NOT NULL COMMENT 'spécialité',
  etablissement VARCHAR(150) NOT NULL,
  annee         YEAR NOT NULL,
  FOREIGN KEY (id_candidat) REFERENCES candidat (id_candidat) ON DELETE CASCADE,
  FOREIGN KEY (id_diplome)  REFERENCES diplome (id_diplome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE experience (                          -- GDCTB18
  id_experience   INT AUTO_INCREMENT PRIMARY KEY,
  id_candidat     INT NOT NULL,
  poste           VARCHAR(120) NOT NULL,
  entreprise      VARCHAR(120) NOT NULL,
  id_type_contrat VARCHAR(8) NOT NULL,
  date_debut      DATE NOT NULL,
  date_fin        DATE NULL COMMENT 'NULL = poste actuel',
  description     TEXT NULL,
  FOREIGN KEY (id_candidat)     REFERENCES candidat (id_candidat) ON DELETE CASCADE,
  FOREIGN KEY (id_type_contrat) REFERENCES type_contrat (id_type_contrat)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE loisir (                              -- GDCTB05 / GDCTB15
  id_loisir   INT AUTO_INCREMENT PRIMARY KEY,
  id_candidat INT NOT NULL,
  libelle     VARCHAR(60) NOT NULL,
  FOREIGN KEY (id_candidat) REFERENCES candidat (id_candidat) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================== Entreprises & offres ===========================

CREATE TABLE entreprise (                          -- GDCTB41
  id_entreprise       INT AUTO_INCREMENT PRIMARY KEY,
  id_utilisateur      INT NOT NULL UNIQUE,
  raison_sociale      VARCHAR(120) NOT NULL,
  id_secteur          INT NOT NULL,
  id_statut_juridique VARCHAR(8) NOT NULL,
  id_pays             CHAR(3) NOT NULL,
  ville               VARCHAR(60) NOT NULL,
  adresse             VARCHAR(150) NOT NULL,
  tel_standard        VARCHAR(20) NOT NULL,
  tel_commercial      VARCHAR(20) NULL,
  email_contact       VARCHAR(150) NOT NULL,
  site_web            VARCHAR(150) NULL,
  description         TEXT NULL,
  statut_validation   ENUM('en_attente','validee','refusee') NOT NULL DEFAULT 'en_attente' COMMENT 'RG1',
  abonnement_fin      DATE NULL COMMENT 'RG2 : CVthèque accessible jusqu''à cette date',
  FOREIGN KEY (id_utilisateur)      REFERENCES utilisateur (id_utilisateur) ON DELETE CASCADE,
  FOREIGN KEY (id_secteur)          REFERENCES secteur (id_secteur),
  FOREIGN KEY (id_statut_juridique) REFERENCES statut_juridique (id_statut_juridique),
  FOREIGN KEY (id_pays)             REFERENCES pays (id_pays)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE appel_offre (                         -- GDCTB51
  num_appel_offre     INT AUTO_INCREMENT PRIMARY KEY,
  id_entreprise       INT NOT NULL,
  intitule            VARCHAR(150) NOT NULL,
  id_secteur          INT NOT NULL,
  id_type_contrat     VARCHAR(8) NOT NULL,
  ville               VARCHAR(60) NOT NULL,
  date_emission       DATE NOT NULL,
  date_limite         DATE NOT NULL,
  nombre_postes       INT NOT NULL DEFAULT 1,
  age_limite          INT NULL,
  experience_min      TINYINT NOT NULL DEFAULT 0 COMMENT 'en années',
  id_diplome_min      INT NULL,
  salaire_min         INT NULL,
  salaire_max         INT NULL,
  mission_principale  TEXT NOT NULL,
  activite_principale TEXT NOT NULL,
  statut              ENUM('publiee','cloturee') NOT NULL DEFAULT 'publiee',
  FOREIGN KEY (id_entreprise)   REFERENCES entreprise (id_entreprise) ON DELETE CASCADE,
  FOREIGN KEY (id_secteur)      REFERENCES secteur (id_secteur),
  FOREIGN KEY (id_type_contrat) REFERENCES type_contrat (id_type_contrat),
  FOREIGN KEY (id_diplome_min)  REFERENCES diplome (id_diplome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE appel_offre_competence (              -- GDCTB70
  num_appel_offre INT NOT NULL,
  id_competence   INT NOT NULL,
  id_niveau_min   INT NOT NULL DEFAULT 2,
  PRIMARY KEY (num_appel_offre, id_competence),
  FOREIGN KEY (num_appel_offre) REFERENCES appel_offre (num_appel_offre) ON DELETE CASCADE,
  FOREIGN KEY (id_competence)   REFERENCES competence (id_competence) ON DELETE CASCADE,
  FOREIGN KEY (id_niveau_min)   REFERENCES niveau_maitrise (id_niveau)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE candidature (                         -- GDCTB69 (+ Analyse)
  id_candidature   INT AUTO_INCREMENT PRIMARY KEY,
  id_candidat      INT NOT NULL,
  num_appel_offre  INT NOT NULL,
  date_candidature DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  lettre           TEXT NULL,
  score_adequation TINYINT NOT NULL DEFAULT 0 COMMENT '% calculé à la candidature',
  statut           ENUM('en_test','envoyee','preselectionnee','entretien','retenue','refusee') NOT NULL DEFAULT 'envoyee',
  date_maj         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  date_entretien   DATETIME NULL,
  commentaire      TEXT NULL,
  UNIQUE KEY uk_candidature (id_candidat, num_appel_offre),
  FOREIGN KEY (id_candidat)     REFERENCES candidat (id_candidat) ON DELETE CASCADE,
  FOREIGN KEY (num_appel_offre) REFERENCES appel_offre (num_appel_offre) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================== Tests psychotechniques ===========================

CREATE TABLE type_test (                           -- GDCTB36
  id_type_test INT AUTO_INCREMENT PRIMARY KEY,
  libelle      VARCHAR(60) NOT NULL,
  description  VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE question (                            -- GDCTB33
  id_question  INT AUTO_INCREMENT PRIMARY KEY,
  id_type_test INT NOT NULL,
  libelle      VARCHAR(300) NOT NULL,
  ordre        INT NOT NULL DEFAULT 0,
  FOREIGN KEY (id_type_test) REFERENCES type_test (id_type_test) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reponse (                             -- GDCTB56
  id_reponse  INT AUTO_INCREMENT PRIMARY KEY,
  id_question INT NOT NULL,
  libelle     VARCHAR(200) NOT NULL,
  correcte    TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (id_question) REFERENCES question (id_question) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE secteur_test (                        -- GDCTB66 : tests exigés par secteur
  id_secteur     INT NOT NULL,
  id_type_test   INT NOT NULL,
  duree_minutes  INT NOT NULL DEFAULT 10,
  PRIMARY KEY (id_secteur, id_type_test),
  FOREIGN KEY (id_secteur)   REFERENCES secteur (id_secteur) ON DELETE CASCADE,
  FOREIGN KEY (id_type_test) REFERENCES type_test (id_type_test) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE passage_test (                        -- GDCTB65
  id_passage     INT AUTO_INCREMENT PRIMARY KEY,
  id_candidature INT NOT NULL,
  id_type_test   INT NOT NULL,
  date_debut     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  date_fin       DATETIME NULL,
  duree_minutes  INT NOT NULL,
  nb_questions   INT NOT NULL DEFAULT 0,
  nb_bonnes      INT NOT NULL DEFAULT 0,
  score          TINYINT NULL COMMENT '% de bonnes réponses',
  UNIQUE KEY uk_passage (id_candidature, id_type_test),
  FOREIGN KEY (id_candidature) REFERENCES candidature (id_candidature) ON DELETE CASCADE,
  FOREIGN KEY (id_type_test)   REFERENCES type_test (id_type_test) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reponse_candidat (                    -- GDCTB64
  id_passage  INT NOT NULL,
  id_question INT NOT NULL,
  id_reponse  INT NULL,
  PRIMARY KEY (id_passage, id_question),
  FOREIGN KEY (id_passage)  REFERENCES passage_test (id_passage) ON DELETE CASCADE,
  FOREIGN KEY (id_question) REFERENCES question (id_question) ON DELETE CASCADE,
  FOREIGN KEY (id_reponse)  REFERENCES reponse (id_reponse) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =========================== Messagerie & traçabilité ===========================

CREATE TABLE message (                             -- GDCTB72
  id_message      INT AUTO_INCREMENT PRIMARY KEY,
  id_expediteur   INT NOT NULL,
  id_destinataire INT NOT NULL,
  objet           VARCHAR(150) NOT NULL,
  contenu         TEXT NOT NULL,
  date_envoi      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  lu              TINYINT(1) NOT NULL DEFAULT 0,
  id_candidature  INT NULL,
  FOREIGN KEY (id_expediteur)   REFERENCES utilisateur (id_utilisateur) ON DELETE CASCADE,
  FOREIGN KEY (id_destinataire) REFERENCES utilisateur (id_utilisateur) ON DELETE CASCADE,
  FOREIGN KEY (id_candidature)  REFERENCES candidature (id_candidature) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE historique (                          -- GDCTB27 · RG10
  id_historique  INT AUTO_INCREMENT PRIMARY KEY,
  id_utilisateur INT NULL,
  action         VARCHAR(60) NOT NULL,
  details        VARCHAR(255) NULL,
  date_action    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_utilisateur) REFERENCES utilisateur (id_utilisateur) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
--  Données de référence
-- ============================================================

INSERT INTO pays VALUES ('CIV','Côte d''Ivoire'),('SEN','Sénégal'),('BEN','Bénin'),('BFA','Burkina Faso'),
  ('CMR','Cameroun'),('TGO','Togo'),('MLI','Mali'),('GHA','Ghana'),('FRA','France');

INSERT INTO ville (libelle, id_pays) VALUES ('Abidjan','CIV'),('Bouaké','CIV'),('Yamoussoukro','CIV'),
  ('San-Pédro','CIV'),('Dakar','SEN'),('Cotonou','BEN'),('Ouagadougou','BFA'),('Douala','CMR'),
  ('Lomé','TGO'),('Bamako','MLI'),('Accra','GHA'),('Paris','FRA');

INSERT INTO genre VALUES ('F','Féminin'),('M','Masculin');
INSERT INTO situation_matrimoniale VALUES ('C','Célibataire'),('M','Marié(e)'),('D','Divorcé(e)'),('V','Veuf/Veuve');

INSERT INTO secteur (libelle) VALUES ('Informatique & numérique'),('Banque, finance & assurance'),
  ('BTP & industrie'),('Santé'),('Commerce & distribution'),('Télécommunications'),('Agro-industrie'),
  ('Ressources humaines'),('Logistique & transport');

INSERT INTO statut_juridique VALUES ('SA','Société anonyme'),('SARL','Société à responsabilité limitée'),
  ('SAS','Société par actions simplifiée'),('SUARL','SARL unipersonnelle'),('EI','Entreprise individuelle'),
  ('GIE','Groupement d''intérêt économique'),('ONG','Organisation non gouvernementale');

INSERT INTO niveau_maitrise VALUES (1,'Débutant'),(2,'Intermédiaire'),(3,'Avancé'),(4,'Expert');

INSERT INTO diplome (libelle, rang) VALUES ('CAP / BEP',1),('Baccalauréat',2),('BTS / DUT (Bac+2)',3),
  ('Licence (Bac+3)',4),('Master / Ingénieur (Bac+5)',5),('Doctorat (Bac+8)',6);

INSERT INTO type_contrat VALUES ('CDI','Contrat à durée indéterminée'),('CDD','Contrat à durée déterminée'),
  ('STAGE','Stage'),('INTERIM','Intérim'),('FREE','Freelance / Consultant');

INSERT INTO competence (libelle, categorie) VALUES
  ('PHP','technique'),('JavaScript','technique'),('SQL / MySQL','technique'),('Python','technique'),
  ('Java','technique'),('HTML / CSS','technique'),('Laravel','technique'),('React','technique'),
  ('Administration réseau','technique'),('Cybersécurité','technique'),('Analyse de données','technique'),
  ('Excel avancé','technique'),('Comptabilité OHADA / SYSCOHADA','technique'),('Analyse financière','technique'),
  ('Gestion de projet','technique'),('Marketing digital','technique'),('Vente / négociation commerciale','technique'),
  ('AutoCAD','technique'),('Conduite de chantier','technique'),('Gestion de la paie','technique'),
  ('Logistique / supply chain','technique'),('Soins infirmiers','technique'),('Anglais professionnel','technique'),
  ('Communication','comportementale'),('Travail en équipe','comportementale'),('Leadership','comportementale'),
  ('Rigueur','comportementale'),('Autonomie','comportementale'),('Gestion du stress','comportementale'),
  ('Esprit d''analyse','comportementale'),('Sens du service client','comportementale');

-- ============================================================
--  Tests psychotechniques
-- ============================================================

INSERT INTO type_test (id_type_test, libelle, description) VALUES
 (1,'Raisonnement logique','Suites, déductions et relations entre éléments.'),
 (2,'Raisonnement numérique','Calcul mental, pourcentages et problèmes chiffrés.'),
 (3,'Aptitude verbale','Vocabulaire, synonymes et compréhension.');

INSERT INTO question (id_question, id_type_test, libelle, ordre) VALUES
 (1,1,'Quel nombre complète la suite : 2, 4, 8, 16, … ?',1),
 (2,1,'Tous les chats sont des félins. Félix est un chat. Donc :',2),
 (3,1,'Quelle lettre complète la suite : A, C, E, G, … ?',3),
 (4,1,'Si LUNDI est le 1er jour, quel jour est le 10e jour ?',4),
 (5,1,'Un carré est à un cube ce qu''un cercle est à :',5),
 (6,2,'Combien font 15 % de 200 ?',1),
 (7,2,'Un article coûte 8 000 FCFA. Il est soldé à -25 %. Quel est son nouveau prix ?',2),
 (8,2,'Un ouvrier fait 12 pièces en 3 heures. Combien en fait-il en 7 heures ?',3),
 (9,2,'Quelle est la moyenne de 12, 15 et 18 ?',4),
 (10,2,'Un capital de 100 000 FCFA placé à 10 % par an rapporte combien d''intérêts simples en 2 ans ?',5),
 (11,3,'Quel est le synonyme de « rigoureux » ?',1),
 (12,3,'Quel est l''antonyme de « prolixe » ?',2),
 (13,3,'Complétez : « Il faut battre le fer pendant qu''il est … »',3),
 (14,3,'Quel mot est mal orthographié ?',4),
 (15,3,'« Pallier » s''emploie correctement dans :',5);

INSERT INTO reponse (id_question, libelle, correcte) VALUES
 (1,'24',0),(1,'32',1),(1,'30',0),(1,'20',0),
 (2,'Félix est un félin',1),(2,'Tous les félins sont des chats',0),(2,'Félix n''est pas un félin',0),(2,'On ne peut rien conclure',0),
 (3,'H',0),(3,'I',1),(3,'J',0),(3,'F',0),
 (4,'Mardi',0),(4,'Mercredi',1),(4,'Jeudi',0),(4,'Lundi',0),
 (5,'Un triangle',0),(5,'Une sphère',1),(5,'Un cylindre',0),(5,'Un rond',0),
 (6,'20',0),(6,'30',1),(6,'35',0),(6,'15',0),
 (7,'6 000 FCFA',1),(7,'6 500 FCFA',0),(7,'5 500 FCFA',0),(7,'7 000 FCFA',0),
 (8,'21',0),(8,'28',1),(8,'24',0),(8,'32',0),
 (9,'14',0),(9,'15',1),(9,'16',0),(9,'45',0),
 (10,'10 000 FCFA',0),(10,'20 000 FCFA',1),(10,'21 000 FCFA',0),(10,'12 000 FCFA',0),
 (11,'Strict',1),(11,'Rigide',0),(11,'Robuste',0),(11,'Rapide',0),
 (12,'Bavard',0),(12,'Concis',1),(12,'Prolifique',0),(12,'Prudent',0),
 (13,'Chaud',1),(13,'Rouge',0),(13,'Dur',0),(13,'Neuf',0),
 (14,'Développement',0),(14,'Apparaître',0),(14,'Rythme',0),(14,'Connection',1),
 (15,'Pallier un manque',1),(15,'Pallier à un manque',0),(15,'Pallier contre un manque',0),(15,'Pallier de un manque',0);

INSERT INTO secteur_test (id_secteur, id_type_test, duree_minutes) VALUES
 (1,1,8),(1,2,8),          -- Informatique : logique + numérique
 (2,2,8),(2,3,6),          -- Banque : numérique + verbal
 (3,1,8),                  -- BTP : logique
 (5,3,6),                  -- Commerce : verbal
 (6,1,8),                  -- Télécoms : logique
 (8,3,6);                  -- RH : verbal

-- ============================================================
--  Comptes de démonstration (mot de passe : voir README)
--  $2y$10$Wp9srf6ZK1wilWHsFatqKuXmCLJgMMe680ToJa4dm2vOEAptf.RYi = admin123 · $2y$10$JAnP9t7MdZvyrbAxbzVea.25K20ZIgqlayxoTy/vAjdtacHoQzmOG = demo1234
-- ============================================================

INSERT INTO utilisateur (id_utilisateur, email, mot_de_passe, role, nom_affiche) VALUES
 (1,'admin@gdc.local','$2y$10$Wp9srf6ZK1wilWHsFatqKuXmCLJgMMe680ToJa4dm2vOEAptf.RYi','admin','Cabinet GDC — Administration'),
 (2,'recruteur@gdc.local','$2y$10$JAnP9t7MdZvyrbAxbzVea.25K20ZIgqlayxoTy/vAjdtacHoQzmOG','employe','Awa Koné (chargée de recrutement)'),
 (10,'rh@techivoire.exemple','$2y$10$JAnP9t7MdZvyrbAxbzVea.25K20ZIgqlayxoTy/vAjdtacHoQzmOG','entreprise','TechIvoire Solutions'),
 (11,'recrutement@banque-lagune.exemple','$2y$10$JAnP9t7MdZvyrbAxbzVea.25K20ZIgqlayxoTy/vAjdtacHoQzmOG','entreprise','Banque Lagune'),
 (12,'contact@batiplus.exemple','$2y$10$JAnP9t7MdZvyrbAxbzVea.25K20ZIgqlayxoTy/vAjdtacHoQzmOG','entreprise','BâtiPlus CI'),
 (20,'kouame.yao@exemple.ci','$2y$10$JAnP9t7MdZvyrbAxbzVea.25K20ZIgqlayxoTy/vAjdtacHoQzmOG','candidat','Yao Kouamé'),
 (21,'aminata.diallo@exemple.sn','$2y$10$JAnP9t7MdZvyrbAxbzVea.25K20ZIgqlayxoTy/vAjdtacHoQzmOG','candidat','Aminata Diallo'),
 (22,'serge.ahoua@exemple.ci','$2y$10$JAnP9t7MdZvyrbAxbzVea.25K20ZIgqlayxoTy/vAjdtacHoQzmOG','candidat','Serge Ahoua'),
 (23,'grace.mensah@exemple.gh','$2y$10$JAnP9t7MdZvyrbAxbzVea.25K20ZIgqlayxoTy/vAjdtacHoQzmOG','candidat','Grâce Mensah'),
 (24,'ibrahim.traore@exemple.bf','$2y$10$JAnP9t7MdZvyrbAxbzVea.25K20ZIgqlayxoTy/vAjdtacHoQzmOG','candidat','Ibrahim Traoré');

INSERT INTO entreprise (id_entreprise, id_utilisateur, raison_sociale, id_secteur, id_statut_juridique, id_pays, ville, adresse,
                        tel_standard, tel_commercial, email_contact, site_web, description, statut_validation, abonnement_fin) VALUES
 (1,10,'TechIvoire Solutions',1,'SARL','CIV','Abidjan','Cocody Riviera 3','0700000010','0500000010','rh@techivoire.exemple',
  'https://techivoire.exemple','ESN spécialisée dans le développement d''applications web et mobiles pour les PME d''Afrique de l''Ouest.','validee', DATE_ADD(CURDATE(), INTERVAL 6 MONTH)),
 (2,11,'Banque Lagune',2,'SA','CIV','Abidjan','Plateau, avenue Chardy','0700000011',NULL,'recrutement@banque-lagune.exemple',
  NULL,'Banque commerciale présente dans 4 pays de l''UEMOA.','validee', NULL),
 (3,12,'BâtiPlus CI',3,'SAS','CIV','Bouaké','Zone industrielle','0700000012',NULL,'contact@batiplus.exemple',
  NULL,'Entreprise de construction et de génie civil.','en_attente', NULL);

INSERT INTO candidat (id_candidat, id_utilisateur, nom, prenom, date_naissance, id_genre, id_situation, id_pays, id_ville,
                      telephone, adresse, titre_profil, presentation) VALUES
 (1,20,'Kouamé','Yao','1998-04-12','M','C','CIV',1,'0700000020','Yopougon, Abidjan','Développeur web PHP / JavaScript',
  'Développeur web passionné, 3 ans d''expérience sur des applications PHP/MySQL et des interfaces JavaScript. Je cherche à rejoindre une équipe produit.'),
 (2,21,'Diallo','Aminata','1995-09-03','F','M','SEN',5,'0700000021','Plateau, Dakar','Analyste financière',
  'Analyste financière rigoureuse, spécialisée en contrôle de gestion et reporting SYSCOHADA.'),
 (3,22,'Ahoua','Serge','2000-01-25','M','C','CIV',2,'0700000022','Bouaké centre','Technicien réseau',
  'Technicien réseau certifié, à l''aise avec l''administration Linux et la sécurité des infrastructures.'),
 (4,23,'Mensah','Grâce','1997-06-30','F','C','GHA',11,'0700000023','Osu, Accra','Data analyst bilingue',
  'Data analyst bilingue français-anglais, Python et SQL, goût pour la visualisation de données.'),
 (5,24,'Traoré','Ibrahim','1993-11-08','M','M','BFA',7,'0700000024','Ouaga 2000','Conducteur de travaux',
  'Conducteur de travaux avec 6 ans d''expérience sur des chantiers de bâtiment et de voirie.');

INSERT INTO candidat_competence VALUES
 (1,1,3),(1,2,3),(1,3,3),(1,6,4),(1,7,2),(1,25,3),(1,28,3),
 (2,12,4),(2,13,4),(2,14,3),(2,27,4),(2,30,3),(2,24,2),
 (3,9,3),(3,10,2),(3,4,1),(3,28,3),(3,29,2),
 (4,4,3),(4,3,3),(4,11,4),(4,12,3),(4,23,4),(4,30,3),(4,24,3),
 (5,18,3),(5,19,4),(5,15,3),(5,26,3),(5,29,3);

INSERT INTO cursus (id_candidat, id_diplome, intitule, etablissement, annee) VALUES
 (1,2,'Série C','Lycée classique d''Abidjan',2016),(1,4,'Informatique de gestion','Université Félix Houphouët-Boigny',2019),
 (2,5,'Finance et contrôle','Université Cheikh Anta Diop',2019),
 (3,3,'Réseaux et télécommunications','INP-HB Yamoussoukro',2021),
 (4,5,'Statistique et économie appliquée','ENSEA Abidjan',2021),
 (5,5,'Génie civil','2iE Ouagadougou',2017);

INSERT INTO experience (id_candidat, poste, entreprise, id_type_contrat, date_debut, date_fin, description) VALUES
 (1,'Développeur web','Agence Digitale Plus','CDI','2021-02-01',NULL,'Développement de sites et d''applications PHP/MySQL, intégration d''API.'),
 (1,'Stagiaire développeur','Ministère du Numérique','STAGE','2020-06-01','2020-12-31','Refonte d''un intranet.'),
 (2,'Contrôleuse de gestion','Groupe Sahel Distribution','CDI','2019-10-01',NULL,'Budgets, tableaux de bord mensuels, clôtures.'),
 (3,'Technicien support','Télécom Services','CDD','2021-09-01','2023-08-31','Maintenance du parc et du réseau.'),
 (4,'Data analyst junior','Insight Africa','CDD','2021-11-01','2023-10-31','Tableaux de bord Power BI, études de marché.'),
 (5,'Conducteur de travaux','Sotraco BTP','CDI','2017-09-01',NULL,'Pilotage de chantiers de 2 à 10 millions de FCFA.');

INSERT INTO loisir (id_candidat, libelle) VALUES (1,'Football'),(1,'Jeux vidéo'),(2,'Lecture'),(2,'Voyages'),
 (3,'Électronique'),(4,'Photographie'),(4,'Course à pied'),(5,'Pêche');

INSERT INTO appel_offre (num_appel_offre, id_entreprise, intitule, id_secteur, id_type_contrat, ville, date_emission, date_limite,
                         nombre_postes, age_limite, experience_min, id_diplome_min, salaire_min, salaire_max,
                         mission_principale, activite_principale) VALUES
 (1,1,'Développeur web PHP / Laravel',1,'CDI','Abidjan',DATE_SUB(CURDATE(), INTERVAL 10 DAY),DATE_ADD(CURDATE(), INTERVAL 30 DAY),2,35,2,4,450000,700000,
  'Concevoir et maintenir les applications web de nos clients.','Développement back-end PHP/Laravel, requêtes SQL, revues de code, participation aux sprints.'),
 (2,1,'Data analyst',1,'CDD','Abidjan',DATE_SUB(CURDATE(), INTERVAL 5 DAY),DATE_ADD(CURDATE(), INTERVAL 25 DAY),1,NULL,1,5,500000,750000,
  'Transformer les données clients en indicateurs utiles à la décision.','Collecte et nettoyage des données, tableaux de bord, analyses ad hoc.'),
 (3,2,'Analyste crédit',2,'CDI','Abidjan',DATE_SUB(CURDATE(), INTERVAL 3 DAY),DATE_ADD(CURDATE(), INTERVAL 40 DAY),3,40,3,5,600000,900000,
  'Analyser les demandes de crédit des entreprises clientes.','Étude des états financiers, notation, rédaction des dossiers de comité de crédit.'),
 (4,2,'Stage — Assistant(e) contrôle de gestion',2,'STAGE','Abidjan',CURDATE(),DATE_ADD(CURDATE(), INTERVAL 20 DAY),2,28,0,4,100000,150000,
  'Appuyer l''équipe contrôle de gestion.','Suivi budgétaire, préparation des reportings mensuels.'),
 (5,1,'Technicien(ne) réseau et sécurité',1,'CDI','Abidjan',DATE_SUB(CURDATE(), INTERVAL 40 DAY),DATE_SUB(CURDATE(), INTERVAL 2 DAY),1,NULL,2,3,350000,500000,
  'Assurer la disponibilité du réseau de l''entreprise.','Administration réseau, supervision, sécurité des accès.');
UPDATE appel_offre SET statut = 'cloturee' WHERE num_appel_offre = 5;

INSERT INTO appel_offre_competence VALUES
 (1,1,3),(1,7,2),(1,3,2),(1,2,2),(1,25,2),
 (2,4,3),(2,3,3),(2,11,3),(2,23,2),
 (3,14,3),(3,13,3),(3,12,3),(3,27,3),
 (4,12,2),(4,13,1),(4,27,2),
 (5,9,3),(5,10,2);

INSERT INTO candidature (id_candidature, id_candidat, num_appel_offre, date_candidature, lettre, score_adequation, statut, commentaire) VALUES
 (1,1,1,DATE_SUB(NOW(), INTERVAL 6 DAY),'Votre offre correspond exactement à mon parcours PHP/MySQL.',88,'preselectionnee','Bon profil technique, à rencontrer.'),
 (2,4,2,DATE_SUB(NOW(), INTERVAL 2 DAY),'Je souhaite mettre mes compétences en analyse de données à votre service.',100,'envoyee',NULL),
 (3,2,3,DATE_SUB(NOW(), INTERVAL 1 DAY),NULL,93,'envoyee',NULL),
 (4,3,5,DATE_SUB(NOW(), INTERVAL 30 DAY),NULL,90,'refusee','Poste pourvu.');

INSERT INTO passage_test (id_candidature, id_type_test, date_debut, date_fin, duree_minutes, nb_questions, nb_bonnes, score) VALUES
 (1,1,DATE_SUB(NOW(), INTERVAL 6 DAY),DATE_SUB(NOW(), INTERVAL 6 DAY),8,5,4,80),
 (1,2,DATE_SUB(NOW(), INTERVAL 6 DAY),DATE_SUB(NOW(), INTERVAL 6 DAY),8,5,5,100),
 (2,1,DATE_SUB(NOW(), INTERVAL 2 DAY),DATE_SUB(NOW(), INTERVAL 2 DAY),8,5,5,100),
 (2,2,DATE_SUB(NOW(), INTERVAL 2 DAY),DATE_SUB(NOW(), INTERVAL 2 DAY),8,5,4,80),
 (3,2,DATE_SUB(NOW(), INTERVAL 1 DAY),DATE_SUB(NOW(), INTERVAL 1 DAY),8,5,5,100),
 (3,3,DATE_SUB(NOW(), INTERVAL 1 DAY),DATE_SUB(NOW(), INTERVAL 1 DAY),6,5,4,80),
 (4,1,DATE_SUB(NOW(), INTERVAL 30 DAY),DATE_SUB(NOW(), INTERVAL 30 DAY),8,5,3,60),
 (4,2,DATE_SUB(NOW(), INTERVAL 30 DAY),DATE_SUB(NOW(), INTERVAL 30 DAY),8,5,3,60);

INSERT INTO message (id_expediteur, id_destinataire, objet, contenu, date_envoi, lu, id_candidature) VALUES
 (10,20,'Votre candidature : Développeur web PHP / Laravel','Bonjour Yao,\n\nVotre candidature a retenu notre attention. Nous vous proposerons prochainement une date d''entretien.\n\nCordialement,\nTechIvoire Solutions',DATE_SUB(NOW(), INTERVAL 4 DAY),0,1),
 (1,10,'Bienvenue sur GDC','Votre compte entreprise a été validé. Vous pouvez publier vos appels d''offres et consulter la CVthèque.',DATE_SUB(NOW(), INTERVAL 20 DAY),1,NULL);

INSERT INTO historique (id_utilisateur, action, details, date_action) VALUES
 (1,'entreprise_validee','TechIvoire Solutions',DATE_SUB(NOW(), INTERVAL 20 DAY)),
 (20,'candidature','Offre n° 1',DATE_SUB(NOW(), INTERVAL 6 DAY)),
 (10,'statut_candidature','Candidature n° 1 → préselectionnée',DATE_SUB(NOW(), INTERVAL 4 DAY));

SET FOREIGN_KEY_CHECKS = 1;
