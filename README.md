# HopeForward — Nonprofit Website
## Full-Stack PHP + MySQL Project

---

## Folder Structure

```
nonprofit/
├── index.php               ← Home page
├── about.php               ← About Us page
├── impact.php              ← Our Impact page
├── support.php             ← Donate / Support page
│
├── config/
│   └── db.php              ← Database connection (PDO)
│
├── includes/
│   ├── header.php          ← Shared navbar & <head>
│   └── footer.php          ← Shared footer & scripts
│
├── api/
│   └── submit_donation.php ← AJAX donation form handler
│
├── assets/
│   ├── css/
│   │   └── style.css       ← Full custom design system
│   ├── js/
│   │   └── main.js         ← Counters, scroll reveal, AJAX
│   └── images/             ← Place your images here (see below)
│
└── database/
    └── schema.sql          ← Run this first to create all tables
```

---

## Setup Instructions

### Step 1 — Set Up the Database

1. Open **phpMyAdmin** (via XAMPP at `http://localhost/phpmyadmin`)
2. Click **Import** → choose `database/schema.sql` → click **Go**
3. This creates the `hopeforward_db` database with all tables and seed data.

### Step 2 — Configure the Database Connection

Open `config/db.php` and update:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'hopeforward_db');
define('DB_USER', 'root');       // Your MySQL username
define('DB_PASS', '');           // Your MySQL password (blank for XAMPP default)
```

### Step 3 — Place Project in XAMPP

Copy the `nonprofit/` folder to:
```
C:\xampp\htdocs\nonprofit\
```

### Step 4 — Add Images (optional but recommended)

Place images in `assets/images/`. Suggested filenames:
- `hero.jpg` — Hero section background
- `about.jpg` — About page photo
- `campaign1.jpg` through `campaign5.jpg` — Campaign covers
- `report1.jpg`, `report2.jpg`, `report3.jpg` — Mission report images
- `team1.jpg` through `team4.jpg` — Team/volunteer photos

The site works without images (graceful fallback), but looks better with them.
Use free images from [unsplash.com](https://unsplash.com) (search: "volunteer", "food aid", "water pump").

### Step 5 — Run the Project

Open your browser and go to:
```
http://localhost/nonprofit/
```

---

## Pages & Features

| Page | File | Key Features |
|------|------|-------------|
| Home | `index.php` | Hero, campaigns from DB, animated stats, how-to-donate |
| About | `about.php` | Story, mission/vision, timeline, core values, contact |
| Impact | `impact.php` | All campaigns (filterable), impact reports, testimonials |
| Support | `support.php` | Bank details, Easypaisa, AJAX donation form |

---

## Security Features

- All SQL queries use **PDO prepared statements** (SQL injection prevention)
- All user inputs are **validated server-side** (PHP) AND client-side (JS)
- Inputs are **sanitized** with `htmlspecialchars()` / `trim()`
- HTTP method validation on the API endpoint
- Error messages do not expose database details

---

## Database Tables

### `donations`
| Column | Type | Description |
|--------|------|-------------|
| id | INT (PK) | Auto-increment |
| donor_name | VARCHAR(150) | Required |
| phone | VARCHAR(30) | Required |
| email | VARCHAR(200) | Optional |
| amount | DECIMAL(12,2) | Min ₨100 |
| message | TEXT | Optional |
| donation_date | TIMESTAMP | Auto-set |

### `campaigns`
| Column | Type | Description |
|--------|------|-------------|
| id | INT (PK) | Auto-increment |
| title | VARCHAR(255) | Campaign name |
| description | TEXT | Full description |
| goal_amount | DECIMAL | Fundraising target |
| amount_collected | DECIMAL | Amount raised so far |
| people_helped | INT | Beneficiary count |
| status | ENUM | active / completed / paused |

### `impact_reports`
| Column | Type | Description |
|--------|------|-------------|
| id | INT (PK) | Auto-increment |
| campaign_id | INT (FK) | Links to campaigns |
| report_title | VARCHAR(255) | Report heading |
| report_description | TEXT | Detailed report |
| image_path | VARCHAR(300) | Relative path to image |
| created_at | TIMESTAMP | Auto-set |

---

## Future AI Integration (Architecture Notes)

The database is designed with future AI features in mind:
- Clean normalized schema → easy for AI to query
- `donations`, `campaigns`, `impact_reports` provide rich structured data
- Future AI chatbot can answer questions like:
  - "How much has been raised this month?"
  - "Which campaign helped the most people?"
  - "What is the current status of the Water Initiative?"
- Add a `POST /api/ai_query.php` endpoint to connect to an LLM API
- The `getDB()` function returns a singleton PDO instance — reusable in all future scripts

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Frontend | HTML5, Bootstrap 5.3, Custom CSS |
| Typography | Playfair Display + DM Sans (Google Fonts) |
| Icons | Bootstrap Icons 1.11 |
| Interactivity | Vanilla JavaScript (ES6+) |
| Backend | PHP 8+ |
| Database | MySQL 5.7+ / MariaDB |
| DB Interface | PDO with prepared statements |

---

## Customization

- **Organization name/details** → Edit `includes/header.php`, `includes/footer.php`, `about.php`
- **Bank details** → Edit `support.php` (the `.bank-card` sections)
- **Colors** → Edit CSS variables at the top of `assets/css/style.css`
- **Campaigns/data** → Update via phpMyAdmin or add an admin panel later
