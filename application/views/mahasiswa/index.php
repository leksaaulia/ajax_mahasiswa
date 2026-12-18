
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Management</title>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: #0b1120;
    color: #e5eaf5;
    min-height: 100vh;
    padding: 45px 20px;
}

.container {
    max-width: 850px;
    margin: auto;
}

.header {
    background: #151f33;
    border: 1px solid #263752;
    padding: 35px;
    border-radius: 18px;
    margin-bottom: 25px;
}

.header span {
    color: #38bdf8;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 2px;
}

.header h1 {
    font-size: 30px;
    margin: 12px 0 8px;
}

.header p {
    color: #94a3b8;
    font-size: 14px;
}

.card {
    background: #151f33;
    border: 1px solid #263752;
    padding: 28px;
    border-radius: 16px;
    margin-bottom: 22px;
}

.card h2 {
    font-size: 19px;
    margin-bottom: 8px;
}

.subtitle {
    color: #94a3b8;
    font-size: 13px;
    margin-bottom: 22px;
}

.search {
    display: flex;
    gap: 12px;
}

input {
    width: 100%;
    padding: 14px;
    background: #0b1528;
    border: 1px solid #33445f;
    color: #fff;
    border-radius: 9px;
    outline: none;
    font-size: 14px;
    margin-bottom: 18px;
}

input:focus {
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56,189,248,.12);
}

input::placeholder {
    color: #64748b;
}

.search input {
    margin-bottom: 0;
}

.form-group label {
    display: block;
    font-size: 13px;
    color: #cbd5e1;
    margin-bottom: 8px;
}

button {
    background: #0284c7;
    color: white;
    border: none;
    padding: 13px 22px;
    border-radius: 9px;
    cursor: pointer;
    font-weight: 600;
    transition: .2s;
    white-space: nowrap;
}

button:hover {
    background: #0ea5e9;
    transform: translateY(-1px);
}

#formUpdate {
    display: none;
}

#pesan {
    margin-top: 18px;
    font-size: 14px;
    color: #38bdf8;
    font-weight: 600;
}

.footer {
    text-align: center;
    color: #64748b;
    font-size: 12px;
    margin-top: 30px;
}

@media(max-width: 550px) {
    .search {
        flex-direction: column;
    }
    .header {
        padding: 25px;
    }
}
</style>
</head>

<body>
<div class="container">

    <div class="header">
        <span>STUDENT PORTAL</span>
        <h1>Student Management</h1>
        <p>Search, manage, and update student information.</p>
    </div>

    <div class="card">
        <h2>Search Student</h2>
        <p class="subtitle">Masukkan ID mahasiswa untuk menemukan data.</p>

        <div class="search">
            <input type="number" id="id" placeholder="Masukkan ID mahasiswa">
            <button type="button" id="cari">Cari Data</button>
        </div>
    </div>

    <div class="card" id="formUpdate">
        <h2>Edit Student Data</h2>
        <p class="subtitle">Perbarui informasi mahasiswa di bawah ini.</p>

        <form id="formEdit">
            <input type="hidden" id="id_update" name="id">

            <div class="form-group">
                <label>NIM</label>
                <input type="text" id="nim" name="nim" required>
            </div>

            <div class="form-group">
                <label>Nama Mahasiswa</label>
                <input type="text" id="nama" name="nama" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <button type="submit">Simpan Perubahan</button>
        </form>

        <div id="pesan"></div>
    </div>

    <div class="footer">
        © 2026 Student Management | CodeIgniter 3 + AJAX
    </div>

</div>

<script>
$(document).ready(function() {

    $('#cari').click(function() {
        let id = $('#id').val();

        if (id == '') {
            alert('Masukkan ID mahasiswa!');
            return;
        }

        $.ajax({
            url: "http://localhost/ajax_mahasiswa/index.php/mahasiswa/get_mahasiswa/" + id,
            type: "GET",
            dataType: "json",

            success: function(data) {
                if (data && data.id) {
                    $('#id_update').val(data.id);
                    $('#nim').val(data.nim);
                    $('#nama').val(data.nama);
                    $('#email').val(data.email);

                    $('#formUpdate').slideDown();
                    $('#pesan').html('');
                } else {
                    $('#formUpdate').hide();
                    alert('Data tidak ditemukan!');
                }
            },

            error: function(xhr) {
                alert('Gagal mengambil data: ' + xhr.status);
            }
        });
    });

    $('#formEdit').submit(function(e) {
        e.preventDefault();

        $.ajax({
            url: "http://localhost/ajax_mahasiswa/index.php/mahasiswa/update",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",

            success: function(response) {
                $('#pesan').text(response.pesan);
            },

            error: function(xhr) {
                alert('Gagal update: ' + xhr.status);
            }
        });
    });

});
</script>

</body>
</html>
