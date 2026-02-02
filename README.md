# glavsnab

Краткий запуск проекта через `Makefile` (Docker Compose).

## Требования

- Docker + Docker Compose
- make

## Настройка окружения

- **Docker env**: создайте файл `docker/.env` по примеру `docker/.env.example`.
- **Symfony env (локально)**: создайте файл `./.env.local` в корне проекта (локальные переменные окружения).

## Команды

- **Сборка контейнеров**:

```bash
make build
```

- **Запуск (detached)**:

```bash
make up
```

- **Миграции БД (dev/обычное окружение)**:

```bash
make db_migrate
```

- **Миграции БД для тестового окружения (`APP_ENV=test`)**:

```bash
make db_migrate_test
```

- **Запуск PHPUnit**:

```bash
make test
```

