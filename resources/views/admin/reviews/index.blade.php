@extends('admin.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Модерация отзывов</h1>
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-stone-200 text-sm uppercase">
                <tr>
                    <th class="p-3">Автор</th>
                    <th class="p-3">Оценка</th>
                    <th class="p-3">Комментарий</th>
                    <th class="p-3">Статус</th>
                    <th class="p-3">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($reviews as $review)
                    <tr>
                        <td class="p-3 text-sm font-medium">{{ $review->user->name }}</td>
                        <td class="p-3 text-amber-600 font-bold">{{ $review->rating }} / 5</td>
                        <td class="p-3 text-sm">{{ $review->comment }}</td>
                        <td class="p-3 text-xs">
                            @if ($review->is_approved)
                                <span class="bg-emerald-100 text-emerald-800 px-2 py-1 rounded">Опубликован</span>
                            @else
                                <span class="bg-amber-100 text-amber-800 px-2 py-1 rounded">На проверке</span>
                            @endif
                        </td>
                        <td class="p-3 flex space-x-2">
                            @if (!$review->is_approved)
                                <form method="POST" action="{{ route('admin.reviews.approve', $review) }}">
                                    @csrf @method('PATCH')
                                    <button class="bg-emerald-700 text-white px-3 py-1 rounded text-sm">Одобрить</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}">
                                @csrf @method('DELETE')
                                <button class="bg-red-700 text-white px-3 py-1 rounded text-sm">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
