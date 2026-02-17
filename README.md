# Yii2 REST API Test Task (PHP 8.3 + Docker)

## Stack
- PHP 8.3 (FPM) + Composer
- Nginx
- MySQL 8
- Yii2 Basic Template
- REST API (JSON)
- Console seeders
- (Optional) Codeception tests

---
## Requirements
- Linux Bash
- Docker + Docker Compose

## Quick Start (step-by-step)

### 1) Clone & create env file
```bash
git clone git@github.com:dzozulya/PhotoAlbum.git
cd <PhotoAlbum>
cp .env.example .env
# edit .env and set SEED_PASSWORD (do NOT commit .env)
# add database connection params 
# add user Id(UID) user groupID(GID), you can use id-u and id-g linux bash commands
```
### 2) Build and start containers
```bash
docker compose up -d --build
```
### 3) Install dependencies
```bash
docker compose exec php composer install
```

### 4) Run migrations
```bash
docker compose exec php php yii migrate --interactive=0
```

### 5) Run seeders (10 users, 100 albums, 1000 photos)
```bash
docker compose exec php php yii seed/run
```
### 6) Open app

* [Base URL:](http://localhost:8080/).

## API ENDPOINTS
### Users
* ```GET /users``` - paginated list of users (id, first_name, last_name)
* ```GET /users/{id}``` - user detail (id, first_name, last_name, albums[])
## Albums
* ```GET /albums``` - paginated list of albums (id, title)
* ```GET /albums/{id}``` - album detail (id, first_name, last_name, photos[])

#### Examples
```bash
curl http://localhost:8080/users
curl http://localhost:8080/users/1
curl http://localhost:8080/albums
curl http://localhost:8080/albums/1
```

## Notes
* Photo url is a virtual attribute generated as random link to static images from web/images/seed/.
* .env is excluded from repository. Use .env.example as reference.

## TEST(optional)
### Create Test Database
```bash
docker compose exec db mysql -uroot -proot -e "CREATE DATABASE IF NOT EXISTS yii2basic_test;"
```

### Make test Migrations
```bash
docker compose exec php php yii migrate --appconfig=config/test_console.php --interactive=0
```
### Run Test
``` bash
docker compose exec php vendor/bin/codecept run
```