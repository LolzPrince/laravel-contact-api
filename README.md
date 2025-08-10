# Contact API (Laravel)

Простой CRUD API для управления контактами.  
Реализован на **Laravel 12** с использованием валидации, единого формата ответов и REST-подхода.

## 📌 Сущность: Contact
| Поле       | Тип     | Обязательное | Описание                     |
|------------|---------|--------------|------------------------------|
| id         | int     | да           | Уникальный идентификатор     |
| name       | string  | да           | Имя контакта                 |
| email      | string  | да           | Уникальный email             |
| phone      | string  | нет          | Телефон                      |
| message    | text    | нет          | Сообщение                    |
| created_at | string  | да           | Дата создания                |
| updated_at | string  | да           | Дата обновления              |

## ⚙️ Возможности
- Получение списка всех контактов
- Получение одного контакта
- Создание нового контакта
- Обновление контакта
- Удаление контакта
- Валидация данных при создании/редактировании
- Единый формат JSON-ответов

## 🚀 Быстрый старт

```bash
git clone https://github.com/dark-coffee-milk/laravel-contact-api.git
cd laravel-contact-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve

```
