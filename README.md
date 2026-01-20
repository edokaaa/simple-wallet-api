# Wallet & Payment API (Laravel)

A simple but robust **Wallet & Payment API** built with **Laravel**, implementing wallet management, transfers, transaction ledger integrity, and concurrency-safe balance handling.


---

## 🚀 Features

### Wallet Management
- Create a wallet (one per user)
- View wallet balance and transaction summary
- Fund wallet (credit)
- Withdraw from wallet (debit)
- Delete wallet (only when balance is zero)

### Transfers
- Transfer funds between wallets
- Prevent self-transfers
- Enforce sufficient balance
- Atomic debit + credit using database transactions
- View transfer details by reference
- View all transfers for a wallet

### Ledger & Integrity
- Transaction ledger (credit / debit)
- Double-entry accounting for transfers
- Row locking to prevent race conditions
- Prevention of negative balances
- Ledger-derived balance for audit consistency

### Security
- Token-based middleware protection
- Input validation using Form Requests
- Custom domain exceptions
- Decimal-safe monetary storage (`decimal(15,2)`)

---

## 🛠 Tech Stack

- PHP 8.1+
- Laravel 12
- MySQL / PostgreSQL
- Eloquent ORM
- RESTful JSON APIs


---

## ⚙️ Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/edokaaa/simple-wallet-api.git

cd wallet-payment-api
```


### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Configuration

Copy the example environment file:

```bash
cp .env.example .env
```

Update .env with your database credentials:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wallet_api
DB_USERNAME=root
DB_PASSWORD=

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5 Run Migrations
```bash
php artisan migrate
```

### 6. Seed Test Data
```bash
php artisan db:seed
```

This will create:

3 test users

Wallets with random balances

Sample transactions

### 7. Start the Server
```bash
php artisan serve
```

The API will be available at:

http://127.0.0.1:8000

## API Authentication

All routes are protected by a custom token middleware.

Required Header
token: VG@123


If the token is missing or invalid, the API will return:
```json
{
  "message": "Unauthorized"
}
```
## API Routes
Wallet Routes
- POST    /api/wallet
- GET     /api/wallet/summary/{userId}
- POST    /api/wallet/fund
- POST    /api/wallet/withdraw
- DELETE  /api/wallet/{walletId}

Transfer Routes
- POST    /api/transfer
- GET     /api/transfer/{reference}
- GET     /api/wallet/{walletId}/transfers

User Routes
- Get     /api/users
- Get     /api/users/{userId}

## Postman Collection

Here is the link to the API postman documentation [https://documenter.getpostman.com/view/41983016/2sBXViiAzL]
