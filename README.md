### Установка

Добавить в `tailwind.config.js`, созданный в пакете `tailwindcss-theme`.

    "./vendor/4geo35/variation-cart/src/resources/views/components/**/*.blade.php",
    "./vendor/4geo35/variation-cart/src/resources/views/web/**/*.blade.php",
    "./vendor/4geo35/variation-cart/src/resources/views/livewire/web/**/*.blade.php",

#### Views

Сокращение для представлений: `vc`

#### Livewire Components

- `vc-add-variation-to-cart`
- `vc-cart-ico`
- `vc-cart-list`
- `vc-cart-list-item`
- `vc-cart-info`
- `vc-checkout`

#### Config

Название файла: `variation-cart`

- `enableCart` => `true`
- `showDiscount` => `true`
- `expiredDays` => `30`
- `useBreadcrumbs` => `true`
- `useH1` => `true`
- `cartPageTitle` => `Корзина`
- `checkoutPageTitle` => `Оформление заказа`
- `checkoutCartHasBeenChangedMessage` => `Корзина была изменена`

#### Commands

    php artisan clear:old-carts

Удалить устаревшие корзины

#### Routes

Файл `web.php`, `middleware(["web"])`

- `web.cart` => `cart`
- `web.checkout` => `checkout`
