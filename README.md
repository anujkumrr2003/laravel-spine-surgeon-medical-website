# Spine Surgeon Jaipur – Laravel 12 Website

Core PHP (Bootstrap) website ko Laravel me convert kiya gaya hai.
Enquiry / Call-back form ka data MySQL database (`enquiries` table) me save hota hai.

## Setup (XAMPP / Windows)

1. Is zip ko project folder me extract karein (`Replace files` choose karein).
   `vendor` aur `node_modules` folder safe rahenge - unhe delete na karein.
2. XAMPP Control Panel me **Apache** aur **MySQL** Start karein.
3. http://localhost/phpmyadmin kholein -> **New** -> database name: `spine_surgeon`
   (collation: `utf8mb4_unicode_ci`) -> Create.
4. Project folder me Command Prompt / Terminal kholein aur chalayein:

```
php artisan optimize:clear
php artisan migrate
php artisan serve
```

5. Browser me kholein: http://127.0.0.1:8000

Agar `vendor` folder me kuch missing ho to: `composer install`

## Form data kahan save hota hai?

phpMyAdmin -> `spine_surgeon` -> table **enquiries**
(columns: name, phone, email, message, ip_address, user_agent, page_url, created_at)

## Settings kahan badlein?

| Kya | Kahan |
|-----|-------|
| Phone, email, address, timing, map, services, reviews, slider, gallery | `config/doctor.php` |
| Database name / password | `.env` (`DB_*`) |
| Email notification | `.env` (`DOCTOR_NOTIFY_EMAILS`, `MAIL_*`) |
| Images ka URL | `.env` (`DOCTOR_IMG_URL`) |

Images abhi original site se load ho rahi hain. Local images use karni ho to
`public/img/` folder me rakhein aur `.env` me `DOCTOR_IMG_URL=/img/` kar dein.

## Email

Default `MAIL_MAILER=log` hai (localhost par mail `storage/logs/laravel.log` me likhi jati hai).
Live server par `.env` me `MAIL_MAILER=smtp` aur SMTP username/password daalein.
Mail fail ho tab bhi form ka data database me save rehta hai.

## Structure

```
routes/web.php                              -> saare routes
app/Http/Controllers/PageController.php     -> pages
app/Http/Controllers/EnquiryController.php  -> form validate + DB insert + mail
app/Models/Enquiry.php                      -> enquiries model
database/migrations/..._create_enquiries_table.php
resources/views/layouts/app.blade.php       -> header + footer + modal (common layout)
resources/views/pages/*.blade.php           -> home, about, services, gallery, reviews, contact
resources/views/partials/*.blade.php        -> enquiry form, reviews slider, services grid
public/assets/css/style.css, js/main.js
```
