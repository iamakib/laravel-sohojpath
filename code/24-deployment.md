# অধ্যায় ২৪: ডিপ্লয়মেন্ট

বই "লারাভেল সহজপাঠ"-এর অধ্যায় ২৪-এর সব কোড, বইয়ের ক্রমে।

### ১.

```bash
$ cd /var/www
$ git clone https://github.com/you/kotha.git
$ cd kotha
$ composer install --no-dev --optimize-autoloader
$ npm ci && npm run build
```

### ২. টার্মিনাল

```bash
$ cp .env.example .env
$ php artisan key:generate
$ nano .env
```

### ৩. .env (প্রোডাকশন)

```ini
APP_NAME=কথা
APP_ENV=production
APP_DEBUG=false
APP_URL=https://kotha.example.com
APP_LOCALE=bn

DB_CONNECTION=mysql
DB_DATABASE=kotha
DB_USERNAME=kotha_user
DB_PASSWORD=একটি-শক্ত-পাসওয়ার্ড

LOG_STACK=daily
```

### ৪. টার্মিনাল

```bash
$ php artisan migrate --force
$ php artisan storage:link
$ sudo chown -R www-data:www-data storage bootstrap/cache
$ sudo chmod -R 775 storage bootstrap/cache
```

### ৫. /etc/nginx/sites-available/kotha

```nginx
server {
    listen 80;
    server_name kotha.example.com;
    root /var/www/kotha/public;          # অবশ্যই public ফোল্ডার

    index index.php;
    charset utf-8;
    client_max_body_size 10M;            # ছবি আপলোডের জন্য

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ ^/index\.php(/|$) {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;                        # .env-এর মতো লুকানো ফাইল আটকাও
    }
}
```

### ৬. টার্মিনাল

```bash
$ sudo ln -s /etc/nginx/sites-available/kotha /etc/nginx/sites-enabled/
$ sudo nginx -t && sudo systemctl reload nginx
$ sudo certbot --nginx -d kotha.example.com     # বিনামূল্যে HTTPS
```

### ৭. টার্মিনাল

```bash
$ php artisan optimize
   INFO  Caching framework bootstrap, configuration, and metadata.
  config ............................................. 15.32ms DONE
  events .............................................. 1.20ms DONE
  routes .............................................. 9.41ms DONE
  views .............................................. 40.11ms DONE
```

### ৮. /etc/supervisor/conf.d/kotha-worker.conf

```ini
[program:kotha-worker]
command=php /var/www/kotha/artisan queue:work --sleep=3 --tries=3 --max-time=3600
user=www-data
autostart=true
autorestart=true
numprocs=1
stdout_logfile=/var/www/kotha/storage/logs/worker.log
```

### ৯.

```text
* * * * * cd /var/www/kotha && php artisan schedule:run >> /dev/null 2>&1
```

### ১০. deploy.sh

```bash
#!/bin/bash
set -e
cd /var/www/kotha

php artisan down                       # মেইনটেন্যান্স মোড
git pull origin main
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize
php artisan queue:restart              # ওয়ার্কার নতুন কোড পড়বে
php artisan up
```
