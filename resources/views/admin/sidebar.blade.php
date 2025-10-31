<!-- Hamburger Toggle Button -->
<button id="adminSidebarToggle" class="admin-sidebar-toggle-btn">
    ☰
</button>

<aside class="admin-sidebar" id="adminSidebar">
    <nav class="admin-menu">
        <a href="{{ url('admin/index') }}" class="admin-menu-item active">
        <i class="fa fa-dashboard"></i>
        <span class="admin-label">Dashboard</span>
       </a>
        <a href="{{ url('users') }}" class="admin-menu-item">
            <i class="fa fa-users"></i>
            <span class="admin-label">Manage Users</span>
        </a>
        <a href="{{ route('admin.clients') }}" class="admin-menu-item">
            <i class="fa fa-user-friends"></i>
            <span class="admin-label">Manage clients</span>
        </a>
        <a href="{{ route('admin.devices.index') }}" class="admin-menu-item">
            <i class="fa fa-tools"></i>
            <span class="admin-label">Register & Repair</span>
        </a>

        <a href="{{ route('admin.self-register.access-link') }}" class="admin-menu-item">
            <i class="fa fa-user-plus"></i> 
            <span class="admin-label">Self Register</span>
        </a>
        
        <a href="{{ url('/admin/meetings') }}" class="admin-menu-item">
            <i class="fa fa-calendar-alt"></i>
            <span class="admin-label">Meetings</span>
        </a>

        <a href="/create_updates" class="admin-menu-item">
             <i class="fa fa-cloud-upload-alt"></i>
            <span class="admin-label">Manage Updates (Web)</span>
        </a>

        <a href="{{ route('admin.create_team') }}" class="admin-menu-item">
          <i class="fa fa-user-cog"></i>
            <span class="admin-label">Manage Team (Web)</span>
        </a>

        <a href="{{ route('admin.create_products') }}" class="admin-menu-item">
            <i class="fa fa-box"></i>        
            <span class="admin-label">Manage Products (Web)</span>
        </a>

        <a href="{{ route('admin.stock') }}" class="admin-menu-item">
            <i class="fa fa-chart-bar"></i>
            <span class="admin-label">Stock Management</span>
        </a>
        <a href="{{ url('admin/invoices_payments') }}" class="admin-menu-item">
            <i class="fa fa-file-invoice-dollar"></i>
            <span class="admin-label">Invoices & payments</span>
        </a>
        <a href="{{ url('admin/bookings') }}" class="admin-menu-item">
            <i class="fa fa-calendar-check"></i>
            <span class="admin-label">Bookings & Services</span>
        </a>
        <a href="{{ url('admin/learning') }}" class="admin-menu-item">
            <i class="fa fa-graduation-cap"></i>
            <span class="admin-label">Online Learning</span>
        </a>
        <a href="{{ url('/notifications_sms') }}" class="admin-menu-item">
            <i class="fa fa-bell"></i>
            <span class="admin-label">Notifications / SMS</span>
        </a>
        <a href="{{ url('/admin/connections') }}" class="admin-menu-item">
            <i class="fa fa-network-wired"></i>
            <span class="admin-label">Connections</span>
        </a>        
        <a href="{{ url('admin/roles_permissions') }}" class="admin-menu-item">
            <i class="fa fa-user-shield"></i>
            <span class="admin-label">Roles & Permissions</span>
        </a>
        
        <a href="/reports" class="admin-menu-item">
            <i class="fa fa-trophy"></i>
            <span class="admin-label">Reports & Analytics</span>
        </a>
        <a href="{{url('/admin/feedback')}}" class="admin-menu-item">
            <i class="fa fa-comments"></i>
            <span class="admin-label">User Feedback</span>
        </a>

        <a href="{{url('/admin/subscriptions')}}" class="admin-menu-item">
           <i class="fa fa-solid fa-gem"></i> 
            <span class="admin-label">Subscriptions</span>
        </a>
        <a href="{{url('/admin/tracking')}}" class="admin-menu-item">
           <i class="fa fa-crosshairs"></i>
            <span class="admin-label">Device Tracking</span>
        </a>

        <a href="{{url('/admin/settings')}}" class="admin-menu-item">
            <i class="fa fa-cogs"></i>
            <span class="admin-label">System Settings</span>
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="admin-menu-item bg-transparent border-0 text-left w-full">
                <i class="fas fa-sign-out-alt"></i>
                <span class="admin-label">Logout</span>
            </button>
        </form>


    </nav>
</aside>

<!-- FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@300;400&display=swap" rel="stylesheet">
<!-- Styles -->
<style>
.admin-sidebar {
    width: 80px;
    background: #0A1128;
    position: fixed;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: width 0.3s ease;
    overflow-x: hidden;
    z-index: 1000;
    top: 75px;
    left: 0; /* 👈 Fix sidebar to the left */
    height: 87vh;
    margin-left: 0px;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
}

.admin-sidebar-toggle-btn {
    position: fixed;
    top: 105px;
    left: 320px; /* 👈 Adjusted so it's outside collapsed sidebar */
    z-index: 1100;
    font-size: 26px;
    background: #0A1128;
    color: #fff;
    border: none;
    padding: 10px;
    border-radius: 5px;
    display: none;
}

.admin-sidebar:hover {
    width: 250px;
}

.admin-menu {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding-top: 20px;
}

.admin-menu-item {
    display: flex;
    align-items: center;
    width: 100%;
    padding: 10px;
    border-radius: 10px;
    color: #ffff;
    text-decoration: none;
    transition: background 0.3s, color 0.3s;
    position: relative;
    background: none;
    border: none;
}

.admin-menu-item i.fa,
.admin-menu-item i.fas {
    font-size: 18px;
    margin-left: 0px;
    color: #FFB700;
    width: 24px;
    text-align: center;
}

.admin-menu-item .admin-label {
    margin-left: 20px;
    white-space: nowrap;
    opacity: 0;
    transition: opacity 0.3s, margin-left 0.3s;
    color: #ffff;
}

.admin-sidebar:hover .admin-menu-item .admin-label {
    opacity: 1;
}

.admin-menu-item.active {
    background-color: #00c060;
    color: white;
}

.admin-menu-item.active i.fa,
.admin-menu-item.active .admin-label {
    color: white;
}

.admin-menu-item:hover {
    background: #ebe9ff;
    color: #924FC2;
}

.admin-menu-item:hover i.fa,
.admin-menu-item:hover .admin-label {
    color: #924FC2;
}

/* Hamburger button */

/* Mobile responsive sidebar */
@media (max-width: 768px) {
    .admin-sidebar {
        transform: translateX(-100%);
        width: 250px;
        top: 170px;
        transition: transform 0.3s ease;
    }

    .admin-sidebar.show {
        transform: translateX(0);
    }

    .admin-sidebar-toggle-btn {
        display: block;
    }
}
</style>

<!-- JS Toggle Script -->
<script>
document.getElementById('adminSidebarToggle').addEventListener('click', function () {
    document.getElementById('adminSidebar').classList.toggle('show');
});
</script>
