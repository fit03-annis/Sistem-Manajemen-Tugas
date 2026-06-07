<h1>Mata Kuliah</h1>

<a href="/courses/create">
    + Tambah Mata Kuliah
</a>

<br><br>

<table border="1" cellpadding="10">

    <tr>
        <th>Mata Kuliah</th>
        <th>Dosen</th>
    </tr>

    <?php foreach ($courses as $course): ?>

        <tr>

            <td>
                <?= $course['course_name'] ?>
            </td>

            <td>
                <?= $course['lecturer_name'] ?>
            </td>

        </tr>

    <?php endforeach; ?>

</table>