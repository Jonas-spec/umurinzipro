<!-- Hamburger Toggle Button -->
<button id="adminSidebarToggle" class="admin-sidebar-toggle-btn">
    ☰
</button>

<aside class="admin-sidebar" id="adminSidebar">
    <nav class="admin-menu">
        <a href="{{ route('craftsperson.index') }}" class="admin-menu-item active">
            <i class="fa fa-dashboard"></i>
            <span class="admin-label">Dashboard</span>
        </a>

        <a href="{{ route('craftsperson.register_repair') }}" class="admin-menu-item">
            <i class="fa fa-tools"></i>
            <span class="admin-label">Register & Repair</span>
        </a>

        <a href="{{ route('craftsperson.products.index') }}" class="admin-menu-item">
            <i class="fa fa-user"></i>
            <span class="admin-label">My Products</span>
        </a>

        <a href="{{ route('craftsperson.meetings') }}" class="admin-menu-item">
            <i class="fa fa-calendar-alt"></i>
            <span class="admin-label">Meetings</span>
        </a>

        <a href="{{ route('craftsperson.connections.index') }}" class="admin-menu-item">
            <i class="fa fa-calendar-check"></i>
            <span class="admin-label">Connections</span>
        </a>

         <a href="{{ route('craftsperson.subscription_billing') }}" class="admin-menu-item">
            <i class="fa fa-file-invoice"></i>
            <span class="admin-label">Subscriptions $ Billing</span>
        </a>

        <a href="{{ route('craftsperson.e-learning') }}" class="admin-menu-item">
            <i class="fa fa-laptop"></i>
            <span class="admin-label">Online Learning</span>
        </a>

          <a href="{{ route('craftsperson.privacy_security') }}" class="admin-menu-item">
          <i class="fa fa-lock"></i>
          <span class="admin-label">Privacy and Security</span>
        </a>

        @if(auth()->user()->role !== 'mediator')
        <a href="{{ route(strtolower(auth()->user()->role) . '.switch-account') }}" class="admin-menu-item">
            <i class="fa fa-exchange"></i>
            <span class="admin-label">Switch Account</span>
        </a>
        @endif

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

<!-- Styles -->
<style>
.admin-sidebar {
    width: 80px;
    background: #0A1128;
    height: 100vh;
    position: fixed;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: width 0.3s ease;
    overflow-x: hidden;
    z-index: 1000;
    top: 80px;
    left: 0; /* 👈 Fix sidebar to the left */
    height: 560px;
    margin-left: 0px;
}

.admin-sidebar-toggle-btn {
    position: fixed;
    top: 105px;
    left: 90px; /* 👈 Adjusted so it's outside collapsed sidebar */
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
    color: #4f46e5;
}

.admin-menu-item:hover i.fa,
.admin-menu-item:hover .admin-label {
    color: #4f46e5;
}

/* Hamburger button */

/* Mobile responsive sidebar */
@media (max-width: 768px) {
    .admin-sidebar {
        transform: translateX(-100%);
        width: 250px;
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
