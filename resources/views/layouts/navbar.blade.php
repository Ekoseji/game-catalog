<nav style="background: #ffffff; font-size: 1.2rem; box-shadow: 2px 2px 10px 10px rgba(0, 0, 0, 0.1); margin-bottom: 1rem;">
    <ul style="display: flex; list-style: none; margin: 0; padding: 0; align-items: center; width: 100%;">
        <li class="name">
            <a href="{{ route('games.index') }}" style="text-decoration: none; font-weight: bold;">F4studio</a>
        </li>
        <li>
            <a href="{{ route('games.index') }}" style="text-decoration: none;">Каталог игр</a>
        </li>
        <li>
            <a href="#" style="text-decoration: none;">Контакты</a>
        </li>

        <!-- Пустой элемент для отступа вправо -->
        <li style="margin-left: auto;"></li>

        <!-- Для гостей -->
        @guest
            <li>
                <a href="{{ route('login') }}" style="text-decoration: none;">Вход</a>
            </li>
            <li>
                <a href="{{ route('register') }}" style="text-decoration: none;">Регистрация</a>
            </li>
        @endguest

        <!-- Для авторизованных -->
        @auth
            <li>
                {{ Auth::user()->name }}
            </li>
            <li>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: #3a5dff; cursor: pointer;">Выйти</button>
                </form>
            </li>
        @endauth
    </ul>
</nav>


<style>
    .name {
        color: #000db6;
    }
    li {
        padding: 0.8rem;
    }
    li:hover {
        color: #3a5dff;
    }
</style>
