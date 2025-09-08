<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator IF ELSE IF</title>
    <style>
        body {
            background-color: #230353ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
            text-align: center;
            width: 300px;
        }
        h2 {
            margin-bottom: 20px;
        }
        input, select, button {
            margin: 8px 0;
            padding: 10px;
            width: 90%;
            border: 1px solid #e0ad15ff;
            border-radius: 5px;
        }
        button {
            background-color: #28a745;
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
        .hasil {
            margin-top: 15px;
            padding: 10px;
            background: #c8cb02ff;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Kalkulator else</h2>
        <form method="post">
            <input type="number" name="angka1" placeholder="masukan angka1" required><br>
            <input type="number" name="angka2" placeholder="masukan angka2" required><br>
            <select name="operasi" required>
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

            if ($op == "+") {
                $hasil = $angka1 + $angka2;
            } elseif ($op == "-") {
                $hasil = $angka1 - $angka2;
            } elseif ($op == "*") {
                $hasil = $angka1 * $angka2;
            } elseif ($op == "/") {
                if ($angka2 != 0) {
                    $hasil = $angka1 / $angka2;
                } else {
                    $hasil = "Error: Tidak bisa dibagi 0!";
                }
            } else {
                $hasil = "Operator tidak valid!";
            }

            echo "<div class='hasil'>Hasil: $hasil</div>";
        }
        ?>
    </div>

</body>
</html>