<?php

return [
    // Settings
    "enableCart" => true,
    "showDiscount" => true,
    "expiredDays" => 30,

    "useBreadcrumbs" => true,
    "useH1" => true,
    "cartPageTitle" => "Корзина",
    "checkoutPageTitle" => "Оформление заказа",
    "checkoutCartHasBeenChangedMessage" => "Корзина была изменена",

    // Models
    "customCartModel" => null,
    "customCartObserver" => null,

    // Controllers
    "customCartWebController" => null,

    // Listeners
    "customRemoveDeletedVariationFromCartsListener" => null,
    "customRemoveUnpublishedVariationFromCartsListener" => null,
    "customUpdateCartTotalOnVariationPriceChangedListener" => null,
    "customCheckVariationMinimalQuantityInCartsListener" => null,

    // Facades
    "customCartActionsManager" => null,

    // Wire Components
    "customAddVariationToCartComponent" => null,
    "customCartIcoComponent" => null,
    "customCartListComponent" => null,
    "customCartListItemComponent" => null,
    "customCartInfoComponent" => null,
    "customCheckoutComponent" => null,

    // Templates
    "templates" => [
        "cart-teaser" => \GIS\VariationCart\Templates\CartTeaser::class,
    ],
];
