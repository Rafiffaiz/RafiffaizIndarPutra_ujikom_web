<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top"> 
    <div class="container"> 
 
        {{-- Logo --}} 
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/dashboard"> 
            <span class="badge bg-white text-primary rounded-circle px-3 py-2 fs6">K</span> 
            <span>KASIR</span> 
        </a> 
 
        {{-- Toggle Mobile --}} 
        <button class="navbar-toggler border-0" type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#navbarNav"> 
            <span class="navbar-toggler-icon"></span> 
        </button> 
 
        {{-- Menu --}} 
        <div class="collapse navbar-collapse" id="navbarNav"> 
            <ul class="navbar-nav me-auto gap-lg-1"> 
 
                <li class="nav-item"> 
                    <a class="nav-link px-3 rounded fw-bold 
                        {{ request()->is('dashboard') ? 'active-nav' : '' }}" 
                        href="/dashboard"> 
                        🏠 Dashboard 
                    </a> 
                </li> 
 
                <li class="nav-item"> 
                    <a class="nav-link px-3 rounded fw-bold 
                        {{ request()->is('barang*') ? 'active-nav' : '' }}" 
                        href="/barang"> 
                        📦 Barang
                    </a> 
                </li> 
 
                <li class="nav-item"> 
                    <a class="nav-link px-3 rounded fw-bold 
                        {{ request()->is('pelanggan*') ? 'active-nav' : '' }}" 
                        href="/pelanggan"> 
                        👤 Pelanggan 
                    </a> 
                </li> 
 
                <li class="nav-item"> 
                    <a class="nav-link px-3 rounded fw-bold 
                        {{ request()->is('penjualan*') ? 'active-nav' : '' }}" 
                        href="/penjualan"> 
                        💳 Penjualan 
                    </a> 
                </li> 
            </ul> 
 
            {{-- Logout --}} 
            <form action="/logout" method="POST" class="ms-lg-3"> 
                @csrf 
                <button class="btn btn-light btn-sm px-4 fw-semibold"> 
                    🚪 Logout 
                </button> 
            </form> 
        </div> 
    </div> 
</nav> 