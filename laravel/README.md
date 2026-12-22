# Laboratorio Laravel (Laravel Herd + MySQL 8.4 su Docker)

Ambiente ibrido veloce su Windows:
- **PHP 8.3+ / Composer / Laravel Installer / Nginx:** gestiti nativamente da **Laravel Herd** su Windows (velocità nativa su `E:\...`, zero lentezza di bind mount Docker).
- **MySQL 8.4 + phpMyAdmin:** eseguiti in Docker Compose, esposti su `127.0.0.1:3306` (MySQL) e `http://localhost:8082/` (phpMyAdmin).

---

## Avvio del database

Avvia Docker Desktop ed esegui da questa cartella:

```powershell
docker compose up -d
```

- **MySQL:** `127.0.0.1:3306` — utente `user`, password `password` (root: `root` / `rootpassword`).
- **phpMyAdmin:** http://localhost:8082/ — utente `user`, password `password`.

---

## Creare e aprire un progetto Laravel con Herd

Dal terminale Windows (nella cartella della lezione, es. `L43`):

```powershell
laravel new nome-progetto
cd nome-progetto
npm run dev
```

In **Laravel Herd → Settings → Paths**, aggiungi la cartella della lezione (es. `E:\corsi\musa\Back-End-Web-Developer-2-25\laravel\L43`): il progetto sarà raggiungibile subito su **`http://nome-progetto.test`**.

---

## Configurazione `.env` per MySQL (Docker)

Crea il database della lezione da phpMyAdmin (http://localhost:8082/, collation `utf8mb4_0900_ai_ci`), poi imposta nel `.env` del progetto Laravel:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nome_db_lezione
DB_USERNAME=user
DB_PASSWORD=password
```

E lancia le migration dal terminale Windows:

```powershell
php artisan migrate
```

---

## Comandi utili

```powershell
docker compose ps
docker compose stop
docker compose start
docker compose down
```

I database restano nel volume `mysql_data` anche dopo `docker compose down`.
**`docker compose down -v` cancella tutti i database di questo ambiente.**
