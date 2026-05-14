# MarketPulse: Real-Time Data Engine

MarketPulse is a high-performance **ETL (Extract, Transform, Load) pipeline** built with **Laravel**. It automates the collection of live prices for Gold, Silver, and Cryptocurrencies, ensuring data integrity for high-accuracy financial tracking.

## 🛠️ Tech Stack

- **Framework:** Laravel (PHP 8.x)
- **Scraping:** Goutte (Symfony BrowserKit/DomCrawler)
- **Database:** MySQL (Optimized Relational Schema)
- **Security:** Laravel Sanctum (Token-based Authentication)
- **Automation:** Task Scheduling & Cron Jobs

## 🚀 Core Features

- **Automated Scraping:** Periodically pulls dynamic data from financial sources using Goutte.
- **Data Normalization:** A custom ETL layer utilizing **Carbon** to standardize multi-year datasets.
- **RESTful API:** Provides high-speed data delivery to mobile (Flutter) and web clients.
- **Validation Logic:** Intelligent error handling for requests exceeding data limits.

## 🏗️ Architecture

The system follows the **MVC Pattern**, separating the scraping logic from the API delivery layer to ensure scalability and maintainability.

## 📥 Installation

1. `git clone https://github.com/youssef-tarek24/marketpulse-real-time-data-engine.git`
2. `composer install`
3. `cp .env.example .env && php artisan key:generate`
4. `php artisan migrate`
