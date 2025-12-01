# Mini CRM System

Laravel asosida mini-CRM tizimi:
- Arizalarni yig‘ish (widget orqali)
- Ticketlarni ko‘rish va qayta ishlash
- Admin panel (Blade)
- Service/Repository arxitekturasi
- Fayl yuklash
- Custom Auth & Role Middleware
- REST API

## O‘rnatish

composer install  
cp .env.example .env  
php artisan key:generate  
php artisan migrate  
php artisan db:seed  
php artisan storage:link

## API login

Har bir so‘rovda:

X-USER-ID: {user_id}

Admin:  
email: admin@mail.com  
role: admin

## Widget

GET /widget  
Iframe orqali joylash mumkin:

<iframe src="https://http://127.0.0.1:8000/widget"></iframe>

