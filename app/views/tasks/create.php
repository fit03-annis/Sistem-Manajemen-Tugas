<h1>Tambah Tugas</h1>

<form action="/tasks/store" method="POST">

    <div>
        <label>Judul Tugas</label>
        <br>
        <input type="text" name="title" required>
    </div>

    <br>

<div>
    <label>Mata Kuliah</label>
    <br>

    <select name="course_id" required>

        <?php foreach ($courses as $course): ?>

            <option value="<?= $course['id'] ?>">
                <?= $course['course_name'] ?>
            </option>

        <?php endforeach; ?>

    </select>
</div>

<br>

    <div>
        <label>Deskripsi</label>
        <br>
        <textarea name="description"></textarea>
    </div>

    <br>

    <div>
        <label>Deadline</label>
        <br>
        <input type="datetime-local" name="deadline" required>
    </div>

    <br>

    <button type="submit">
        Simpan
    </button>

</form>