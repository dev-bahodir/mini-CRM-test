<form method="POST" action="/login">
    @csrf
    <label>Email</label>
    <input type="text" name="email" required>
    <button type="submit">Login</button>
</form>
