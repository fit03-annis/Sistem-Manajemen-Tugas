<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>WeLearn Task Management</title>

    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/style.css">

    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/dashboard.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">
</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">

            <div class="logo-icon">
                🎓
            </div>

            <div>
                <h2>WeLearn</h2>
                <span>Task Manager</span>
            </div>

        </div>

        <nav>

            <ul>

                <li>
                    <a href="<?= BASE_URL ?>/dashboard">
                        📊 Dashboard
                    </a>
                </li>

                <li>
                    <a href="<?= BASE_URL ?>/tasks">
                        ✅ Tugas
                    </a>
                </li>

                <li>
                    <a href="<?= BASE_URL ?>/courses">
                        📚 Mata Kuliah
                    </a>
                </li>

                <li>
                    <a href="<?= BASE_URL ?>/welearn">
                        🔗 Integrasi WeLearn
                    </a>
                </li>

                <li>
                    <a href="<?= BASE_URL ?>/logout">
                        🚪 Logout
                    </a>
                </li>

            </ul>

        </nav>

    </aside>

    <!-- MAIN -->
    <main class="main-content">

        <div class="topbar">

            <h1>WeLearn Task Management</h1>

            <div class="profile">

                <div class="avatar">
                    <?= strtoupper(substr($_SESSION['user']['name'],0,1)) ?>
                </div>

                <span>
                    <?= $_SESSION['user']['name'] ?>
                </span>

            </div>

        </div>

        <div class="content">

            <?= $content ?>

        </div>

    </main>

</div>

</body>
</html>