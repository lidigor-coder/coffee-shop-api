<x-mail::message>
# Спасибо за подписку на Coffee House!

Мы рады видеть вас среди ценителей свежеобжаренного кофе и авторских десертов.

Ваш персональный промокод на **скидку {{ $promoCode->discount_percent }}%**:

<x-mail::panel>
**{{ $promoCode->code }}**
</x-mail::panel>

Промокод действует до **{{ $promoCode->expires_at->format('d.m.Y') }}** при оформлении заказа в нашем мобильном приложении.

С теплом,<br>
Команда {{ config('app.name') }}
</x-mail::message>
