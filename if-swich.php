<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator swich</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
            text-align: center;
            width: 300px;
        }
        input, select, button {
            margin: 10px 0;
            padding: 10px;
            width: 90%;
            border: 1px solid #2c09d7ff;
            border-radius: 5px;
        }
        button {
            background-color: #28a745;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator swich</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="masukan angka1" required><br>
            <input type="number" name="angka2" placeholder="masukan angka2" required><br>
            <select name="operasi" required>
                <option value="">Pilih Operator</option>
                <option value="+">Tambah (+)</option>
                <option value="-">Kurang (-)</option>
                <option value="*">Kali (x)</option>
                <option value="/">Bagi (/)</option>
            </select><br>
            <button type="submit">Hitung</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $angka1 = $_POST['angka1'];
            $angka2 = $_POST['angka2'];
            $op = $_POST['operasi'];
            $hasil = "";

            switch ($op) {
                case "+":
                    $hasil = $angka1 + $angka2;
                    break;
                case "-":
                    $hasil = $angka1 - $angka2;
                    break;
                case "*":
                    $hasil = $angka1 * $angka2;
                    break;
                case "/":
                    if ($angka2 != 0) {
                        $hasil = $angka1 / $angka2;
                    } else {
                        $hasil = "Error: Tidak bisa dibagi 0!";
                    }
                    break;
                default:
                    $hasil = "Operator tidak valid!";
                    break;
            }

            echo "<h3>Hasil: $hasil</h3>";
        }
        ?>
    </div>
</body>
</html>