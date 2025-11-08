# ApartMate-WebApp
apartmate app dev

## Dependencies
- laravel 12
- composer
- node js
- laragon
- git

# How To Install
- download and install laragon and GitHub Desktop
- clone [this repository](https://github.com/Khryz-Navarro/ApartMate-WebApp) to C:\laragon\www
- open laragon and start all
- open terminal type this commands

```bash
cd ApartMate
composer install
npm install
npm run dev
code .
```
## On VS CODE
- copy the ".env.example" file and paste and rename the ".env.example.copy" to ".env"
- then open the terminal on vscode
- type the following commands

```bash
php artisan key:generate
php artisan serve
```
- after typing the commands
- go to http://127.0.0.1:8000/
