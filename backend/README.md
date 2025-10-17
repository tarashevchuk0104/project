Installation:
- cd docker

- docker compose up -d --build

Open new terminal in root folder

- cp -n ./docker/.env.example ./docker/.env

- cp -n ./src/.env.example ./src/.env


Run inside php-fpm container:
- composer install 

- php bin/console doctrine:migrations:migrate


