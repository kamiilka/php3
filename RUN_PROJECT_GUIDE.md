# Як підключитись до БД, запустити міграції і проєкт

Проєкт знаходиться тут:

```shell
cd /Users/uraaruta/go/src/lab4-university
```

## 1. База даних

У проєкті використовується SQLite. Це найпростіший варіант для лабораторної, бо не треба окремо встановлювати MySQL/PostgreSQL.

Файл бази даних:

```text
database/database.sqlite
```

Налаштування вже є у `.env`:

```env
DB_CONNECTION=sqlite
QUEUE_CONNECTION=database
```

Якщо файлу БД немає, створи його вручну:

```shell
touch database/database.sqlite
```

## 2. Як подивитися дані в БД

Можна відкрити файл:

```text
database/database.sqlite
```

у будь-якій програмі для SQLite, наприклад:

- TablePlus
- DBeaver
- DB Browser for SQLite
- SQLite extension у VS Code/Cursor

Підключення:

```text
Database type: SQLite
Database file: /Users/uraaruta/go/src/lab4-university/database/database.sqlite
```

Логін/пароль для SQLite не потрібні.

## 3. Міграції

Міграції створюють таблиці в базі даних.

Якщо на компʼютері є PHP і Composer:

```shell
php artisan migrate
```

Якщо треба повністю очистити БД, створити таблиці заново і заповнити тестовими даними:

```shell
php artisan migrate:fresh --seed
```

У цьому середовищі PHP запускався через Docker, тому можна використовувати таку команду:

```shell
docker run --rm -e HOME=/tmp -u "$(id -u):$(id -g)" -v "$PWD:/app" -w /app composer:latest php artisan migrate:fresh --seed
```

Після цього будуть створені:

- `faculties`
- `departments`
- `teachers`
- `courses`
- `students`
- `course_student`
- `jobs`
- стандартні таблиці Laravel/Auth

## 4. Тестовий користувач

Після `migrate:fresh --seed` можна зайти під тестовим користувачем:

```text
Email: test@example.com
Password: password
```

## 5. Встановлення залежностей

PHP-залежності вже встановлені через Composer. Якщо треба перевстановити:

```shell
docker run --rm -u "$(id -u):$(id -g)" -v "$PWD:/app" -w /app composer:latest install
```

Frontend-залежності:

```shell
npm install
```

## 6. Запуск проєкту

Міграції тепер автоматично запускаються при старті через:

```shell
composer run dev
```

У `composer.json` перед запуском сервера додано:

```shell
php artisan migrate --force
```

Тобто вручну запускати `php artisan migrate` перед кожним стартом не потрібно. Вручну це треба робити тільки якщо ти хочеш повністю пересоздати БД через `migrate:fresh --seed`.

Під час розробки потрібно запустити два процеси:

1. Laravel backend
2. Vite frontend

### Варіант A: якщо є локальний PHP

Найпростіший спосіб:

```shell
composer run dev
```

Ця команда автоматично:

- запускає міграції
- запускає Laravel server
- запускає queue listener
- запускає Laravel logs через `pail`
- запускає Vite frontend

Альтернативно можна вручну у першому терміналі:

```shell
php artisan migrate --force
php artisan serve
```

У другому терміналі:

```shell
npm run dev
```

Потім відкрити:

```text
http://127.0.0.1:8000
```

### Варіант B: через Docker для Laravel

У першому терміналі:

```shell
docker run --rm -e HOME=/tmp -u "$(id -u):$(id -g)" -p 8000:8000 -v "$PWD:/app" -w /app composer:latest sh -lc "php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000"
```

У другому терміналі:

```shell
npm run dev
```

Потім відкрити:

```text
http://127.0.0.1:8000
```

## 7. Запуск черги

Для лабораторної потрібна демонстрація Jobs і queued Listener.

Запуск queue worker, якщо є локальний PHP:

```shell
php artisan queue:work --queue=notifications,transcripts,default
```

Запуск через Docker:

```shell
docker run --rm -e HOME=/tmp -u "$(id -u):$(id -g)" -v "$PWD:/app" -w /app composer:latest php artisan queue:work --queue=notifications,transcripts,default
```

Для одноразової перевірки, щоб worker завершився після виконання всіх задач:

```shell
docker run --rm -e HOME=/tmp -u "$(id -u):$(id -g)" -v "$PWD:/app" -w /app composer:latest php artisan queue:work --queue=notifications,transcripts,default --stop-when-empty --tries=1
```

## 8. Корисні команди для перевірки

Список маршрутів:

```shell
docker run --rm -e HOME=/tmp -u "$(id -u):$(id -g)" -v "$PWD:/app" -w /app composer:latest php artisan route:list
```

Список подій і listener-ів:

```shell
docker run --rm -e HOME=/tmp -u "$(id -u):$(id -g)" -v "$PWD:/app" -w /app composer:latest php artisan event:list
```

Збірка frontend:

```shell
npm run build
```

Тести:

```shell
docker run --rm -e HOME=/tmp -u "$(id -u):$(id -g)" -v "$PWD:/app" -w /app composer:latest php artisan test
```

## 9. Де дивитись результати Job і Listener

Логи Laravel:

```text
storage/logs/laravel.log
```

Згенерований transcript:

```text
storage/app/private/transcripts/ST-2026-001.txt
```

У логах мають бути записи:

```text
Student enrolled event handled synchronously
Queued enrollment notification sent
Transcript generated
```

## 10. Що робити для скріншотів у звіт

1. Запусти backend і frontend.
2. Відкрий `http://127.0.0.1:8000`.
3. Увійди через `test@example.com` / `password`.
4. Зроби скріншоти:
   - Dashboard
   - Students list
   - Create student
   - Student details
   - Course access page
   - 403 page для middleware, якщо студент не записаний на курс
   - queue worker у терміналі
   - `storage/logs/laravel.log`
   - файл transcript
