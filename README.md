# Coffee House API & Admin Panel (Laravel 11/12)

Backend-сервис для сети кофеен и мобильного приложения с программой лояльности, конструктором напитков, управлением стоп-листами по точкам и панелью бариста/администратора.

## Стек технологий
- **Backend:** PHP 8.2+, Laravel 11/12, Laravel Sanctum (Bearer Token Auth)
- **База данных:** MySQL (Dev/Prod), SQLite `:memory:` (PHPUnit)
- **Очереди и почта:** Laravel Queues (`database` driver), Events & Listeners (`ShouldQueue`, `ShouldHandleEventsAfterCommit`), Markdown Mailables
- **Frontend (Admin / Barista Panel):** Blade, Tailwind CSS, RBAC Middleware

## Ключевые архитектурные решения
1. **Конструктор напитков без комбинаторного взрыва SKU:** разделение базовых позиций (`products`) и модификаторов (`modifiers`: объём, молоко, сиропы) с группировкой одинаковых конфигураций в корзине (`CartService`).
2. **Финансовая целостность заказов (Snapshot):** фиксация цен базовых напитков и модификаторов в `order_items` и `order_item_modifier` на момент покупки.
3. **Программа лояльности (Ledger-архитектура):** журнал операций `bonus_transactions` (начисление кэшбэка, списание, возврат при отмене), пессимистическая блокировка `lockForUpdate()` внутри `DB::transaction()` для защиты от двойного списания баллов.
4. **Стоп-листы по филиалам (`coffee_shop_product`):** управление доступностью каждой позиции меню в разрезе конкретной кофейни.

## Быстрый старт
```bash
git clone <url-вашего-репозитория>
cd coffee-shop-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan test
```

## Тестовые учётные записи (после `--seed`)
- **Администратор (`/admin/login`):** `admin@coffee.local` / `password`
- **Бариста (`/admin/login`):** `barista@coffee.local` / `password`
- **Клиент (API):** `customer@coffee.local` / `password` (500 бонусных баллов на счёте)
