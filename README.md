# GDC — Gestion des Compétences

Plateforme web d'un cabinet de recrutement qui met en relation **des entreprises qui recrutent** et **des candidats qui cherchent un emploi**, en s'appuyant sur l'analyse des compétences et sur des **tests psychotechniques**.

Projet de fin d'études réalisé en 2024, reconstruit à partir du code d'origine et du mémoire du projet.

## Fonctionnalités

### Candidats
- Inscription et **CV en ligne** : identité, compétences avec niveau de maîtrise (débutant → expert), formation, expériences, centres d'intérêt, photo.
- Jauge de **complétude du CV**. Il doit être complet à 100 % pour postuler.
- Liste des appels d'offres avec filtres (secteur, contrat, ville, compétence) et **taux d'adéquation** personnalisé pour chaque offre.
- Candidature, puis **tests psychotechniques chronométrés** selon le secteur de l'offre. Le chronomètre est contrôlé côté serveur.
- **Suivi de candidature** sous forme de frise (tests → envoyée → présélection → entretien → décision) et messagerie.

### Entreprises
- Inscription, puis **validation par le cabinet** avant toute publication.
- Publication et gestion d'**appels d'offres** : compétences et niveau attendu, diplôme, expérience, âge limite, salaire, date limite.
- **Candidatures classées** par score (60 % adéquation + 40 % tests), détail compétence par compétence, résultats des tests.
- Décisions : présélection, **convocation à un entretien**, retenue, refus. Le candidat est prévenu automatiquement.
- **CVthèque** : recherche de profils par compétences, niveau, diplôme et pays. Elle est réservée aux abonnés.

### Cabinet (back-office `/admin/`)
- Tableau de bord : indicateurs, entreprises à valider, compétences les plus demandées, résultats moyens aux tests.
- Validation des entreprises et gestion des **abonnements CVthèque**.
- Suivi de toutes les offres, candidatures et candidats (activation ou désactivation des comptes).
- **Conception des tests psychotechniques** : types de test, questions à choix multiple, et tests exigés par secteur avec leur durée.
- **Référentiels** : compétences, secteurs, diplômes, villes.
- **Équipe du cabinet**, en deux groupes : administrateur et chargé de recrutement.
- **Historique** de toutes les interactions.

## Règles de gestion (mémoire)

| Règle | Mise en œuvre |
|---|---|
| RG1 — Inscription validée | Une entreprise ne publie rien tant que le cabinet ne l'a pas validée |
| RG2 — Abonnement actif | La CVthèque n'est accessible qu'avec un abonnement en cours |
| RG3 — Offre structurée | Intitulé, mission, activités, compétences requises (au moins une), expérience, salaire |
| RG4 — Profil complet | Candidature impossible tant que le CV n'est pas complet à 100 % |
| RG5 — Tests obligatoires | La candidature n'est transmise à l'entreprise qu'après les tests ; l'entreprise ne peut pas décider avant |
| RG6 — Confidentialité des résultats | Une entreprise ne voit que les résultats des candidatures à ses propres offres |
| RG7 — Suivi de candidature | Chaque changement de statut envoie un message au candidat |
| RG8 — Délai de réponse | Alerte quand une candidature attend depuis plus de 30 jours après la clôture |
| RG10 — Historique | Chaque action importante est tracée (table `historique`) |

## Technologies (2024)

| Couche | Outil |
|---|---|
| Serveur | PHP 8.2+ (PDO, requêtes préparées) |
| Base de données | MySQL 8.0 (InnoDB, utf8mb4) |
| Interface | HTML5, CSS3, Bootstrap 5.3, Font Awesome 6, Tom Select |
| Interactions | jQuery 3.7 (chronomètre, aperçu des photos, formulaires dynamiques) |
| Déploiement | Apache (XAMPP / WAMP / Laragon) ou Docker |

## Installation

### Option 1 : lancement en un clic sous Windows (PHP et MySQL installés)

```powershell
.\lancer.ps1
```

Le script démarre une instance MySQL propre au projet (dossier `.mysql`, port 3308), importe la base au premier lancement, puis lance le site sur <http://localhost:8001>.
- `Ctrl+C` arrête le serveur web, puis `.\arreter.ps1` arrête MySQL.
- `.\lancer.ps1 -Reinitialiser` remet les données de démonstration.

### Option 2 : XAMPP / WAMP / Laragon

1. Copiez le dossier dans `htdocs` (ou `www`).
2. Importez `database/gdc.sql` dans phpMyAdmin.
3. Si votre MySQL a un mot de passe, copiez `config/config.local.example.php` en `config/config.local.php` et renseignez-le.
4. Ouvrez <http://localhost/gestion-competences/>.

### Option 3 : Docker

```powershell
docker compose up -d
```

Site : <http://localhost:8090>. phpMyAdmin : <http://localhost:8091> (root / root).

## Comptes de démonstration

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur du cabinet | `admin@gdc.local` | `admin123` |
| Chargée de recrutement | `recruteur@gdc.local` | `demo1234` |
| Entreprise validée, avec abonnement | `rh@techivoire.exemple` | `demo1234` |
| Entreprise validée, sans abonnement | `recrutement@banque-lagune.exemple` | `demo1234` |
| Entreprise en attente de validation | `contact@batiplus.exemple` | `demo1234` |
| Candidats | `kouame.yao@exemple.ci`, `aminata.diallo@exemple.sn`, `serge.ahoua@exemple.ci`, `grace.mensah@exemple.gh`, `ibrahim.traore@exemple.bf` | `demo1234` |

Toutes les personnes et entreprises de démonstration sont fictives. Changez ces mots de passe avant toute mise en ligne.

## Calcul du taux d'adéquation

Pour un candidat et une offre :
- **70 %** pour les compétences demandées. Chacune compte à 100 % si le niveau attendu est atteint, au prorata si le niveau est inférieur, 0 si elle est absente.
- **15 %** pour le diplôme minimum (rang du meilleur diplôme du candidat).
- **15 %** pour l'expérience minimum (années cumulées des expériences).

## Structure

```
gestion-competences/
├── public/                 ← seul dossier exposé sur le web
│   ├── index.php           site public + espaces candidat et entreprise
│   ├── admin/index.php     back-office du cabinet
│   ├── assets/             css, js, logo GDC (SVG)
│   └── uploads/            photos des candidats
├── src/
│   ├── bootstrap.php, db.php, helpers.php, auth.php
│   ├── metier.php          score d'adéquation, complétude du CV, correction des tests
│   ├── pages/              contrôleurs (public, candidat, entreprise, messages)
│   ├── admin/              contrôleurs du back-office
│   └── views/              gabarits HTML
├── database/gdc.sql        schéma + données de démonstration
├── lancer.ps1 / arreter.ps1
└── Dockerfile / docker-compose.yml
```

## Correspondance avec les tables d'origine

La version de 2024 nommait les tables `GDCTB01` à `GDCTB72`. Les tables reconstruites portent des noms explicites :

| Origine | Table | Origine | Table |
|---|---|---|---|
| GDCTB01 | `pays` | GDCTB33 | `question` |
| GDCTB04 | `situation_matrimoniale` | GDCTB36 | `type_test` |
| GDCTB05 / 15 | `loisir` | GDCTB40 | `secteur` |
| GDCTB06 | `competence` | GDCTB41 | `entreprise` |
| GDCTB07 | `candidat` | GDCTB51 | `appel_offre` |
| GDCTB09 | `ville` | GDCTB56 | `reponse` |
| GDCTB10 | `diplome` | GDCTB60 | `niveau_maitrise` |
| GDCTB11 | `type_contrat` | GDCTB61 | `statut_juridique` |
| GDCTB14 | `genre` | GDCTB64 | `reponse_candidat` |
| GDCTB16 | `candidat_competence` | GDCTB65 | `passage_test` |
| GDCTB17 | `cursus` | GDCTB66 | `secteur_test` |
| GDCTB18 | `experience` | GDCTB69 | `candidature` |
| GDCTB19 / 25 / 68 | `utilisateur` | GDCTB70 | `appel_offre_competence` |
| GDCTB27 | `historique` | GDCTB72 | `message` |

Le module de comptabilité et de facturation du cabinet (GDCTB42 à GDCTB50) n'a pas été repris dans cette version.

## Sécurité

- Requêtes préparées partout. Mots de passe hachés (`password_hash`), alors que l'original les stockait en clair.
- Jeton CSRF sur tous les formulaires, échappement de tout l'affichage (XSS).
- Photos contrôlées sur leur type réel, avec un nom aléatoire ; aucun script n'est exécutable dans `uploads/`.
- Chaque utilisateur n'accède qu'à ses propres données : une entreprise ne voit que ses offres et ses candidats, un candidat que ses candidatures et ses tests.
