# Cabinet d'Urologie — Dr Mohamed Zannoud

A bilingual (French / Arabic) web application and appointment booking platform built for **Dr. Mohamed Zannoud**, urologist in Nador, Morocco. Patients can explore clinic services, check real-time available time slots, submit appointment requests, and track their booking status using a unique `ZN-XXXX` code, while the doctor manages requests, schedules, and statistics from a dedicated admin dashboard.

---

## Features

- **Bilingual Interface (`FR` / `AR`)** — Full French and Arabic localization with automatic `LTR` / `RTL` layout switching.
- **Exact Time-Slot Booking** — Dynamic availability fetched via `/appointments/slots` based on clinic opening hours, closed dates, and active bookings with concurrency protection.
- **Appointment Tracking (`ZN-XXXX`)** — Patients receive a unique tracking code upon booking and can check their appointment status online.
- **Admin Dashboard** — Protected doctor portal to view statistics, accept or refuse appointment requests, and manage clinic settings (`booking_enabled`, opening hours, closed dates).
- **Direct Contact Integration** — Click-to-call, WhatsApp integration, and Nador clinic address with directions.
- **Modern Frontend** — Responsive UI built with Vite and Tailwind CSS.

---

## Tech Stack

- **Backend:** PHP 8.4, Laravel 13
- **Frontend:** Blade, Vite 8, Tailwind CSS, JavaScript
- **Database:** PostgreSQL 16 (production) / SQLite (optional local dev)
- **Server / Deployment:** Nginx, PHP-FPM, Docker (EthioDeploy)

---

## Local Setup

1. **Clone the repository**
   ```bash
   git clone [https://github.com/baadrfny/Cabinet-Zannoud.git](https://github.com/baadrfny/Cabinet-Zannoud.git)
   cd Cabinet-Zannoud
