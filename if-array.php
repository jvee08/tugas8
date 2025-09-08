<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator ARRAY MAP</title>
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
            width: 320px;
        }
        input, button {
            margin: 10px 0;
            padding: 10px;
            width: 90%;
            border: 1px solid #ccc;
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
        .hasil {
            margin-top: 15px;
            padding: 10px;
            background: #f0f0f0;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Kalkulator array</h2>
        <form method="post">
            <input type="text" name="angka" placeholder="Angka dipisah koma (2,4,6)" required><br>
            <input type="text" name="operasi" placeholder="Operator (+5, *2, dll)" required><br>
            <button type="submit">Proses</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $angka_input = $_POST['angka'];
            $operasi = $_POST['operasi'];
            $angka_array = array_map('trim', explode(',', $angka_input));
            $op = substr($operasi, 0, 1); // ambil simbol (+, -, *, /)
            $nilai = substr($operasi, 1); // ambil angka setelah simbol

            // Proses array pakai array_map
            $hasil = array_map(function($num) use ($op, $nilai) {
                switch ($op) {
                    case '+': return $num + $nilai;
                    case '-': return $num - $nilai;
                    case '*': return $num * $nilai;
                    case '/': 
                        return ($nilai != 0) ? $num / $nilai : "Error";
                    default: return "Operator salah";
                }
            }, $angka_array);
            echo "<div class='hasil'><b>Hasil:</b> " . implode(", ", $hasil) . "</div>";
        }
        ?>
    </div>
</body>
</html>