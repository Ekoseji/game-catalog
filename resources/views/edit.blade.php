@extends('layouts.app')

@section('content')
    <div class="edit-container">
        <h1>Редактировать проект</h1>

        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>⚠️ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('game.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="edit-form">
            @csrf

            <div class="form-group">
                <label for="title">Название:</label>
                <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" required>
            </div>

            <div class="form-group">
                <label for="description">Описание:</label>
                <textarea id="description" name="description" rows="5">{{ old('description', $project->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="cost">Цена (₽):</label>
                <input type="number" id="cost" name="cost" value="{{ old('cost', $project->cost) }}" required>
            </div>

            <div class="form-group">
                <label for="image1">Изображение:</label>
                <input type="file" id="image1" name="image1">
                @if($project->image1)
                    <div class="preview">
                        <img src="{{ asset('storage/'.$project->image1) }}" alt="Preview">
                    </div>
                @endif
                <label for="image1">Изображение:</label>
                <input type="file" id="image2" name="image2">
                @if($project->image2)
                    <div class="preview">
                        <img src="{{ asset('storage/'.$project->image2) }}" alt="Preview">
                    </div>
                @endif
                <label for="image1">Изображение:</label>
                <input type="file" id="image3" name="image3">
                @if($project->image3)
                    <div class="preview">
                        <img src="{{ asset('storage/'.$project->image3) }}" alt="Preview">
                    </div>
                @endif
                <label for="image1">Изображение:</label>
                <input type="file" id="image4" name="image4">
                @if($project->image4)
                    <div class="preview">
                        <img src="{{ asset('storage/'.$project->image4) }}" alt="Preview">
                    </div>
                @endif
            </div>

            <button type="submit" class="btn-submit">Сохранить изменения</button>
            <a href="{{ route('games.index') }}" class="btn-cancel">Отмена</a>
        </form>
    </div>

    <style>
        .edit-container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            background: #f9f9f9;
            border-radius: 1rem;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .errors {
            background: #ffe0e0;
            color: #900;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }

        .errors ul {
            margin: 0;
            padding-left: 1.2rem;
        }

        .edit-form .form-group {
            margin-bottom: 1rem;
            display: flex;
            flex-direction: column;
        }

        .edit-form label {
            font-weight: bold;
            margin-bottom: 0.3rem;
        }

        .edit-form input[type="text"],
        .edit-form input[type="number"],
        .edit-form textarea {
            padding: 0.5rem;
            border-radius: 0.5rem;
            border: 1px solid #ccc;
            font-size: 1rem;
        }

        .preview img {
            margin-top: 0.5rem;
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
            border: 1px solid #ddd;
        }

        .btn-submit {
            display: inline-block;
            background: #222;
            color: #fff;
            padding: 0.6rem 1.2rem;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: bold;
            margin-right: 0.5rem;
            text-decoration: none;
        }

        .btn-submit:hover {
            background: #000;
            transition: 0.2s;
        }

        .btn-cancel {
            display: inline-block;
            background: #ccc;
            color: #222;
            padding: 0.6rem 1.2rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-cancel:hover {
            background: #aaa;
            transition: 0.2s;
        }
    </style>
@endsection
