<h1>Dashboard</h1>

<p>
    Selamat datang,
    <b><?= $_SESSION['user']['name'] ?></b>
</p>

<div class="cards">

    <div class="card">
        <h3>Total Tugas</h3>
        <p><?= $totalTasks ?></p>
    </div>

    <div class="card">
        <h3>Tugas Selesai</h3>
        <p><?= $completedTasks ?></p>
    </div>

    <div class="card">
        <h3>Tugas Pending</h3>
        <p><?= $pendingTasks ?></p>
    </div>

    <div class="card">
        <h3>Overdue</h3>
        <p><?= $overdueTasks ?></p>
    </div>

    <div class="card">
        <h3>Deadline Hari Ini</h3>
        <p><?= $todayTasks ?></p>
    </div>

</div>