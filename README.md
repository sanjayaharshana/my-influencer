# MyInfluence

A Laravel platform for connecting **customers** with **influencers** in Sri Lanka. Customers can explore influencer profiles, message creators, receive quotations, and pay invoices online. Influencers manage their profile, chat with clients, and send package or custom quotations.

**Repository:** [github.com/sanjayaharshana/my-influencer](https://github.com/sanjayaharshana/my-influencer)

---

## Features

| Area | Description |
|------|-------------|
| **Authentication** | Register as `customer` or `influencer` (Spatie roles) |
| **Explore** | Customers browse and filter influencer profiles |
| **Messaging** | Full-width inbox and chat (text + voice messages) |
| **Quotations** | Influencers send package or custom quotations with invoice links |
| **Payments** | PayHere checkout + optional bank transfer confirmation |
| **Notifications** | In-app notification drawer in the user panel |
| **Tasks** | Task management module (portal) |

---

## Tech stack

- **PHP** 8.3+
- **Laravel** 13
- **MySQL / SQLite** (SQLite by default for local dev)
- **Vite** + Tailwind CSS 4
- **[nwidart/laravel-modules](https://github.com/nWidart/laravel-modules)** — modular architecture
- **[spatie/laravel-permission](https://github.com/spatie/laravel-permission)** — roles & permissions
- **[PayHere](https://www.payhere.lk/)** — payment gateway (Sri Lanka)

---

## Modules

| Module | Alias | Purpose |
|--------|-------|---------|
| `Modules/Core` | core | Shared module scaffolding |
| `Modules/Message` | message | Conversations, messages, voice, quotations |
| `Modules/Payment` | payment | PayHere integration, payment history, bank transfer |
| `Modules/Notification` | notification | In-app notifications |
| `Modules/Tasks` | tasks | Tasks |

Enable or disable modules in `modules_statuses.json`.

---

## Requirements

- PHP **8.3+** with extensions: `ctype`, `curl`, `dom`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`
- **Composer** 2.x
- **Node.js** 18+ and **npm**
- Database: **SQLite** (default) or **MySQL** / **MariaDB**
- For PayHere webhooks in local dev: a public URL (e.g. [ngrok](https://ngrok.com/)) pointing to your app

---

## Installation

### 1. Clone the repository

```bash
git clone git@github.com:sanjayaharshana/my-influencer.git
cd my-influencer
```

HTTPS:

```bash
git clone https://github.com/sanjayaharshana/my-influencer.git
cd my-influencer
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` for your environment. Minimum settings:

```env
APP_NAME=MyInfluence
APP_URL=http://localhost:8000

# SQLite (default — file created automatically on migrate)
DB_CONNECTION=sqlite

# Or MySQL
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=myinfluence
# DB_USERNAME=root
# DB_PASSWORD=
```

### 4. Database

**SQLite** (recommended for first run):

```bash
touch database/database.sqlite
php artisan migrate
php artisan db:seed
```

**MySQL:** create the database, set `DB_*` in `.env`, then:

```bash
php artisan migrate
php artisan db:seed
```

The seeder loads banks and creates a sample user (`test@example.com` — check `database/seeders/DatabaseSeeder.php` for the default password from the factory).

### 5. Storage link (profile photos, uploads)

```bash
php artisan storage:link
```

### 6. Frontend assets

```bash
npm install
npm run build
```

For development with hot reload:

```bash
npm run dev
```

### 7. Run the application

**Option A — one command (server, queue, logs, Vite):**

```bash
composer dev
```

**Option B — manual:**

```bash
php artisan serve
# In another terminal:
php artisan queue:listen
npm run dev
```

Open [http://localhost:8000](http://localhost:8000).

### Quick setup script

Composer includes a setup script that installs dependencies, copies `.env`, generates the key, migrates, and builds assets:

```bash
composer setup
```

---

## PayHere configuration

Online payments use the **Payment** module with a repository pattern (`PaymentGatewayInterface` → `PayHerePaymentGatewayRepository`).

Add to `.env`:

```env
PAYMENT_GATEWAY=payhere
PAYMENT_DEFAULT_CURRENCY=LKR
PAYHERE_MERCHANT_ID=your_merchant_id
PAYHERE_MERCHANT_SECRET=your_merchant_secret
PAYHERE_SANDBOX=true
PAYHERE_USE_JS_SDK=true
```

1. Create a merchant account at [PayHere](https://www.payhere.lk/).
2. Use **sandbox** credentials while `PAYHERE_SANDBOX=true`.
3. In the PayHere merchant dashboard, set the **notify URL** to:

   ```
   https://your-domain.com/portal/payments/payhere/notify
   ```

4. For local testing, expose your app with ngrok and set `APP_URL` to the public HTTPS URL.

Without PayHere credentials, customers can still confirm **bank transfer** manually on the quotation invoice.

---

## User roles

| Role | Main capabilities |
|------|---------------------|
| **customer** | Explore influencers, messaging, pay quotations |
| **influencer** | Profile wizard, messaging, send quotations |

Roles are chosen at registration and stored via Spatie Permission.

---

## Key routes

| Route | Description |
|-------|-------------|
| `/` | Marketing home |
| `/login`, `/register` | Authentication |
| `/portal` | User dashboard |
| `/portal/explore-influencers` | Influencer discovery (customers) |
| `/portal/messages` | Message inbox |
| `/portal/quotations/{uuid}` | Quotation invoice |
| `/portal/payments` | Payment history |
| `/portal/influencer-profile` | Influencer profile editor |

Module routes are registered under `Modules/*/routes/web.php`.

---

## Development

```bash
# Code style
./vendor/bin/pint

# Tests
composer test
# or
php artisan test
```

### Module commands

```bash
# List modules
php artisan module:list

# Run migrations for all modules (included in artisan migrate)
php artisan migrate
```

---

## Project structure (high level)

```
app/                    # Core app (auth, explore, influencer profile)
Modules/
  Message/              # Chat, quotations, voice
  Payment/              # PayHere, payments table, checkout
  Notification/         # In-app notifications
  Tasks/                # Tasks
  Core/
config/
database/migrations/    # App migrations
public/css|js/          # Message, quotation, explore assets
resources/views/        # Layouts, auth, portal, explore
routes/web.php
```

---

## Environment variables reference

| Variable | Description |
|----------|-------------|
| `APP_URL` | Base URL (required for PayHere return/notify URLs) |
| `DB_*` | Database connection |
| `PAYHERE_MERCHANT_ID` | PayHere merchant ID |
| `PAYHERE_MERCHANT_SECRET` | PayHere secret (server-side only) |
| `PAYHERE_SANDBOX` | `true` for sandbox checkout |
| `PAYMENT_DEFAULT_CURRENCY` | Default `LKR` |

See `.env.example` for the full list.

---

## Security notes

- Never commit `.env` or PayHere secrets to Git.
- PayHere `md5sig` is verified on the notify endpoint before marking payments complete.
- The notify route is excluded from CSRF verification (`bootstrap/app.php`).

---

## License

This project is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT).
