# Website Uptime Monitoring System

A scalable Laravel + Vue.js website uptime monitoring system built as a technical assessment project.

---

# Features

## Monitoring System

- Monitor website availability every 15 minutes
- Detect website downtime and HTTP failures
- 10-second request timeout handling
- Store monitoring history
- Store latest website status
- Scalable asynchronous monitoring architecture

## Alert System

- Send email alerts when website goes down
- Prevent duplicate/spam alerts using UP → DOWN transition logic
- Store alert history
- Queue-based email processing

## Frontend

- Vue.js Single Page Application (SPA)
- Client email dropdown
- Dynamic website listing
- Confirmation dialog before opening website
- Open websites in new browser tab

## Scalability Features

- Redis queue integration
- Chunked website processing
- Asynchronous job architecture
- Failed job handling
- Scheduler-based automation

---

# Tech Stack

## Backend

- PHP 8.5
- Laravel
- MySQL

## Frontend

- Vue.js 3
- Axios
- Vite

## Infrastructure

- Redis
- Laravel Queues
- Laravel Scheduler

---

# Architecture

Laravel Scheduler
↓
DispatchMonitoringJob
↓
Redis Queue
↓
CheckWebsiteJob
↓
WebsiteMonitorService
↓
WebsiteChecks History
↓
SendWebsiteDownAlertJob
↓
Email Notifications

---

# Database Tables

| Table | Purpose |
|---|---|
| clients | Store client information |
| websites | Store monitored websites and latest status |
| website_checks | Store monitoring history |
| alerts | Store email alert history |
| failed_jobs | Store failed queue jobs |

---

# Installation

## Clone Repository

```bash
git clone <repository-url>
cd uptime-monitor
```

## Install PHP Dependencies

```bash
composer install
```

## Install Frontend Dependencies

```bash
npm install
npm install vue@3 axios
npm install @vitejs/plugin-vue --save-dev
```

---

# Environment Setup

Copy `.env.example`:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Update database configuration inside `.env`.

---

# Queue Configuration

Update `.env`:

```env
QUEUE_CONNECTION=redis
REDIS_CLIENT=predis
MAIL_MAILER=log
```

Install Redis PHP client:

```bash
composer require predis/predis
```

---

# Database Setup

Run migrations:

```bash
php artisan migrate
```

Seed demo data:

```bash
php artisan db:seed
```

---

# Running Application

## Start Laravel Server

```bash
php artisan serve
```

## Start Queue Worker

```bash
php artisan queue:work
```

## Start Scheduler (Local Development)

```bash
php artisan schedule:work
```

## Start Frontend

```bash
npm run dev
```

---

# Production Scheduler Setup

Add cron entry:

```cron
* * * * * php /path-to-project/artisan schedule:run >> /dev/null 2>&1
```

---

# Running Tests

```bash
php artisan test
```

---

# API Endpoints

## Get Clients

```http
GET /api/clients
```

## Get Client Websites

```http
GET /api/clients/{client}/websites
```

---

# Monitoring Flow

1. Laravel Scheduler triggers monitoring every 15 minutes
2. `DispatchMonitoringJob` dispatches jobs for active websites
3. Each website is processed asynchronously via Redis queue
4. `WebsiteMonitorService` performs website health check
5. Monitoring results stored in `website_checks`
6. Latest website status updated in `websites`
7. If website transitions from UP → DOWN:
   - Alert email is queued
   - Alert history is stored

---

# Testing

Implemented tests include:

- API feature tests
- Website monitoring service tests
- Database interaction validation
- HTTP response mocking

---

# Future Improvements

- Uptime percentage reporting
- Dashboard analytics
- Retry policies
- Multi-channel notifications
- Website recovery notifications
- User authentication
- Real-time monitoring dashboard
