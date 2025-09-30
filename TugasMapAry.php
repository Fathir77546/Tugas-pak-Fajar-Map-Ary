<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Generate Table Input Siswa</title>
</head>
<body>
    <h2>Form Input Data Siswa</h2>

    <!-- Step 1: Input jumlah siswa -->
    <form method="post">
        <label>Masukkan Jumlah Siswa: </label>
        <input type="number" name="jumlah" min="1" required>
        <button type="submit" name="buat_table">Buat Table</button>
    </form>
    <hr>

    <?php
    // Jika tombol "Buat Table" ditekan
    if (isset($_POST['buat_table'])) {
        $jumlah = $_POST['jumlah'];

        echo "<form method='post'>";
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr>
                <th>No</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Alamat</th>
              </tr>";

        // Generate baris input sesuai jumlah siswa
        for ($i = 1; $i <= $jumlah; $i++) {
            echo "<tr>
                    <td>$i</td>
                    <td><input type='text' name='nama[]' placeholder='Nama Siswa $i' required></td>
                    <td><input type='number' name='umur[]' placeholder='Umur' required></td>
                    <td><input type='text' name='alamat[]' placeholder='Alamat' required></td>
                  </tr>";
        }

        echo "</table>";
        // Hidden input untuk membawa data jumlah
        echo "<input type='hidden' name='jumlah' value='$jumlah'>";
        echo "<br><button type='submit' name='simpan'>Simpan Data</button>";
        echo "</form>";
    }

    // Step 2: Proses simpan dan tampilkan hasil
    if (isset($_POST['simpan'])) {
        $nama   = $_POST['nama'];
        $umur   = $_POST['umur'];
        $alamat = $_POST['alamat'];

        // Gabungkan semua data per baris menggunakan array_map
        $data_siswa = array_map(
            function($n, $u, $a) {
                return [
                    'nama'   => htmlspecialchars($n),
                    'umur'   => htmlspecialchars($u),
                    'alamat' => htmlspecialchars($a)
                ];
            },
            $nama,
            $umur,
            $alamat
        );

        // Tampilkan hasil
        echo "<h3>Data Siswa:</h3>";
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr>
                <th>No</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Alamat</th>
              </tr>";

        foreach ($data_siswa as $index => $siswa) {
            echo "<tr>
                    <td>" . ($index + 1) . "</td>
                    <td>{$siswa['nama']}</td>
                    <td>{$siswa['umur']}</td>
                    <td>{$siswa['alamat']}</td>
                  </tr>";
        }
        echo "</table>";
    }
    ?>
</body>
</html>