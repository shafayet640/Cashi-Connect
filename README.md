
Cashiconnect

1. **Farmer**
* Check project status and recent activity from the dashboard
* Start new farming projects and post progress updates
* Log harvest details along with estimated revenue
* Accept or reject hiring requests sent by landowners


2. **Investor**
* Browse and search projects with live AJAX search
* Open project details and follow farmer updates
* Invest in active farming projects
* Keep track of personal investments and returns


3. **Landowner**
* Add, edit, and manage land listings
* Browse farmers and send them hiring requests
* Track the status of sent hiring requests


4. **Admin**
* View an overview of the platform from the admin dashboard
* Verify farmer accounts
* Manage user accounts and farming projects
* Finalize profit sharing for completed projects
* Check and handle platform reports



## How Profit Sharing Works

Once a project is marked completed, has at least one harvest logged, and makes a profit (`Total Harvest Revenue - Required Budget`), the payout is calculated automatically via `_profit-distribution-helper.php`:

* **60%** goes to the investors (split based on their share)
* **39.5%** goes to the farmer
* **0.5%** stays as the platform fee

## Tech Stack

* **Backend:** PHP (MVC layout, `mysqli` with prepared statements)
* **Database:** MySQL / MariaDB (`utf8mb4`)
* **Frontend:** HTML, CSS, JavaScript (AJAX for live search)
* **Local Server:** XAMPP, WAMP, or Laragon (Apache + MySQL)

## Project Structure

cashiconnect/
├── admin/                  # Admin dashboard, verification, management & shareout pages
├── ajax/                   # AJAX endpoint (search-projects.php)
├── controllers/            # MVC controllers (Auth, Admin, Farmer, Investor, Landowner, Project)
├── core/                   # Auth, Cookie, and Database singleton helper classes
├── farmer/                 # Farmer dashboard, project creation, updates, harvests & requests
├── investor/               # Investor dashboard, projects, investment & portfolio pages
├── landowner/              # Landowner dashboard, land management & farmer hiring pages
├── models/                 # MVC models for users, profiles, projects, investments & admin
├── views/                  # Shared and role-specific view templates
├── _profit-distribution-helper.php
├── chasiConnect.sql        # Database schema and seed data
├── db.php                  # Database connection script
├── home.php                # Landing page
├── login.php               # User login
├── logout.php              # Session logout
├── registration.php        # User registration
├── style.css               # Global stylesheet
├── banner.jpg              # Landing page banner
└── logo.png                # Project logo
