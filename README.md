# SHD CONNECT

SHD CONNECT is a Laravel 13 humanitarian operations MVP for household, beneficiary, displacement, emergency reporting, and intervention management.

## Run locally

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

The development database is SQLite. Do not run `migrate:fresh`, `migrate:refresh`, or `migrate:reset` against data that must be preserved.

## Demo accounts

After `php artisan db:seed`, use:

| Role | Email | Demo password |
|---|---|---|
| Population | population@demo.shd | demo-shd-2026 |
| Field agent | agent@demo.shd | demo-shd-2026 |
| Coordinator | coordinator@demo.shd | demo-shd-2026 |
| Supervisor | supervisor@demo.shd | demo-shd-2026 |
| System admin | admin@demo.shd | demo-shd-2026 |
| Analyst | analyst@demo.shd | demo-shd-2026 |
| Auditor | auditor@demo.shd | demo-shd-2026 |
| Organization admin | org.admin@demo.shd | demo-shd-2026 |

These accounts contain explicitly fictional demonstration data only.

## Core architecture

- `User`: authentication account and global role.
- `Household`: humanitarian household record with a server-generated `SHD-YYYY-NNNNNN` reference.
- `Beneficiary`: individual household member, optionally linked to a user and with a private uploaded photo.
- `Displacement`: household movement and updated current location.
- `EmergencyReport`: submitted need or emergency.
- `Intervention`: coordinated response assigned to a field agent.

Controllers use Form validation, Eloquent relationships, and Laravel Policies. Public registration never accepts or stores a role from the browser. Sensitive household and beneficiary views are restricted to the responsible user or authorized operational staff.

## Main routes

`/dashboard`, `/dashboard/households`, `/dashboard/beneficiaries`, `/dashboard/displacements`, `/dashboard/emergency-reports`, and `/dashboard/interventions`.

## Extended SaaS modules

- `/dashboard/organizations`: organization registry and membership foundation.
- `/dashboard/needs`: declared, evaluated and verified needs, plus consent records.
- `/dashboard/referrals`: explicit organization-to-organization referrals.
- `/dashboard/resources`: stock, entries, exits, transfers and distributions.
- `/dashboard/map`: aggregated demonstration-only territorial view.
- `/dashboard/audit`: sensitive action audit trail.
- `/dashboard/reports`: period, zone and category reports.

Full interoperability, SMS/USSD, Flutter, production PostGIS, legal contracts and real organization
isolation require partner validation and deployment configuration. These modules must not be
presented as production integrations.

## Verification

```powershell
php artisan migrate:status
php artisan route:list
php artisan view:cache
php artisan test
npm run build
```
