# Backend Deployment Guide

This guide provides step-by-step instructions for deploying the Ofijan backend API server.

## Prerequisites

- PHP 8.1 or higher
- MySQL 5.7+ or PostgreSQL 12+
- Redis (for caching and queues)
- Composer
- Web server (Apache/Nginx)

## Quick Start

### 1. Clone and Install Dependencies

```bash
cd /path/to/project
composer install --no-dev --optimize-autoloader
```

### 2. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` file with your production settings:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ofijan
DB_USERNAME=your_db_user
DB_PASSWORD=your_secure_password
```

### 3. Database Setup

```bash
php artisan migrate --force
php artisan db:seed --force
```

### 4. Start the Server

Using PHP's built-in server (development only):
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Using Laravel Octane (production):
```bash
php artisan octane:start --server=swoole --host=0.0.0.0 --port=8000
```

## Verification

After starting the server, run the verification script:

**Windows (PowerShell):**
```powershell
.\verify-backend.ps1 -BaseUrl "http://localhost:8000"
```

**Linux/macOS (Bash):**
```bash
chmod +x verify-backend.sh
./verify-backend.sh
```

Or manually test the health endpoint:
```bash
curl http://localhost:8000/api/health
```

Expected response:
```json
{
  "status": "ok",
  "timestamp": "2024-01-01T00:00:00.000000Z",
  "response_time_ms": 45.23,
  "database": {
    "connected": true,
    "connection": "mysql"
  },
  "services": {
    "api": "running",
    "database": "connected"
  }
}
```

## Production Deployment

### Using Nginx

Create `/etc/nginx/sites-available/ofijan`:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/ofijan/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable the site:
```bash
sudo ln -s /etc/nginx/sites-available/ofijan /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### Using Supervisor for Queue Workers

Create `/etc/supervisor/conf.d/ofijan-worker.conf`:

```ini
[program:ofijan-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/ofijan/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/ofijan/storage/logs/worker.log
stopwaitsecs=3600
```

Start supervisor:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start ofijan-worker:*
```

## Health Monitoring

### Automated Health Checks

Add to crontab for automated health monitoring:

```bash
* * * * * cd /var/www/ofijan && php artisan health:check >> /dev/null 2>&1
```

### Log Monitoring

Monitor for errors:

```bash
tail -f /var/www/ofijan/storage/logs/laravel.log | grep "ERROR\|CRITICAL"
```

## Troubleshooting

### 502 Bad Gateway

1. Check if PHP-FPM is running:
   ```bash
   sudo systemctl status php8.1-fpm
   ```

2. Check Nginx error logs:
   ```bash
   sudo tail -f /var/log/nginx/error.log
   ```

### Database Connection Errors

1. Verify database credentials in `.env`
2. Check database server is running:
   ```bash
   sudo systemctl status mysql
   ```
3. Test connection:
   ```bash
   php artisan tinker
   >>> DB::connection()->getPdo();
   ```

### 500 Internal Server Error

1. Check Laravel logs:
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. Verify file permissions:
   ```bash
   sudo chown -R www-data:www-data /var/www/ofijan
   sudo chmod -R 755 /var/www/ofijan/storage
   sudo chmod -R 755 /var/www/ofijan/bootstrap/cache
   ```

3. Clear caches:
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   ```

## API Endpoints Reference

### Public Endpoints (No Authentication)
- `GET /api/health` - Health check
- `GET /api/exam-categories` - List exam categories
- `GET /api/exams` - List exams
- `POST /api/register` - User registration
- `POST /api/login` - User login

### Protected Endpoints (Authentication Required)
- `GET /api/admin/dashboard` - Admin dashboard
- `GET /api/admin/stats` - Admin statistics
- `GET /api/users` - List users
- `GET /api/admin/payments` - List payments
- `GET /api/admin/subscriptions` - List subscriptions

## Security Considerations

1. **Always use HTTPS in production**
2. **Keep `.env` file secure** - never commit it to version control
3. **Regularly update dependencies**:
   ```bash
   composer update
   ```
4. **Enable rate limiting** (already configured)
5. **Set up firewall rules** to restrict access to admin endpoints
6. **Use strong passwords** for database and admin accounts
7. **Enable 2FA** for admin accounts

## Support

For issues and questions:
- Check logs in `storage/logs/`
- Run verification script: `./verify-backend.sh`
- Review API documentation in `API_DOCUMENTATION.md`
