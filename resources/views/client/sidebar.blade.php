<!-- Hamburger Toggle Button -->
<button id="adminSidebarToggle" class="admin-sidebar-toggle-btn">
    ☰
</button>

<aside class="admin-sidebar" id="adminSidebar">
    <nav class="admin-menu">
    <a href="{{ route('client.index') }}" class="admin-menu-item active">
        <i class="fa fa-dashboard"></i>
        <span class="admin-label">Dashboard</span>
    </a>
      
    <a href="{{ url('client/profile_settings') }}" class="admin-menu-item">
       <i class="fa fa-user-cog"></i>
        <span class="admin-label">Profile Settings</span>
    </a>

    <a href="{{ url('client/meeting') }}" class="admin-menu-item">
        <i class="fa fa-calendar-alt"></i>
        <span class="admin-label">Meetings</span>
    </a>

    <a href="{{ url('client/bookings') }}" class="admin-menu-item">
        <i class="fa fa-calendar-check"></i>
        <span class="admin-label">Bookings & Services</span>
    </a>

    <a href="{{ url('client/subscription_billing') }}" class="admin-menu-item">
        <i class="fa fa-money-bill"></i>
        <span class="admin-label">Subscription & Billing</span>
    </a>

    <a href="{{ route('client.products', ['client_id' => auth()->id()]) }}" class="admin-menu-item">
        <i class="fa fa-box"></i>
        <span class="admin-label">My Products $ Services</span>
    </a>

    <a href="{{ url('client/products_payments') }}" class="admin-menu-item">
        <i class="fa fa-laptop"></i>
        <span class="admin-label">Market Place</span>
    </a>

     <a href="{{ url('client/mediators') }}" class="admin-menu-item">
        <i class="fa fa-people-arrows"></i>
        <span class="admin-label">Mediators</span>
    </a>

    <a href="{{ route('client.elearning') }}" class="admin-menu-item">
        <i class="fa fa-graduation-cap"></i> 
        <span class="admin-label">Online Learning</span>
    </a>

    <a href="{{ url('client/privacy_security') }}" class="admin-menu-item">
        <i class="fa fa-lock"></i>
        <span class="admin-label">Privacy & Security</span>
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
    top: 75px;
    left: 0;
    height: 560px;
}

.admin-sidebar-toggle-btn {
    position: fixed;
    top: 105px;
    left: 90px;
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
    color: #fff;
    text-decoration: none;
    transition: background 0.3s, color 0.3s;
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
    color: #fff;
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
