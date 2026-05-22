# 🐳 Laravel 12 + Docker + MySQL

Dự án Laravel 12 chạy trên Docker với Nginx và MySQL 8.

## 📁 Cấu trúc thư mục

```
laravel-docker/
├── docker/
│   ├── nginx/
│   │   └── default.conf      # Cấu hình Nginx
│   └── php/
│       ├── Dockerfile         # PHP 8.3-FPM image
│       └── php.ini            # PHP config
├── src/                       # ← Code Laravel nằm ở đây
├── docker-compose.yml
├── .env
├── setup.bat                  # Script cài tự động (Windows)
└── README.md
```

## 🚀 Cài đặt lần đầu

### Bước 1: Clone / tải project về

Đặt thư mục `laravel-docker` ở bất kỳ đâu trên máy.

### Bước 2: Tạo thư mục src

```bash
mkdir src
```

### Bước 3: Build và khởi động Docker

```bash
docker-compose up -d --build
```

### Bước 4: Cài Laravel 12

```bash
docker-compose exec app composer create-project laravel/laravel . "^12.0" --prefer-dist
```

### Bước 5: Cấu hình Laravel

```bash
# Copy file .env từ thư mục gốc vào src
docker-compose exec app cp .env.example .env

# Sửa .env trong src/ với thông tin DB:
# DB_HOST=db
# DB_DATABASE=laravel
# DB_USERNAME=laravel
# DB_PASSWORD=secret

# Generate app key
docker-compose exec app php artisan key:generate

# Chạy migration
docker-compose exec app php artisan migrate
```

> 💡 Hoặc chạy **`setup.bat`** để tự động làm tất cả các bước trên!

---

## 🌐 Truy cập

| Dịch vụ | URL |
|---------|-----|
| Laravel App | http://localhost:8080 |
| phpMyAdmin | http://localhost:8081 |
| MySQL | localhost:3306 |

**Thông tin đăng nhập phpMyAdmin:**
- Username: `laravel`
- Password: `secret`
- (hoặc root / `rootpassword`)

---

## 🛠️ Lệnh thường dùng

```bash
# Khởi động
docker-compose up -d

# Dừng lại
docker-compose down

# Xem logs
docker-compose logs -f

# Vào trong container app
docker-compose exec app bash

# Chạy artisan
docker-compose exec app php artisan <command>

# Chạy composer
docker-compose exec app composer <command>

# Chạy migration
docker-compose exec app php artisan migrate

# Tạo controller
docker-compose exec app php artisan make:controller TenController
```

---

## 🔧 Thông tin kết nối MySQL

| Thông số | Giá trị |
|---------|---------|
| Host | `db` (từ trong container) / `localhost` (từ máy host) |
| Port | `3306` |
| Database | `laravel` |
| Username | `laravel` |
| Password | `secret` |
| Root Password | `rootpassword` |

---

## ⚙️ Queue Worker & Scheduler

### Queue Worker (chạy job ngầm)

Container `queue` tự động chạy `php artisan queue:work` khi Docker khởi động.

**Tạo và dispatch một job:**
```bash
# Tạo job mới
docker-compose exec app php artisan make:job TenJob

# Dispatch job trong code Laravel
TenJob::dispatch($data);
TenJob::dispatch($data)->delay(now()->addMinutes(5)); // trì hoãn 5 phút
```

**Xem trạng thái queue:**
```bash
# Xem các job failed
docker-compose exec app php artisan queue:failed

# Retry job bị lỗi
docker-compose exec app php artisan queue:retry all

# Xoá tất cả failed jobs
docker-compose exec app php artisan queue:flush

# Xem log queue worker
docker-compose logs -f queue
```

---

### Scheduler (chạy định kỳ như cron)

Container `scheduler` chạy `php artisan schedule:run` mỗi 60 giây.

**Đăng ký lịch trong `routes/console.php` (Laravel 12):**
```php
use Illuminate\Support\Facades\Schedule;

// Chạy mỗi phút
Schedule::command('inspire')->everyMinute();

// Chạy mỗi ngày lúc 8 giờ sáng
Schedule::command('report:daily')->dailyAt('08:00');

// Chạy mỗi giờ
Schedule::command('cache:clear')->hourly();

// Chạy thứ 2 hàng tuần
Schedule::command('backup:run')->weekly()->mondays()->at('02:00');

// Chạy closure tùy ý
Schedule::call(function () {
    // code của bạn
})->everyFiveMinutes();
```

**Kiểm tra scheduler:**
```bash
# Xem tất cả scheduled tasks
docker-compose exec app php artisan schedule:list

# Xem log scheduler
docker-compose logs -f scheduler
```

---

## 📦 Redis

Redis được dùng làm queue driver và cache, truy cập tại `localhost:6379`.

```bash
# Vào Redis CLI
docker-compose exec redis redis-cli

# Xem tất cả keys
docker-compose exec redis redis-cli KEYS "*"
```

---



**Lỗi "port 8080 already in use":**
Đổi port trong `docker-compose.yml`:
```yaml
nginx:
  ports:
    - "9090:80"  # đổi 8080 thành port khác
```

**Lỗi permission trên file storage:**
```bash
docker-compose exec app chmod -R 775 storage bootstrap/cache
docker-compose exec app chown -R www:www storage bootstrap/cache
```

**Muốn xoá toàn bộ data DB và làm lại:**
```bash
docker-compose down -v
docker-compose up -d
```
