@extends('layouts.app')
@section('title','Пользователи — Админ')

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-10">
        <h1 class="text-3xl font-bold mb-6">Пользователи</h1>

        <div class="overflow-x-auto rounded-2xl border">
            <table class="min-w-full">
                <thead class="bg-neutral-50">
                <tr>
                    <th class="px-3 py-2 text-left">ID</th>
                    <th class="px-3 py-2 text-left">Имя</th>
                    <th class="px-3 py-2 text-left">Email</th>
                    <th class="px-3 py-2 text-left">Админ</th>
                    <th class="px-3 py-2 text-left">Создан</th>
                    <th class="px-3 py-2"></th>
                </tr>
                </thead>
                <tbody>
                @forelse($users as $u)
                    <tr class="border-t">
                        <td class="px-3 py-2">{{ $u->id }}</td>
                        <td class="px-3 py-2">{{ $u->name }}</td>
                        <td class="px-3 py-2">{{ $u->email }}</td>
                        <td class="px-3 py-2">{{ $u->is_admin ? 'Да' : 'Нет' }}</td>
                        <td class="px-3 py-2">{{ $u->created_at->format('d.m.Y H:i') }}</td>
                        <td class="px-3 py-2 text-right">
                            <form action="{{ route('admin.users.destroy',$u) }}" method="post" onsubmit="return confirm('Удалить пользователя?')">
                                @csrf @method('DELETE')
                                <button class="rounded border px-3 py-1 hover:bg-neutral-50">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td class="px-3 py-4" colspan="6">Пока нет пользователей.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $users->links() }}</div>
    </div>
@endsection
