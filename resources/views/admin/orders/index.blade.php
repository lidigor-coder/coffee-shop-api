@extends('admin.layout')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Управление заказами</h1>
        <form method="GET" class="flex space-x-2">
            <select name="coffee_shop_id" class="border rounded px-3 py-2 bg-white">
                <option value="">Все кофейни</option>
                @foreach ($shops as $shop)
                    <option value="{{ $shop->id }}" @selected(request('coffee_shop_id') == $shop->id)>{{ $shop->name }}</option>
                @endforeach
            </select>
            <select name="status" class="border rounded px-3 py-2 bg-white">
                <option value="">Все статусы</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <button class="bg-stone-800 text-white px-4 py-2 rounded">Фильтр</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-stone-200 text-sm uppercase">
                <tr>
                    <th class="p-3">№</th>
                    <th class="p-3">Точка / Тип</th>
                    <th class="p-3">Клиент</th>
                    <th class="p-3">Состав заказа</th>
                    <th class="p-3">Сумма / Бонусы</th>
                    <th class="p-3">Статус</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($orders as $order)
                    <tr>
                        <td class="p-3 font-bold">#{{ $order->id }}</td>
                        <td class="p-3 text-sm">
                            <div class="font-medium">{{ $order->coffeeShop->name }}</div>
                            <div class="text-stone-500">{{ $order->delivery_type->label() }}</div>
                        </td>
                        <td class="p-3 text-sm">
                            <div>{{ $order->customer_name }}</div>
                            <div class="text-stone-500">{{ $order->customer_phone }}</div>
                        </td>
                        <td class="p-3 text-sm">
                            @foreach ($order->items as $item)
                                <div>
                                    {{ $item->product_name }} × {{ $item->quantity }}
                                    @if ($item->modifiers->isNotEmpty())
                                        <span
                                            class="text-xs text-stone-500">({{ $item->modifiers->pluck('modifier_name')->join(', ') }})</span>
                                    @endif
                                </div>
                            @endforeach
                        </td>
                        <td class="p-3 text-sm">
                            <div class="font-bold">{{ $order->total_price }} BYN</div>
                            <div class="text-xs text-emerald-700">+{{ $order->bonus_earned }} баллов</div>
                        </td>
                        <td class="p-3">
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}"
                                class="flex space-x-2">
                                @csrf @method('PATCH')
                                <select name="status" class="border rounded px-2 py-1 text-sm bg-white">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status->value }}" @selected($order->status === $status)>
                                            {{ $status->label() }}</option>
                                    @endforeach
                                </select>
                                <button
                                    class="bg-amber-700 text-white px-3 py-1 rounded text-sm hover:bg-amber-800">ОК</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-stone-500">Заказов пока нет</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
@endsection
