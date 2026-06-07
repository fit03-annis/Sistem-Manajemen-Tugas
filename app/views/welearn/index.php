<h1>Integrasi WeLearn</h1>

<form action="/welearn/connect" method="POST">

    <div>

        <label>Username WeLearn</label>
        <br>

        <input
            type="text"
            name="welearn_username"
            required

            value="<?= $account['welearn_username'] ?? '' ?>"
        >

    </div>

    <br>

    <div>

        <label>Password WeLearn</label>
        <br>

        <input
            type="password"
            name="welearn_password"
            required

            value="<?= $account['welearn_password'] ?? '' ?>"
        >

    </div>

    <br>

    <button type="submit">

        Hubungkan Akun

    </button>

</form>

<br><br>

<?php if ($account): ?>

    <p style="color:green;">

        Akun WeLearn sudah terhubung.

    </p>

<?php endif; ?>