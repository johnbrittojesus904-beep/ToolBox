<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Basic Year Calendar</title>
    <style>
        /* Home Button Style */
        .animated-home-button {
            font-weight: bold;
            color: white;
            border-radius: 2rem;
            cursor: pointer;
            width: 100px;
            height: 26px;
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
            z-index: 1000;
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

        /* Page Styles */
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 80px 20px 20px 20px; /* Top padding adjusted to not overlap button */
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .year-select {
            text-align: center;
            margin-bottom: 30px;
        }

        .year-select select {
            padding: 8px 12px;
            font-size: 16px;
            border-radius: 5px;
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .month {
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .month h3 {
            text-align: center;
            margin-top: 0;
            color: #007bff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #007bff;
            color: white;
            padding: 6px;
            font-size: 14px;
        }

        td {
            height: 120px;
            vertical-align: top;
            border: 1px solid #ddd;
            padding: 4px;
            background: #fafafa;
        }

        .cell-wrapper {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .date {
            font-weight: bold;
            font-size: 13px;
            color: #333;
            margin-bottom: 4px;
        }

        .note {
            flex: 1;
            width: 100%;
            resize: none;
            border-radius: 6px;
            border: 1px solid #ccc;
            padding: 6px;
            font-size: 12px;
            font-family: 'Segoe UI', sans-serif;
            background: white;
            box-sizing: border-box;
        }

        @media (max-width: 500px) {
            td {
                height: auto;
            }
        }
    </style>
</head>
<body>

<!-- Animated Home Button -->
<a href="index.php" class="animated-home-button">
  <span class="span-mother">
    <span>B</span><span>a</span><span>c</span><span>k</span>
  </span>
  <span class="span-mother2">
    <span>H</span><span>o</span><span>m</span><span>e</span>
  </span>
</a>

<h2>📅 Basic Year Calendar with Notes</h2>

<div class="year-select">
    <form method="GET">
        <label for="year">Select Year: </label>
        <select name="year" id="year" onchange="this.form.submit()">
            <?php
                $currentYear = date('Y');
                $selectedYear = isset($_GET['year']) ? (int)$_GET['year'] : $currentYear;

                for ($y = $currentYear - 3; $y <= $currentYear + 3; $y++) {
                    $selected = ($y == $selectedYear) ? 'selected' : '';
                    echo "<option value='$y' $selected>$y</option>";
                }
            ?>
        </select>
    </form>
</div>

<div class="calendar-grid">
<?php
for ($month = 1; $month <= 12; $month++) {
    $monthName = date('F', mktime(0, 0, 0, $month, 10));
    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $selectedYear);
    $firstDay = date('w', strtotime("$selectedYear-$month-01"));

    echo "<div class='month'>";
    echo "<h3>$monthName $selectedYear</h3>";
    echo "<table>";
    echo "<tr><th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th></tr><tr>";

    for ($i = 0; $i < $firstDay; $i++) {
        echo "<td></td>";
    }

    for ($day = 1; $day <= $daysInMonth; $day++) {
        echo "<td>
                <div class='cell-wrapper'>
                    <div class='date'>$day</div>
                    <textarea class='note' placeholder='Note...'></textarea>
                </div>
              </td>";
        if (($day + $firstDay) % 7 == 0) echo "</tr><tr>";
    }

    $remaining = (7 - (($daysInMonth + $firstDay) % 7)) % 7;
    for ($i = 0; $i < $remaining; $i++) {
        echo "<td></td>";
    }

    echo "</tr></table></div>";
}
?>
</div>

</body>
</html>
