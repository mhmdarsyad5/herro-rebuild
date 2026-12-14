<ul>
    <li class="{{ request()->is('/') ? 'active' : '' }}"><a href="{{ route('site') }}">Home</a></li>
    <li class="dropdown {{ request()->is('solusi*') ? 'active' : '' }}">
        <a href="#"><span>Solusi</span> <i class="bi bi-chevron-down dropdown-indicator"></i></a>
        <ul>
            <!-- Tambahkan tautan untuk setiap solusi -->
        </ul>
    </li>
    <li class="dropdown megamenu {{ request()->is('produk*') ? 'active' : '' }}">
        <a href="#"><span>Produk</span> <i class="bi bi-chevron-down dropdown-indicator"></i></a>
        <ul>
            <!-- Tambahkan tautan untuk setiap produk -->
        </ul>
    </li>
    <li class="{{ request()->is('why-hangcha') ? 'active' : '' }}"><a href="#">Why Hangcha?</a></li>
    <li class="{{ request()->is('parts-service') ? 'active' : '' }}"><a href="#">Parts & Service</a></li>
    <li class="{{ request()->is('team') ? 'active' : '' }}"><a href="#">Team</a></li>
    <li class="{{ request()->is('berita') ? 'active' : '' }}"><a href="{{ url('berita') }}">Berita</a></li>
    <li class="{{ request()->is('kontak') ? 'active' : '' }}"><a href="#">Kontak</a></li>
</ul>
