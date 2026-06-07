<h1>Edit Tugas</h1>

<form action="/tasks/update" method="POST">

    <input
        type="hidden"
        name="id"
        value="<?= $task['id'] ?>"
    >

    <div>
        <label>Judul</label>
        <br>

        <input
            type="text"
            name="title"
            value="<?= $task['title'] ?>"
            required
        >
    </div>

    <br>

    <div>
        <label>Deskripsi</label>
        <br>

        <textarea name="description"><?= $task['description'] ?></textarea>
    </div>

    <br>

    <div>
        <label>Deadline</label>
        <br>

        <input
            type="datetime-local"
            name="deadline"
            value="<?= date('Y-m-d\TH:i', strtotime($task['deadline'])) ?>"
            required
        >
    </div>

    <br>

    <button type="submit">
        Update
    </button>

</form>