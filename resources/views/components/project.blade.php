@props([
    'id',
    'title'=>null,
    'description'=>null,
    'cost'=>null,
    'image1'=>null,
    'image2'=>null,
    'image3'=>null,
    'image4'=>null,
])

<article class="card">
    <a href="{{ route('game.show', $id) }}" class="card-link">
        <img class="img" src="{{ asset('storage/' . $image1) }}" alt="Не удалось загрузить картинку">
        <div class="text-lg font-bold text-gray-800">{{ $title }}</div>
        <div class="text-gray-600 mb-2">{{ Str::limit($description, 120, '...') }}</div>
        <div class="text-blue-600 font-semibold">{{ $cost }} ₽</div>
    </a>

    @auth('admin')
        <div class="card-buttons">
            <!-- Редактирование -->
            <a href="{{ route('game.edit', $id) }}" class="button edit-btn">✏️</a>

            <!-- Удаление -->
            <form action="{{ route('game.destroy', $id) }}" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="button delete-btn">🗑️</button>
            </form>
        </div>
    @endauth
</article>

<style>
    .catalog {
        padding: 1rem;
        display: grid;
        gap: 1rem;
        grid-template-columns: repeat(3, 1fr); /* сетка по 3 карточки */
    }

    .card {
        position: relative;
        box-shadow: 2px 2px 10px 10px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        border-radius: 1rem;
        display: flex;
        flex-direction: column;
        height: 400px;
    }

    .card-link {
        flex: 1;
        display: flex;
        flex-direction: column;
        text-decoration: none;
        color: inherit;
    }

    .img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        margin-bottom: 1.5rem;
    }

    .card-buttons {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        display: flex;
        gap: 0.3rem;
    }

    .button {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 2px solid black;
        background-color: black;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 16px;
        padding: 0;
        text-decoration: none;
    }

    .button:hover {
        transform: scale(1.1);
        transition: 0.2s;
    }
</style>
