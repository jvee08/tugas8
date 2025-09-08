<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator Eval</title>
  <style>
    body {
      background: #1e293b;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .calc {
      background: #0f172a;
      border-radius: 16px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.5);
      padding: 20px;
      width: 280px;
    }
    #display {
      width: 100%;
      height: 60px;
      border: none;
      border-radius: 10px;
      font-size: 24px;
      text-align: right;
      padding: 10px;
      margin-bottom: 15px;
      background: #1e293b;
      color: #f8fafc;
    }
    .buttons {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 10px;
    }
    button {
      padding: 18px;
      font-size: 18px;
      border: none;
      border-radius: 10px;
      background: #334155;
      color: #f8fafc;
      cursor: pointer;
      transition: background 0.2s;
    }
    button:hover {
      background: #095dd3ff;
    }
    .op { color: #38bdf8; }
    .eq { background: #22c55e; }
    .clr { background: #ef4444; }
  </style>
</head>
<body>
  <div class="calc">
    <input type="text" id="display" disabled>
    <div class="buttons">
      <button onclick="clearDisplay()" class="clr">AC</button>
      <button onclick="delChar()">DEL</button>
      <button onclick="appendValue('%')">%</button>
      <button onclick="appendValue('/') " class="op">÷</button>

      <button onclick="appendValue('7')">7</button>
      <button onclick="appendValue('8')">8</button>
      <button onclick="appendValue('9')">9</button>
      <button onclick="appendValue('*')" class="op">x</button>

      <button onclick="appendValue('4')">4</button>
      <button onclick="appendValue('5')">5</button>
      <button onclick="appendValue('6')">6</button>
      <button onclick="appendValue('-')" class="op">-</button>

      <button onclick="appendValue('1')">1</button>
      <button onclick="appendValue('2')">2</button>
      <button onclick="appendValue('3')">3</button>
      <button onclick="appendValue('+')" class="op">+</button>

      <button onclick="appendValue('0')">0</button>
      <button onclick="appendValue('.')">.</button>
      <button onclick="calculate()" class="eq" colspan="2">=</button>
    </div>
  </div>

  <script>
    const display = document.getElementById('display');

    function appendValue(val) {
      display.value += val;
    }
    function clearDisplay() {
      display.value = '';
    }
    function delChar() {
      display.value = display.value.slice(0, -2);
    }
    function calculate() {
      try {
        let expr = display.value.replace(/%/g, "/100");
        display.value = eval(expr);
      } catch {
        display.value = "Error";
      }
    }
  </script>
</body>
</html>
