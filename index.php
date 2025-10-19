<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Biodata</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 40px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .container {
            max-width: 500px;
            background: #fff;
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin: 0 auto;
        }

        label {
            font-weight: bold;
            color: #444;
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            border-color: #003268ff;
            outline: none;
        }

        input[type="radio"] {
            margin-right: 5px;
        }

        .radio-group {
            margin-bottom: 15px;
        }

        input[type="submit"] {
            width: 100%;
            background-color: #0053acff;
            color: white;
            border: none;
            padding: 10px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #00356dff;
        }

        .judul h1 {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            text-align: left;
        }

        hr {
            margin: 30px 0;
            border: 0;
            border-top: 2px solid #eee;
        }

        .result {
            max-width: 500px;
            background: #ffffff;
            padding: 20px 25px;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
            margin: 20px auto;
        }

        .result h2 {
            color: #007bff;
            border-bottom: 2px solid #000000ff;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }

        .result p {
            margin: 5px ;
            color: #333;
            padding: 2px ;
        }

        strong {
            color: #555;
        }
    </style>
</head>

<body>

    <h1>Formulir Biodata</h1>

    <div class="container">
        <span class="judul">
            <h1>Form Input Biodata :</h1>
        </span>
        <form method="POST">
            <label>Nama Lengkap:</label>
            <input type="text" name="nama_lengkap" required>

            <label>NIS:</label>
            <input type="number" name="nis" required>

            <label>Jenis Kelamin:</label><br>
            <div class="radio-group">
                <label><input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki</label>
                <label><input type="radio" name="jenis_kelamin" value="Perempuan" required> Perempuan</label>
            </div>

            <label>Alamat:</label>
            <textarea name="alamat" rows="3" required></textarea>

            <label>Agama:</label>
            <select name="agama" required>
                <option value="">-- Pilih Agama --</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
            </select>

            <input type="submit" name="btn_submit" value="Kirim">
        </form>
    </div>

    <?php
    if (isset($_POST['btn_submit'])) {
        $nama = $_POST['nama_lengkap'];
        $nis = $_POST['nis'];
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $alamat = $_POST['alamat'];
        $agama = $_POST['agama'];

        echo "<div class='result'>";
        echo "<h2>Hasil Input Biodata</h2>";
        echo "<p><strong>Nama Lengkap:</strong> $nama</p>";
        echo "<p><strong>NIS:</strong> $nis</p>";
        echo "<p><strong>Jenis Kelamin:</strong> $jenis_kelamin</p>";
        echo "<p><strong>Alamat:</strong> $alamat</p>";
        echo "<p><strong>Agama:</strong> $agama</p>";
        echo "</div>";
    }
    ?>

</body>

</html>