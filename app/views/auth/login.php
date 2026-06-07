<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h1>Login</h1>

<form action="/login" method="POST">

    <div>
        <label>Email</label>
        <br>
        <input type="email" name="email" required>
    </div>

    <br>

    <div>
        <label>Password</label>
        <br>
        <input type="password" name="password" required>
    </div>

    <br>

    <div>
        <input type="checkbox" name="remember">
        Remember Me
    </div>

    <br>

    <button type="submit">
        Login
    </button>

</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>