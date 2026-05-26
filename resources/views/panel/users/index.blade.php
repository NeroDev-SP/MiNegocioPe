@extends('layouts.panel')

@section('content')

<h1 class="text-xl font-bold mb-4">Usuarios</h1>

@if($users->count() === 0)
    <x-empty-state
        title="No hay usuarios"
        description="Agrega usuarios para que tu equipo acceda al sistema."
    />
@else
    <!-- MOBILE -->
    <div class="space-y-4 md:hidden">
        @foreach($users as $user)
            <x-card>
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-semibold">{{ $user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    </div>
                    <x-badge :status="$user->role ?? 'staff'" />
                </div>
            </x-card>
        @endforeach
    </div>

    <!-- DESKTOP -->
    <div class="hidden md:block bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left">
                <tr>
                    <th class="p-3">Nombre</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Rol</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="border-t">
                        <td class="p-3 font-semibold">{{ $user->name }}</td>
                        <td class="p-3 text-gray-600">{{ $user->email }}</td>
                        <td class="p-3">
                            <x-badge :status="$user->role ?? 'staff'" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection

