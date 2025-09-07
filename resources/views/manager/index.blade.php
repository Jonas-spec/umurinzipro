@include('manager.header')
@include('manager.sidebar')

@php
    // Ensure chartData exists
    $chartData = [
        'months'   => $months ?? [],
        'earnings' => $totals ?? [],
        'customers' => [
            'labels' => $customerLabels ?? [],
            'data'   => $customerValues ?? [],
        ]
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard UI</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: #f5f7fa;
      color: #333;
      padding: 20px;
      margin-top: 60px;
    }

    .dash-unique-wrapper {
      max-width: 1200px;
      margin-left: 240px;
      width: 80%;
    }

    .dash-unique-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
    }

    .dash-unique-header h1 {
      font-size: 22px;
      font-weight: 600;
      color: #4f46e5;
    }

    .username {
      font-weight: 700;
      color: #007B33;
      white-space: nowrap;
    }

    .dash-unique-header input {
      padding: 10px 15px;
      border-radius: 12px;
      border: 1px solid #ddd;
      width: 220px;
    }

    .dash-unique-stats {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 30px;
    }

    .dash-unique-card {
      background: #fff;
      flex: 1 1 200px;
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .dash-unique-card h3 {
      font-size: 14px;
      color: #888;
      margin-bottom: 10px;
    }

    .dash-unique-card p {
      font-size: 22px;
      font-weight: bold;
      color: #4f46e5;
    }

    .dash-unique-charts {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin-bottom: 40px;
    }

    .dash-unique-chart-box {
      background: #fff;
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .dash-unique-chart-box h4 {
      margin-bottom: 15px;
      font-size: 16px;
      color: #4f46e5;
    }

    .dash-unique-product-sell {
      background: #fff;
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .dash-unique-product-sell h4 {
      font-size: 18px;
      margin-bottom: 20px;
      color: #4f46e5;
    }

    .dash-unique-table-header,
    .dash-unique-table-row {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 10px;
      align-items: center;
      padding: 10px 0;
      border-bottom: 1px solid #f0f0f0;
    }

    .dash-unique-table-header {
      font-weight: bold;
      color: #999;
    }

    .dash-unique-product-image {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .dash-unique-product-image img {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      object-fit: cover;
    }

    .dash-unique-product-name {
      font-weight: 500;
    }

    .dash-unique-product-desc {
      font-size: 12px;
      color: #888;
    }

    @media (max-width: 768px) {
      .dash-unique-wrapper {
        margin-left: 0;
        width: 100%;
        padding: 0 15px;
      }

      .dash-unique-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }

      .username {
        align-self: flex-end;
        width: 100%;
        text-align: right;
      }

      .dash-unique-header input {
        width: 100%;
      }
    }
     .dash-unique-activity {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    margin-bottom: 40px;
  }

  .dash-unique-activity h4 {
    font-size: 18px;
    margin-bottom: 20px;
    color: #4f46e5;
    font-weight: 600;
  }

  .activity-list {
    max-height: 300px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 15px;
  }

  .activity-item {
    display: flex;
    gap: 15px;
    align-items: flex-start;
    padding: 12px 15px;
    border-radius: 12px;
    background-color: #f9fafb;
    transition: background 0.3s, transform 0.2s;
    cursor: default;
  }

  .activity-item:hover {
    background-color: #e6f4ea;
    transform: translateY(-2px);
  }

  .activity-icon {
    width: 45px;
    height: 45px;
    background-color: #e0f2f1;
    color: #4f46e5;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 50%;
    font-size: 18px;
    flex-shrink: 0;
  }

  .activity-content p {
    margin: 0;
    font-size: 14px;
    color: #333;
  }

  .activity-time {
    font-size: 12px;
    color: #888;
    margin-top: 4px;
    display: block;
  }

  @media (max-width: 768px) {
    .activity-item {
      flex-direction: column;
      align-items: flex-start;
    }

    .activity-icon {
      margin-bottom: 5px;
    }
  }
  </style>
</head>
<body>
  <div class="dash-unique-wrapper">
    <div class="dash-unique-header">
      <h1>Hello, Manager 👋</h1>
      <div class="username" data-gender="{{ Auth::user()->gender ?? 'male' }}">
        {{ Auth::user()->name ?? 'Guest' }}
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="dash-unique-stats">
      <div class="dash-unique-card">
        <h3><i class="fas fa-dollar-sign"></i> Earnings</h3>
        <p>${{ number_format($stats['earnings'], 2) }}</p>
      </div>
      <div class="dash-unique-card">
        <h3><i class="fas fa-wallet"></i> Balance</h3>
        <p>${{ number_format($stats['balance'], 2) }}</p>
      </div>
      <div class="dash-unique-card">
        <h3><i class="fas fa-shopping-cart"></i> Sales</h3>
        <p>${{ number_format($stats['sales'], 2) }}</p>
      </div>
    </div>

    <!-- Charts -->
    <div class="dash-unique-charts">
      <div class="dash-unique-chart-box">
        <h4>Monthly Earnings</h4>
        <canvas id="barChart"></canvas>
      </div>
      <div class="dash-unique-chart-box">
        <h4>Customer Distribution</h4>
        <canvas id="pieChart"></canvas>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="dash-unique-activity">
      <h4>Recent Activity</h4>
      <div class="activity-list">
        @forelse($activities as $activity)
        <div class="activity-item">
          <div class="activity-icon"><i class="{{ $activity->icon ?? 'fas fa-info-circle' }}"></i></div>
          <div class="activity-content">
            <p>{{ $activity->message }}</p>
            <span class="activity-time">{{ $activity->created_at->diffForHumans() }}</span>
          </div>
        </div>
        @empty
        <p>No recent activity yet.</p>
        @endforelse
      </div>
    </div>

    <!-- Products Table -->
    <div class="dash-unique-product-sell">
      <h4>Product Sell</h4>
      <div class="dash-unique-table-header">
        <span>Product Name</span>
        <span>Stock</span>
        <span>Price</span>
        <span>Total Sales</span>
      </div>

      @foreach($products as $product)
      <div class="dash-unique-table-row">
        <div class="dash-unique-product-image">
          <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" />
          <div>
            <div class="dash-unique-product-name">{{ $product->name }}</div>
            <div class="dash-unique-product-desc">{{ $product->description }}</div>
          </div>
        </div>
        <div>
          <span class="stock-badge {{ $product->stock > 10 ? 'in-stock' : 'low-stock' }}">
            {{ $product->stock }} in stock
          </span>
        </div>
        <div>${{ number_format($product->price, 2) }}</div>
        <div>{{ $product->total_sales }}</div>
      </div>
      @endforeach
    </div>
  </div>

  <script>
    const barCtx = document.getElementById('barChart').getContext('2d');
    new Chart(barCtx, {
      type: 'bar',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
        datasets: [{
          label: 'Earnings ($)',
          data: [12000, 19000, 3000, 5000, 20000, 30000, 45000, 60000],
          backgroundColor: '#00C853',
          borderRadius: 8
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
      }
    });

    const pieCtx = document.getElementById('pieChart').getContext('2d');
    new Chart(pieCtx, {
      type: 'doughnut',
      data: {
        labels: ['Returning', 'New', 'Referrals'],
        datasets: [{
          label: 'Customers',
          data: [55, 30, 15],
          backgroundColor: ['#00C853', '#a5d6a7', '#e0f2f1'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        cutout: '70%',
        plugins: { legend: { position: 'bottom' } }
      }
    });

    const usernameDiv = document.querySelector('.username');
    const name = usernameDiv.textContent.trim();
    const gender = usernameDiv.getAttribute('data-gender');
    let prefix = (gender === 'male') ? 'Mr. ' : 'Mrs. ';
    usernameDiv.textContent = prefix + name + " — I'm Proud of you!";
  </script>
</body>
</html>

@include('manager.footer')
