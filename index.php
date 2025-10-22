<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Biodata</title>
    <style>
        body {
            position: relative;
            background-color: #f4f6f8;
            overflow: hidden;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 10px 0;
        }

        body::before,
        body::after {
            content: "";
            position: absolute;
            top: 0;
            width: 300px;
            height: 100%;
            background: linear-gradient(180deg, #d0e6ff, #f4f6f8);
            z-index: 0;
            border-radius: 50% 50% 0 0;
        }

        body::before {
            left: -150px;
        }

        body::after {
            right: -150px;
        }

        h1 {
            text-align: center;
            color: #333;
            position: relative;
            z-index: 2;
        }

        .main-wrapper {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 40px;
            position: relative;
            margin-top: 40px;
            z-index: 2;
        }

        .side-column {
            display: flex;
            flex-direction: column;
            gap: 25px;
            align-items: center;
        }

        .side-image {
            width: 220px;
            height: auto;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }



        .bottom-img {
            transform: translateX(100px);
        }

        .right-img {
            transform: translateX(-100px);
        }

        /*  Kotak Form */
        .container {
            max-width: 500px;
            width: 100%;
            background: #fff;
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .judul h1 {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            text-align: left;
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

        .result {
            background: #ffffff;
            padding: 10px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            position: relative;
            margin-top: 20px;
            z-index: 2;
        }


        .result h2 {
            color: #007bff;
            border-bottom: 2px solid #000000ff;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }

        .result p {
            margin: 5px;
            color: #333;
            padding: 2px;
        }

        strong {
            color: #555;
        }

        /* responsif */
        @media (max-width: 900px) {
            .main-wrapper {
                flex-direction: column;
                align-items: center;
            }

            .side-column {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
            }

            .side-image {
                width: 150px;
            }
        }
    </style>
</head>

<body>
    <div class="main-wrapper">
        <!-- Kolom Kiri -->
        <div class="side-column">
            <!-- ini yang atas atas -->
            <img src="img1.jpeg" alt="Dekorasi kiri atas" class="side-image">
            <!-- ini yang bawah -->
            <img src="img2.jpeg" alt="Dekorasi kiri bawah" class="side-image right-img">
        </div>

        <!-- Formulir -->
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

        </div>

        <div class="side-column">
            <!-- ini yang atas -->
            <img src="image.jpeg" alt="Dekorasi kanan atas" class="side-image">

            <!-- ini yang bawah -->
            <img src="image1.jpeg" alt="Dekorasi kanan bawah" class="side-image bottom-img">
        </div>
    </div>

</body>

</html>