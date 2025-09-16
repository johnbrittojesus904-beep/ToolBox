<!-- Save as: currency_converter.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>💱 Currency Converter</title>
    <link rel="stylesheet" href="css/inba.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f3f6;
            padding: 40px 0;
            text-align: center;
        }

        .converter-box {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        select, input, button {
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        .result {
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
            color: #007BFF;
        }

        .date-info {
            color: #555;
            margin-top: 10px;
            font-size: 14px;
        }

        .animated-home-button {
            font-weight: bold;
            color: white;
            border-radius: 2rem;
            cursor: pointer;
            width: 100px;
            height: 25px;
            border: none;
            background-color: #3653f8;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            text-decoration: none;
            overflow: hidden;
            margin: 0 auto 40px;
        }

        .animated-home-button .span-mother { display: flex; }
        .animated-home-button:hover .span-mother { position: absolute; }
        .animated-home-button:hover .span-mother span { transform: translateY(1.2em); }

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
    </style>
</head>
<body>

<!-- Home Button -->
<a href="index.php" class="animated-home-button">
    <span class="span-mother"><span>B</span><span>A</span><span>C</span><span>K</span></span>
    <span class="span-mother2"><span>H</span><span>o</span><span>m</span><span>e</span></span>
</a>

<div class="converter-box">
    <h2>💱 Currency Converter</h2>
    <form onsubmit="convertCurrency(); return false;">
        <input type="number" id="amount" placeholder="Enter amount" required>

        <select id="from">
            <!-- From Currencies (same as 'to' list) -->
            <!-- Include 30 countries -->
        </select>

        <select id="to">
            <!-- To Currencies (same as 'from') -->
            <!-- Will be filled by JavaScript -->
        </select>

        <button type="submit">Convert</button>
    </form>

    <div class="result" id="result"></div>
    <div class="date-info" id="dateInfo"></div>
</div>

<script>
const currencies = [
    { code: "USD", name: "US Dollar" },
    { code: "INR", name: "Indian Rupee" },
    { code: "EUR", name: "Euro" },
    { code: "GBP", name: "British Pound" },
    { code: "JPY", name: "Japanese Yen" },
    { code: "AUD", name: "Australian Dollar" },
    { code: "CAD", name: "Canadian Dollar" },
    { code: "SGD", name: "Singapore Dollar" },
    { code: "CHF", name: "Swiss Franc" },
    { code: "CNY", name: "Chinese Yuan" },
    { code: "ZAR", name: "South African Rand" },
    { code: "NZD", name: "New Zealand Dollar" },
    { code: "SEK", name: "Swedish Krona" },
    { code: "NOK", name: "Norwegian Krone" },
    { code: "RUB", name: "Russian Ruble" },
    { code: "BRL", name: "Brazilian Real" },
    { code: "MXN", name: "Mexican Peso" },
    { code: "HKD", name: "Hong Kong Dollar" },
    { code: "KRW", name: "South Korean Won" },
    { code: "IDR", name: "Indonesian Rupiah" },
    { code: "TRY", name: "Turkish Lira" },
    { code: "SAR", name: "Saudi Riyal" },
    { code: "AED", name: "UAE Dirham" },
    { code: "THB", name: "Thai Baht" },
    { code: "MYR", name: "Malaysian Ringgit" },
    { code: "PHP", name: "Philippine Peso" },
    { code: "EGP", name: "Egyptian Pound" },
    { code: "PLN", name: "Polish Zloty" },
    { code: "TWD", name: "Taiwan Dollar" },
    { code: "DKK", name: "Danish Krone" }
];

// Populate dropdowns
function populateDropdowns() {
    const from = document.getElementById("from");
    const to = document.getElementById("to");

    currencies.forEach(cur => {
        const opt1 = new Option(`${cur.name} (${cur.code})`, cur.code);
        const opt2 = new Option(`${cur.name} (${cur.code})`, cur.code);
        from.appendChild(opt1);
        to.appendChild(opt2);
    });

    from.value = "USD";
    to.value = "INR";
}

function convertCurrency() {
    const amount = parseFloat(document.getElementById("amount").value);
    const from = document.getElementById("from").value;
    const to = document.getElementById("to").value;

    if (from === to) {
        document.getElementById("result").innerText = `Same currency: ${amount}`;
        document.getElementById("dateInfo").innerText = "";
        return;
    }

    fetch(`https://api.exchangerate-api.com/v4/latest/${from}`)
        .then(res => res.json())
        .then(data => {
            const rate = data.rates[to];
            const converted = (amount * rate).toFixed(2);
            document.getElementById("result").innerText = `${amount} ${from} = ${converted} ${to}`;
            const date = new Date(data.time_last_updated * 1000);
            document.getElementById("dateInfo").innerText = `Last updated: ${date.toLocaleDateString()} ${date.toLocaleTimeString()}`;
        })
        .catch(() => {
            Swal.fire("Error", "Could not fetch currency data", "error");
        });
}

document.addEventListener("DOMContentLoaded", populateDropdowns);
</script>

</body>
</html>
