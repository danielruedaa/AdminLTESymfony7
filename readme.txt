symfony serve
symfony serve start

levantar doccker con postgres db
docker compose up -d
php bin/console doctrine:database:create

creamos la  entidad luego el crud
php bin/console make:entity
php bin/console make:crud

php bin/console make:crud Users
php bin/console make:crud Orders
php bin/console make:crud Customers


php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate

comando para crear repositorio
composer require symfony/maker-bundle --dev
php bin/console make:repository User
php bin/console make:repository Order

php bin/console debug:router | grep vistas

php bin/console cache:clear
php bin/console debug:router | grep vistas

para el css
php bin/console asset-map:compile

entrar a db con id del contenedor
docker exec -it eb7bf0334c99 psql -U app -d app

php bin/console doctrine:cache:clear-metadata

ver tablas en postgres
\list

paginador symfony
composer require knplabs/knp-paginator-bundle


ssh-keygen -t ed25519 -C "daniel.rueda@correounivalle.edu.co"

pasword hash
composer require symfony/password-hasher

para mi repo
echo "# AdminLTESymfony7" >> README.md
git init
git add README.md
git commit -m "first commit"
git branch -M main
git remote add origin git@github.com:danielruedaa/AdminLTESymfony7.git
git push -u origin main
