@extends('admin.layout')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Стоп-лист: {{ $selectedShop->name }}</h1>
        <form method="GET" class="flex space-x-2">
            <select name="coffee_shop_id" onchange="this.form.submit()" class="border rounded px-3 py-2 bg-white">
                @foreach ($shops as $shop)
                    <option value="{{ $shop->id }}" @selected($selectedShop->id === $shop->id)>{{ $shop->name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-stone-200 text-sm uppercase">
                <tr>
                    <th class="p-3">Позиция меню</th>
                    <th class="p-3">Категория</th>
                    <th class="p-3">Статус на точке</th>
                    <th class="p-3">Действие</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($selectedShop->products as $product)
                    <tr>
                        <td class="p-3 font-medium">{{ $product->name }}</td>
                        <td class="p-3 text-sm text-stone-600">{{ $product->category->name }}</td>
                        <td class="p-3">
                            @if ($product->pivot->is_available)
                                <span class="bg-emerald-100 text-emerald-800 px-2 py-1 rounded text-xs font-semibold">В
                                    наличии</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-semibold">В
                                    стоп-листе</span>
                            @endif
                        </td>
                        <td class="p-3">
                            <form method="POST" action="{{ route('admin.stocks.toggle', [$selectedShop, $product]) }}">
                                @csrf
                                <button class="bg-stone-800 hover:bg-stone-700 text-white px-3 py-1 rounded text-sm">
                                    {{ $product->pivot->is_available ? 'Поставить в стоп' : 'Вернуть в меню' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
