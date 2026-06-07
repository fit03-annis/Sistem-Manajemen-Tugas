<h1>Daftar Tugas</h1>

<href="<?= BASE_URL ?>/tasks/create"
</a>

<br><br>

<table class="task-table">

    <thead>
        <tr>
            <th>Mata Kuliah</th>
            <th>Judul</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

        <?php foreach ($tasks as $task): ?>

            <tr>

                <td>
                    <?= $task['course_name'] ?>
                </td>

                <td>
                    <?= $task['title'] ?>
                </td>

                <td>
                    <?= $task['deadline'] ?>
                </td>

                <td>

                    <?php if ($task['status'] == 'completed'): ?>

                        <span class="badge-done">
                            Selesai
                        </span>

                    <?php else: ?>

                        <span class="badge-pending">
                            Pending
                        </span>

                    <?php endif; ?>

                </td>

                <td>

                    <a
                        href="<?= BASE_URL ?>/tasks/complete?id=<?= $task['id'] ?>"
                        class="btn-complete"
                    >
                        Selesai
                    </a>

                    <a
                        hhref="<?= BASE_URL ?>/tasks/edit?id=<?= $task['id'] ?>"
                        class="btn-edit"
                    >
                        Edit
                    </a>

                    <a
                        href="<?= BASE_URL ?>/tasks/delete?id=<?= $task['id'] ?>"
                        class="btn-delete"
                        onclick="return confirm('Hapus tugas ini?')"
                    >
                        Hapus
                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

    </tbody>

</table>

/* =========================
   STATUS BADGE FIX
========================= */

.badge-pending,
.badge-done {
    display: inline-block;
    min-width: 75px;
    text-align: center;
    white-space: nowrap;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

td:nth-child(4) {
    min-width: 100px;
}