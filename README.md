# Wallet System API

Simple Wallet API built with Laravel for technical assessment.

## Features

- **Transactional Integrity**: Uses `DB::transaction` and `lockForUpdate` to prevent race conditions during balance updates.
- **Audit Logging**: Dedicated daily logging channel (`storage/logs/wallet.log`) for all financial movements.
- **Standardized Responses**: Unified JSON response format via `ApiResponser` trait.
- **Service Layer Architecture**: Clean separation of concerns between Controllers and Business Logic.

## Installation

1. **Clone the repository**
2. **Install dependencies**:
    ```bash
    composer install
    ```
3. **Setup environment**:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
4. **Configure Database**: Update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.
5. **Run Migrations & Seeders**:
    ```bash
    php artisan migrate --seed
    ```

## Test Users (Seeded)

- **User 1**: ID `1` (user1@example.com)
- **User 2**: ID `2` (user2@example.com)

## Documentation & Testing

- **API Documentation**: Detailed request and response examples are available in the **Postman Collection** located in the `docs/` folder.
- **Database Architecture**: The ERD (Entity Relationship Diagram) can also be found in the `docs/` folder.

## Logging

Logs are stored daily in `storage/logs/wallet-YYYY-MM-DD.log`. Each entry includes:

- Transaction Type (Deposit/Withdraw)
- Transaction ID
- User ID
- Amount & Balances (Before/After)
- IP Address & User Agent
