# ThriveCart PHP Assessment

This project is a simple shopping basket implementation in **PHP 8.1**.  
It demonstrates clean OOP design, offers handling, delivery rules, and unit testing with PHPUnit.

---

## 📂 Project Structure
```
src/          # Main application code
tests/        # PHPUnit tests
composer.json # Composer dependencies
phpunit.xml   # PHPUnit configuration
Dockerfile    # (Optional) containerized setup
```

---

## 🚀 Getting Started

### 1. Clone the repository
```bash
git clone git@github.com:tayyab313/thriveCart-php-assessment.git
cd thrivecart-php-assessment
```

### 2. Install dependencies
```bash
composer install
```

This will create the `/vendor` folder with PHPUnit and autoloading.

---

## 🧪 Running Tests

### Run PHPUnit:
```bash
./vendor/bin/phpunit
```

Expected output:
```
....                                                                4 / 4 (100%)

OK (4 tests, 4 assertions)
```

---

## 🐳 Running with Docker (Optional)
If you prefer to use Docker:

```bash
docker build -t thrivecart-php .
docker run --rm -it thrivecart-php ./vendor/bin/phpunit
```

---

## 🛠 Tech Stack
- PHP 8.1
- Composer
- PHPUnit 10
- (Optional) Docker
- PHPStan (static analysis, optional)

---

## ✅ Features
- Product catalogue
- Basket with item adding
- Buy One Get One Half Price offer (on Red Widget)
- Delivery charge rules:
  - Subtotal < 50.00 → £4.95
  - Subtotal < 90.00 → £2.95
  - Subtotal ≥ 90.00 → Free delivery

---

## 👨‍💻 Author
- Muhammad Tayyab khan