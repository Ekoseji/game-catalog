
@extends('layouts.app')
@section('content')
    <div class="form">
        <h1 class="text-2xl font-bold mb-6">Добавить проект</h1>

        <form action="{{ route('game.add') }}" method="POST" enctype="multipart/form-data" onsubmit="this.querySelector('button[type=submit]').disabled=true">
            @csrf
            @if (session('success'))
                <div class="bg-green-200 text-green-800 p-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif
            <!-- Title -->
            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-semibold mb-2">Название</label>
                <input type="text" name="title" id="title" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <!-- Cost -->
            <div class="mb-4">
                <label for="cost" class="block text-gray-700 font-semibold mb-2">Стоимость</label>
                <input type="text" name="cost" id="cost" class="w-full border border-gray-300 p-2 rounded" required>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-semibold mb-2">Описание</label>
                <textarea name="description" id="description" rows="4" class="w-full border border-gray-300 p-2 rounded" required></textarea>
            </div>

            <!-- Images -->
            @for ($i = 1; $i <= 4; $i++)
                <div class="mb-4">
                    <label for="image{{ $i }}" class="block text-gray-700 font-semibold mb-2">Изображение {{ $i }}</label>
                    <input type="file" name="image{{ $i }}" id="image{{ $i }}" class="w-full border border-gray-300 p-2 rounded" placeholder="URL изображения" required>
                </div>
            @endfor

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                Сохранить
            </button>
        </form>
    </div>
@endsection
<style>
    .form{
        box-shadow: 2px 2px 10px 10px rgba(0, 0, 0, 0.1);
        width: 800px;
        padding: 2rem;
        border-radius: 1rem;
        margin: auto; max-width: 700px;
    }
</style>
