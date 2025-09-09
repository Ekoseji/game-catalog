<form method="POST" action="{{ route('login') }}">
    @csrf
    <label>Логин</label>
    <input type="text" name="name" required>
    <label>Пароль</label>
    <input type="password" name="password" required>
    <button type="submit">Войти</button>
</form>
