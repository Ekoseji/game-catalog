<form method="POST" action="{{ route('admin.login') }}">
    @csrf
    <label>Логин</label>
    <input type="text" name="login" required>
    <label>Пароль</label>
    <input type="password" name="password" required>
    <button type="submit">Войти</button>
</form>
