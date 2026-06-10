# Application de gestion des rendez-vous medicaux

Application Laravel pour gerer les patients, medecins, services et rendez-vous d'un cabinet medical.

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

L'application sera disponible sur `http://127.0.0.1:8000`.

## Identifiants par defaut

- Medecin/admin : `admin@cabinet.test` / `password`
- Patient : `patient@cabinet.test` / `password`

## Fonctionnalites

- Authentification login/register.
- CRUD des rendez-vous avec ajout rapide et confirmation d'annulation en modales.
- Recherche asynchrone Axios sur les rendez-vous.
- Interface bilingue francais/anglais.
- Email de confirmation envoye via le mailer configure. Par defaut, `MAIL_MAILER=log`.
- Seeders et factories : au moins 10 utilisateurs, 5 services et 20 rendez-vous.

## API REST

### Lister les rendez-vous

```http
GET /api/appointments
```

Retourne la liste JSON des rendez-vous avec patient, medecin et service.

### Creer un rendez-vous

```http
POST /api/appointments
Content-Type: application/json
```

Corps attendu :

```json
{
  "patient_id": 1,
  "doctor_id": 2,
  "service_id": 1,
  "scheduled_at": "2026-06-01 10:30:00",
  "status": "pending",
  "notes": "Premiere consultation"
}
```

`status` est optionnel et accepte `pending`, `confirmed` ou `cancelled`.
