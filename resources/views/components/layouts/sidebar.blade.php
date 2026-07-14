<nav class="col-md-2 bg-dark sidebar">
    <div class="sidebar-sticky">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active text-white" href="{{route('home')}}">
                    <span data-feather="home"></span>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{ route('member') }}">
                    <span data-feather="users"></span>
                    Manajemen Member
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{route('buku')}}">
                    <span data-feather="book"></span>
                    Manajemen Buku
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{route('pinjam')}}">
                    <span data-feather="file"></span>
                    Manajemen Peminjaman
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{route('kembali')}}">
                    <span data-feather="check-circle"></span>
                    Manajemen Pengembalian
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{route('kategori')}}">
                    <span data-feather="tag"></span>
                    Manajemen Kategori
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="{{route('user')}}">
                    <span data-feather="user"></span>
                    Manajemen User
                </a>
            </li>
        </ul>
    </div>
</nav>