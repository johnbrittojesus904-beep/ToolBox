<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Toolbox Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      padding-top: 100px;
      background-color: #f4f4f4;
    }

    .navbar {
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 2000;
      background-color: #007bffc4;
      color: white;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 20px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .hamburger {
      cursor: pointer;
    }

    .hamburger svg {
      height: 3em;
      transition: transform 0.6s ease;
    }

    .line {
      fill: none;
      stroke: white;
      stroke-linecap: round;
      stroke-linejoin: round;
      stroke-width: 3;
      transition: stroke-dasharray 0.6s, stroke-dashoffset 0.6s;
    }

    .line-top-bottom {
      stroke-dasharray: 12 63;
    }

    .hamburger.active svg {
      transform: rotate(-45deg);
    }

    .hamburger.active svg .line-top-bottom {
      stroke-dasharray: 20 300;
      stroke-dashoffset: -32.42;
    }

    .navbar-center {
      flex-grow: 1;
      text-align: center;
    }

    .navbar-title,
    .search-box {
      display: inline-block;
      transition: opacity 0.3s ease;
    }

    .navbar-title.hidden,
    .search-box.hidden {
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
    }
    .navbar-title {
  flex-grow: 1;
  text-align: center;
  font-size: 24px;
  transition: opacity 0.3s ease;
}
.navbar-title {
  flex-grow: 1;
  text-align: center;
  font-size: 27px;crease to 36px or 40px if needed */
  font-weight: bold;
  transition: opacity 0.3s ease;
}


    .search-box input {
      padding: 6px 10px;
      font-size: 16px;
      border-radius: 5px;
      border: none;
      outline: none;
    }

    .sidebar {
      position: fixed;
      top: 10px;
      left: -300px;
      width: 250px;
      height: 91%;
      padding: 20px;
      background: rgba(0, 87, 179, 0.48);
      backdrop-filter: blur(10px);
      border-radius: 30px;
      color: white;
      transition: left 0.4s ease-in-out;
      z-index: 1500;
    }

    .sidebar.active {
      left: 10px;
    }

    .sidebar h3 {
      margin-top: 20px;
      border-bottom: 1px solid white;
      padding-bottom: 5px;
    }

    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      margin: 10px 0;
      font-weight: bold;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      padding: 30px;
      max-width: 1000px;
      margin: auto;
    }

    .tool-card {
      background: white;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      text-align: center;
      transition: transform 0.2s ease;
    }

    .tool-card:hover {
      transform: scale(1.03);
    }

    .tool-card a {
      text-decoration: none;
      color: #333;
      font-weight: bold;
      display: inline-block;
      padding: 10px;
    }

    .tool-card a:hover {
      color: white;
      background-color: #007BFF;
      border-radius: 8px;
    }
  </style>
</head>
<body>

  <!-- ✅ NAVBAR -->
  <div class="navbar">
    <div class="hamburger" id="hamburger">
      <svg viewBox="0 0 32 32">
        <path class="line line-top-bottom" d="M27 10 13 10C10.8 10 9 8.2 9 6 9 3.5 10.8 2 13 2 15.2 2 17 3.8 17 6L17 26C17 28.2 18.8 30 21 30 23.2 30 25 28.2 25 26 25 23.8 23.2 22 21 22L7 22"></path>
        <path class="line" d="M7 16 27 16"></path>
      </svg>
    </div>

    <div class="navbar-center">
      <span id="navbar-title" class="navbar-title">📚 Toolbox 📚</span>
      <span class="search-box" id="search-box">
        <input type="text" id="searchInput" placeholder="Search tools..." />
      </span>
    </div>
  </div>

  <!-- ✅ SIDEBAR -->
  <div class="sidebar" id="sidebar"><br><br><br>
    <h3>💰 Money Services</h3>
    <a href="currency_converter.php">💱 Currency Converter</a>
    <a href="reminder.php">⏰ Reminders</a>

    <h3>🧮 Calculators</h3>
    <a href="calculator.php">🧮 Basic Calculator</a>
    <a href="sci_calculator.php">🧪 Scientific Calculator</a>

    <h3>🧹 Maid Services</h3>
    <a href="maid_tracker.php">🧹 Maid Payment Tracker</a>

    <h3>📅 Utilities</h3>
    <a href="calendar.php">📅 Calendar</a>
    <a href="notes.php">📝 Notes</a>
    <a href="period_tracker.php">🩸 Periods Tracker</a>

    <h3>🎨 Editor</h3>
    <a href="canva_editor.php">🎨 Canva Editor</a>
    
  </div>

  <!-- ✅ TOOL GRID -->
  <div class="grid" id="toolGrid">
    <div class="tool-card" data-name="calendar"><a href="calendar.php">📅 Calendar</a></div>
    <div class="tool-card" data-name="basic calculator"><a href="calculator.php">🧮 Basic Calculator</a></div>
    <div class="tool-card" data-name="scientific calculator"><a href="sci_calculator.php">🧪 Scientific Calculator</a></div>
    <div class="tool-card" data-name="notes"><a href="notes.php">📝 Notes</a></div>
    <div class="tool-card" data-name="period tracker"><a href="period_tracker.php">🩸 Periods Tracker</a></div>
    <div class="tool-card" data-name="reminder"><a href="reminder.php">⏰ Reminders</a></div>
    <div class="tool-card" data-name="currency converter"><a href="currency_converter.php">💱 Currency Converter</a></div>
    <div class="tool-card" data-name="maid payment tracker"><a href="maid_tracker.php">🧹 Maid Payment Tracker</a></div>
    <div class="tool-card"><a href="canva_editor.php">🎨 Canva Editor</a></div>

  </div>

  <!-- ✅ SCRIPT -->
  <script>
    const hamburger = document.getElementById("hamburger");
    const sidebar = document.getElementById("sidebar");
    const title = document.getElementById("navbar-title");
    const searchBox = document.getElementById("search-box");
    const searchInput = document.getElementById("searchInput");
    const toolCards = document.querySelectorAll(".tool-card");

    // Toggle Sidebar and Hide Title + Search
    hamburger.addEventListener("click", () => {
      hamburger.classList.toggle("active");
      sidebar.classList.toggle("active");
      title.classList.toggle("hidden");
      searchBox.classList.toggle("hidden");
    });

    // Live Search
    searchInput.addEventListener("input", () => {
      const query = searchInput.value.toLowerCase().trim();
      toolCards.forEach(card => {
        const name = card.getAttribute("data-name");
        if (name.includes(query)) {
          card.style.display = "block";
        } else {
          card.style.display = "none";
        }
      });
    });
  </script>

</body>
</html>
