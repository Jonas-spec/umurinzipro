<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mediator Hub Sidebar</title>
  <style>
    
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f9;
      display: flex;
    }

    /* Sidebar */
    .sidebar {
      width: 70px; /* collapsed width */
      min-height: 100vh;
      background: #fff;
      padding: 20px 10px;
      box-shadow: 2px 0 10px rgba(0,0,0,0.05);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0;
      left: 0;
      transition: width 0.3s ease-in-out, padding 0.3s ease-in-out;
      overflow: hidden;
    }

    /* Expanded on hover */
    .sidebar:hover {
      width: 240px;
      padding: 20px 15px;
    }

    /* Pinned sidebar (always expanded) */
    .sidebar.pinned {
      width: 240px !important;
      padding: 20px 15px !important;
    }
    .sidebar.pinned:hover {
      width: 240px;
    }

    /* Hide texts initially */
    .logo span,
    .logo small,
    .menu a span,
    .upgrade p,
    .upgrade button,
    .user-info {
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.3s ease, visibility 0.3s ease;
      white-space: nowrap;
    }

    /* Show text when sidebar expanded or pinned */
    .sidebar:hover .logo span,
    .sidebar:hover .logo small,
    .sidebar:hover .menu a span,
    .sidebar:hover .upgrade p,
    .sidebar:hover .upgrade button,
    .sidebar:hover .user-info,
    .sidebar.pinned .logo span,
    .sidebar.pinned .logo small,
    .sidebar.pinned .menu a span,
    .sidebar.pinned .upgrade p,
    .sidebar.pinned .upgrade button,
    .sidebar.pinned .user-info {
      opacity: 1;
      visibility: visible;
    }

    /* Logo Section */
    .logo {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 30px;
    }
    .logo-left {
      display: flex;
      align-items: center;
    }
    .logo span {
      font-weight: bold;
      font-size: 18px;
      margin-left: 8px;
    }
    .logo small {
      font-size: 10px;
      color: #888;
      display: block;
      margin-left: 8px;
    }

    /* Pin Button */
    .pin-btn {
      cursor: pointer;
      font-size: 16px;
      color: #777;
      transition: color 0.3s;
    }
    .pin-btn:hover {
      color: #000;
    }

    /* Menu */
    .menu {
      flex-grow: 1;
    }
    .menu ul {
      list-style: none;
    }
    .menu li {
      margin-bottom: 10px;
    }
    .menu a {
      display: flex;
      align-items: center;
      padding: 10px;
      border-radius: 8px;
      color: #555;
      text-decoration: none;
      transition: 0.3s;
      white-space: nowrap;
    }
    .menu a:hover {
      background: #f0f0f5;
      color: #111;
    }
    .menu a.active {
      background: linear-gradient(90deg, #6a5af9, #7b64f7);
      color: #fff;
    }
    .menu a i {
      margin-right: 12px;
      font-size: 18px;
      min-width: 20px;
      text-align: center;
    }
    .sidebar:not(:hover):not(.pinned) .menu a i {
      margin-right: 0;
    }

    /* Upgrade Box */
    .upgrade {
      background: linear-gradient(135deg, #6a5af9, #7b64f7);
      color: #fff;
      border-radius: 12px;
      padding: 15px;
      text-align: center;
      margin: 20px 0;
      transition: all 0.3s;
    }

    /* User Box */
    .user {
      display: flex;
      align-items: center;
      margin-top: auto;
      cursor: pointer;
    }
    .user img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      margin-right: 10px;
      transition: margin 0.3s;
    }
    .sidebar:not(:hover):not(.pinned) .user img {
      margin-right: 0;
    }
    .user-info {
      font-size: 13px;
    }
    .user-info span {
      display: block;
      font-weight: bold;
    }
    .user-info small {
      color: #777;
    }

    /* Mobile Toggle */
    .toggle-btn {
      position: absolute;
      top: 15px;
      left: 80px;
      font-size: 20px;
      cursor: pointer;
      display: none;
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
      }
      .sidebar.show {
        transform: translateX(0);
      }
      .toggle-btn {
        display: block;
      }
    }
  </style>
  <script src="https://kit.fontawesome.com/4e5b5d9f3c.js" crossorigin="anonymous"></script>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div class="logo">
      <div class="logo-left">
        <i class="fa-solid fa-hexagon"></i>
        <div>
          <span>Mediator Hub</span>
          <small>v0.1</small>
        </div>
      </div>
      <i class="fa-solid fa-thumbtack pin-btn" id="pinBtn" title="Pin/Unpin"></i>
    </div>

    <div class="menu">
      <ul>
        <li><a href="#" class="active"><i class="fa-solid fa-users"></i><span> All Mediators</span></a></li>
        <li><a href="#"><i class="fa-solid fa-credit-card"></i><span> Payments</span></a></li>
        <li><a href="#"><i class="fa-solid fa-message"></i><span> Requests</span></a></li>
        <li><a href="#"><i class="fa-solid fa-chart-line"></i><span> Analytics</span></a></li>
      </ul>
    </div>

    <div class="upgrade">
      <p>Upgrade to PRO to get<br> access all Features!</p>
      <button>Get Pro Now!</button>
    </div>

    <div class="user">
      <img src="https://via.placeholder.com/40" alt="User">
      <div class="user-info">
        <span>Admin User</span>
        <small>System Administrator</small>
      </div>
    </div>
  </div>

  <!-- Toggle Button (Mobile) -->
  <div class="toggle-btn" id="toggleBtn">
    <i class="fa-solid fa-bars"></i>
  </div>

  <script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleBtn');
    const pinBtn = document.getElementById('pinBtn');

    // Mobile toggle
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('show');
    });

    // Pin/unpin toggle
    pinBtn.addEventListener('click', () => {
      sidebar.classList.toggle('pinned');
      // Change pin icon rotation for feedback
      if (sidebar.classList.contains('pinned')) {
        pinBtn.style.transform = "rotate(45deg)";
        pinBtn.style.color = "#6a5af9";
      } else {
        pinBtn.style.transform = "rotate(0deg)";
        pinBtn.style.color = "#777";
      }
    });
  </script>
</body>
</html>
