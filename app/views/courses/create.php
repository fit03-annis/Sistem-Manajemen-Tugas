<h1>Tambah Mata Kuliah</h1>

<form action="/courses/store" method="POST">

    <div>
        <label>Nama Mata Kuliah</label>
        <br>

        <input
            type="text"
            name="course_name"
            required
        >
    </div>

    <br>

    <div>
        <label>Nama Dosen</label>
        <br>

        <input
            type="text"
            name="lecturer_name"
            required
        >
    </div>

    <br>

    <button type="submit">
        Simpan
    </button>

</form>