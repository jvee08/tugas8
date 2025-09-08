<?php
function tambah($a, $b){ return $a + $b; }
function kurang($a, $b){ return $a - $b; }
function kali($a, $b){ return $a * $b; }
function bagi($a, $b){ return $b != 0 ? $a / $b : "Error: Tidak bisa dibagi 0"; }

$hasil = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op = $_POST['operasi'];

    if ($op == "tambah") $hasil = tambah($angka1, $angka2);
    elseif ($op == "kurang") $hasil = kurang($angka1, $angka2);
    elseif ($op == "kali") $hasil = kali($angka1, $angka2);
    elseif ($op == "bagi") $hasil = bagi($angka1, $angka2);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator function</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #1e3c72, #2a5298);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .kalkulator {
            background: #fff;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
            width: 320px;
            text-align: center;
        }
        .kalkulator h2 {
            margin-bottom: 20px;
            color: #2a5298;
        }
        .kalkulator input, 
        .kalkulator select, 
        .kalkulator button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            font-size: 16px;
            border: 2px solid #2a5298;
            border-radius: 8px;
        }
        .kalkulator button {
            background: #2a5298;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        .kalkulator button:hover {
            background: #1e3c72;
        }
        .hasil {
            margin-top: 20px;
            padding: 12px;
            font-size: 18px;
            font-weight: bold;
            color: #1e3c72;
            background: #f0f4ff;
            border-radius: 10px;
            border: 1px solid #2a5298;
        }
    </style>
</head>
<body>
    <div class="kalkulator">
        <h2>Kalkulator function</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="Masukkan angka pertama" value="<?php echo isset($angka1) ? $angka1 : ''; ?>" required>
            <input type="number" name="angka2" placeholder="Masukkan angka kedua" value="<?php echo isset($angka2) ? $angka2 : ''; ?>" required>
            <select name="operasi">
                <option value="tambah" <?php if(isset($op) && $op=="tambah") echo "selected"; ?>>Tambah (+)</option>
                <option value="kurang" <?php if(isset($op) && $op=="kurang") echo "selected"; ?>>Kurang (-)</option>
                <option value="kali" <?php if(isset($op) && $op=="kali") echo "selected"; ?>>Kali (×)</option>
                <option value="bagi" <?php if(isset($op) && $op=="bagi") echo "selected"; ?>>Bagi (÷)</option>
            </select>
            <button type="submit">Hitung</button>
        </form>

        <?php if($hasil !== null): ?>
            <div class="hasil">Hasil: <?php echo $hasil; ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
