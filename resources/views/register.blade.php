<form action="{{ route('register') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Имя" required>
    <input type="password" name="password" placeholder="Пароль" required>
    <input type="password" name="password_confirmation" placeholder="Подтверждение пароля" required>
    <button type="submit">Зарегистрироваться</button>
</form>
