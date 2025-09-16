<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Scientific Calculator</title>
    <link rel="stylesheet" href="css/inba.css">
    <style>
        .animated-home-button {
 font-weight: bold;
      color: white;
      border-radius: 2rem;
      cursor: pointer;
      width: 100px;
      height: 5px;
      border: none;
      background-color: #3653f8;
      display: flex;
      justify-content: center;
      align-items: center;
      position: absolute;
      top: 20px;
      left: 20px;
      text-decoration: none;
      overflow: hidden;
      z-index: 100;
}

.animated-home-button .span-mother {
  display: flex;
}

.animated-home-button:hover .span-mother {
  position: absolute;
}

.animated-home-button:hover .span-mother span {
  transform: translateY(1.2em);
}

.animated-home-button .span-mother span:nth-child(1) { transition: 0.2s; }
.animated-home-button .span-mother span:nth-child(2) { transition: 0.3s; }
.animated-home-button .span-mother span:nth-child(3) { transition: 0.4s; }
.animated-home-button .span-mother span:nth-child(4) { transition: 0.5s; }

.animated-home-button .span-mother2 {
  display: flex;
  position: absolute;
}

.animated-home-button .span-mother2 span {
  transform: translateY(-1.2em);
}

.animated-home-button:hover .span-mother2 span {
  transform: translateY(0);
}

.animated-home-button .span-mother2 span:nth-child(1) { transition: 0.2s; }
.animated-home-button .span-mother2 span:nth-child(2) { transition: 0.3s; }
.animated-home-button .span-mother2 span:nth-child(3) { transition: 0.4s; }
.animated-home-button .span-mother2 span:nth-child(4) { transition: 0.5s; }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            height: 100vh;
            padding-top: 40px;
        }

        a {
            position: absolute;
            top: 20px;
            left: 20px;
            background: #007BFF;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            background: #0056b3;
        }

        .calculator {
            background: #000;
            padding: 20px;
            border-radius: 30px;
            width: 350px;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
        }

        #display {
            width: 100%;
            padding: 20px;
            font-size: 32px;
            text-align: right;
            background: black;
            border: none;
            color: white;
            margin-bottom: 20px;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        .btn {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            font-size: 22px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn.number {
            background: #333;
            color: white;
        }

        .btn.operator {
            background: #f1a33c;
            color: white;
        }

        .btn.function {
            background: #a5a5a5;
            color: black;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .btn.zero {
            width: 150px;
            border-radius: 40px;
            text-align: left;
            padding-left: 25px;
        }

        @media (max-width: 400px) {
            .calculator {
                width: 95%;
            }

            .btn {
                width: 60px;
                height: 60px;
                font-size: 18px;
            }

            .btn.zero {
                width: 130px;
            }
        }
    </style>
    <script>
        function insert(val) {
            document.getElementById('display').value += val;
        }

        function clearDisplay() {
            document.getElementById('display').value = '';
        }

        function calculate() {
            try {
                document.getElementById('display').value = eval(document.getElementById('display').value);
            } catch {
                document.getElementById('display').value = 'Error';
            }
        }

        function sqrt() {
            let val = parseFloat(document.getElementById('display').value);
            document.getElementById('display').value = Math.sqrt(val);
        }

        function sin() {
            let val = parseFloat(document.getElementById('display').value);
            document.getElementById('display').value = Math.sin(val * Math.PI / 180).toFixed(4);
        }

        function cos() {
            let val = parseFloat(document.getElementById('display').value);
            document.getElementById('display').value = Math.cos(val * Math.PI / 180).toFixed(4);
        }

        function tan() {
            let val = parseFloat(document.getElementById('display').value);
            document.getElementById('display').value = Math.tan(val * Math.PI / 180).toFixed(4);
        }

        document.addEventListener("keydown", function (e) {
            const key = e.key;
            const allowed = ['0','1','2','3','4','5','6','7','8','9','.','+','-','*','/','%'];

            if (allowed.includes(key)) {
                insert(key);
            } else if (key === 'Enter') {
                calculate();
            } else if (key === 'Backspace' || key === 'c' || key === 'C' || key === 'Escape') {
                clearDisplay();
            }
        });
    </script>
</head>
<body>
    <a href="index.php" class="animated-home-button">
  <span class="span-mother">
    <span>B</span><span>A</span><span>C</span><span>K</span>
  </span>
  <span class="span-mother2">
    <span>H</span><span>o</span><span>m</span><span>e</span>
  </span>
</a>

    <div class="calculator">
        <input type="text" id="display" readonly />
        <div class="buttons">
            <button class="btn function" onclick="clearDisplay()">C</button>
            <button class="btn function" onclick="insert('%')">%</button>
            <button class="btn function" onclick="sqrt()">√</button>
            <button class="btn operator" onclick="insert('/')">÷</button>

            <button class="btn number" onclick="insert('7')">7</button>
            <button class="btn number" onclick="insert('8')">8</button>
            <button class="btn number" onclick="insert('9')">9</button>
            <button class="btn operator" onclick="insert('*')">×</button>

            <button class="btn number" onclick="insert('4')">4</button>
            <button class="btn number" onclick="insert('5')">5</button>
            <button class="btn number" onclick="insert('6')">6</button>
            <button class="btn operator" onclick="insert('-')">−</button>

            <button class="btn number" onclick="insert('1')">1</button>
            <button class="btn number" onclick="insert('2')">2</button>
            <button class="btn number" onclick="insert('3')">3</button>
            <button class="btn operator" onclick="insert('+')">+</button>

            <button class="btn number zero" onclick="insert('0')">0</button>
            <button class="btn number" onclick="insert('.')">.</button>
            <button class="btn operator" onclick="calculate()">=</button>

            <button class="btn function" onclick="sin()">sin</button>
            <button class="btn function" onclick="cos()">cos</button>
            <button class="btn function" onclick="tan()">tan</button>
        </div>
    </div>
</body>
</html>
