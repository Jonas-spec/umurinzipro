@include('admin.mediator_sidebar')
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mediator Dashboard</title>
  <style>
    /* ===== Base Styles ===== */
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #f7f9fc;
      color: #333;
    }

    .container {
      width: 80%;
      margin-left: 250px;
      margin-top: 20px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      padding: 20px;
    }

    h2 {
      margin-bottom: 8px;
    }
    .subtitle {
      color: #00b894;
      font-size: 14px;
      margin-bottom: 20px;
    }

    /* ===== Top Bar ===== */
    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      margin-bottom: 15px;
    }
    .filters {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    select {
      padding: 8px;
      border: 1px solid #ddd;
      border-radius: 6px;
    }
    .search-add {
      display: flex;
      gap: 10px;
      align-items: center;
      margin-top: 10px;
    }
    .search-add input {
      padding: 8px;
      border: 1px solid #ddd;
      border-radius: 6px;
    }
    .btn {
      background: #6c5ce7;
      color: #fff;
      padding: 8px 14px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    /* ===== Table ===== */
    .table-responsive {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      min-width: 600px; /* ensures horizontal scroll if container smaller */
    }
    th, td {
      padding: 12px;
      text-align: left;
      font-size: 14px;
      white-space: nowrap;
    }
    th {
      color: #555;
      font-weight: 600;
    }
    tr {
      border-bottom: 1px solid #eee;
    }

    /* ===== Avatar initials ===== */
    .avatar {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: bold;
      margin-right: 10px;
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
      .container {
        width: 95%;
        margin-left: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>All Mediators</h2>
    <p class="subtitle">Active Members</p>

    <!-- Top Bar -->
    <div class="top-bar">
      <div class="filters">
        <select><option>All Fields</option></select>
        <select><option>All Status</option></select>
        <select><option>All Levels</option></select>
      </div>
      <div class="search-add">
        <input type="text" placeholder="Search mediators...">
        <button class="btn">+ Add Mediator</button>
      </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>Mediator Name</th>
            <th>Field</th>
            <th>Level</th>
            <th>Clients</th>
            <th>Payment %</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <span class="avatar" style="background:#ff7675;">LC</span> Lisa Chen <br><small>lisa@business.com</small>
            </td>
            <td>Businessperson</td>
            <td>—</td>
            <td>—</td>
            <td>—</td>
            <td>Active</td>
            <td><button class="btn">View</button></td>
          </tr>
          <tr>
            <td>
              <span class="avatar" style="background:#55efc4;">JL</span> Jennifer Lee <br><small>jennifer@style.com</small>
            </td>
            <td>Tailor</td>
            <td>—</td>
            <td>—</td>
            <td>—</td>
            <td>Active</td>
            <td><button class="btn">View</button></td>
          </tr>
          <tr>
            <td>
              <span class="avatar" style="background:#00cec9;">RG</span> Robert Garcia <br><small>robert@mator.com</small>
            </td>
            <td>Mechanic</td>
            <td>—</td>
            <td>—</td>
            <td>—</td>
            <td>Active</td>
            <td><button class="btn">View</button></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
