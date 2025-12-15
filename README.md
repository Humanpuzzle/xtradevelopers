## Mini Events – Laravel + Inertia + Vue

Ez a projekt egy eseménykezelő és eseményregisztrációs rendszer, Laravel backenddel és Inertia + Vue frontenddel.

A rendszer lehetővé teszi:

- események létrehozását, szerkesztését, törlését (soft delete)
- események listázását
- felhasználói jelentkezést eseményekre
- limitált férőhelyek kezelését
- e-mail értesítések küldését sikeres jelentkezéskor

## Technológiai stack

Backend

- PHP 8.2+
- Laravel 10
- MySQL / MariaDB

Frontend

- Vue 3
- Inertia.js
- Vite
- TailwindCSS
- Vue Toastification

## Funkciók

Event CRUD

- Esemény létrehozása (név, leírás, dátum, limit, kép)
- Esemény szerkesztése
- Soft delete törlés
- Sikeres mentés után redirect a főoldalra + toast üzenet

Event lista

- Kártyás megjelenítés
- Szépen formázott dátum
- Alapértelmezett placeholder kép, ha nincs feltöltött kép

Event regisztráció

- Bejelentkezett felhasználók jelentkezhetnek
- Dupla jelentkezés tiltva
- Limit elérése esetén tiltás
- Adatbázis tranzakció + row lock
- E-mail értesítések
- Jelentkező felhasználó kap visszaigazoló e-mailt
- Esemény létrehozója összesítő e-mailt kap a jelentkezésről

Jogosultságok

- Csak az esemény tulajdonosa szerkesztheti vagy törölheti az eseményt

## Telepítési útmutató (local)

Repository klónozása
- git clone <-repo-url->
- cd <-folder->

PHP és Frontend függőségek
- composer install
- npm install

.env beallitasa
-  cp .env.example .env
-  php artisan key:generate

- php artisan migrate:fresh --seed
- php artisan storage:link

Futtatás
- php artisan serve
- npm run dev


