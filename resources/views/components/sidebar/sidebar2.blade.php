<aside class="bg-dark text-white vh-100" style="width: 250px;">
    
    <!-- Logo -->
    <div class="bg-white text-center py-3">
        <img src="{{ asset('images/logo_yski.png') }}" alt="Logo YSKI" class="img-fluid" style="max-height: 50px;">
    </div>

    <!-- Blue Bar -->
    <div class="bg-primary" style="height: 50px;"></div>

    <!-- Menu -->
    <ul class="nav nav-pills flex-column gap-1 px-2 mt-3">

        <li class="nav-item">
            <a href="#" class="nav-link text-white d-flex align-items-center gap-3">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="/user/items" class="nav-link text-white d-flex align-items-center gap-3">
                <i class="fas fa-box"></i>
                <span>Data Barang</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="/user/items" class="nav-link text-white d-flex align-items-center gap-3">
                <i class="fas fa-history"></i>
                <span>Riwayat Permintaan</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="/user/items" class="nav-link text-white d-flex align-items-center gap-3">
                <i class="fas fa-ticket-alt"></i>
                <span>My Tickets</span>
            </a>
        </li>

    </ul>
</aside>