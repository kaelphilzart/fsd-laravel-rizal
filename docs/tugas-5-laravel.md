# fsd-laravel-rizal

Backend API dan Web Dashboard (Laravel + Vue) untuk autentikasi, menerima data metrik dari Golang (`fsd-golang-rizal`), serta menampilkan grafik dan riwayat CPU, RAM, dan Disk.

## BUILD Project

1. create porject laravel + starter kit ( vue )
2. configurasi database - > create migrations schema table -> migrate
3. install auth santum , instal api, create middleware agent token
4. set key .env sysmon agent 
4. create model -> controller 
5. create function ( index, post, ping ) di controller -> router ( web , api )

## DEPLOY Project

1. push github 
2. install depedency kebutuhan deploy di linux ( php, composer)
3. clone project -> connfig .env

## install & aktivasi

## Install & Aktivasi Laravel + Nginx

# 1. Atur kepemilikan & izin tulis folder runtime Laravel untuk web server (www-data)
sudo chown -R www-data:www-data ~/fsd-laravel-rizal/storage ~/fsd-laravel-rizal/bootstrap/cache
sudo chmod -R ug+rwx ~/fsd-laravel-rizal/storage ~/fsd-laravel-rizal/bootstrap/cache

# 2. Izinkan user lain (www-data/nginx) melintasi direktori home menuju folder public
chmod o+x /home/rizalf

# 3. Buat file konfigurasi virtual host Nginx
sudo nano /etc/nginx/sites-available/fsd-laravel-rizal

# 4. Aktifkan konfigurasi Nginx (symlink), validasi sintaks, lalu reload service
sudo ln -sf /etc/nginx/sites-available/fsd-laravel-rizal /etc/nginx/sites-enabled/fsd-laravel-rizal
sudo nginx -t && sudo systemctl reload nginx

# 5. Cache konfigurasi & route Laravel untuk performa produksi
php artisan config:cache && php artisan route:cache