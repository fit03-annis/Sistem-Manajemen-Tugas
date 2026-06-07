<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h1>Register</h1>

<form action="/register" method="POST">

    <div>
        <label>Nama</label>
        <br>
        <input type="text" name="name" required>
    </div>

    <br>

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

    <button type="submit">
        Register
    </button>

</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>