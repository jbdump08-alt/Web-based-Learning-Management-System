<aside class="sidebar" id="{{ $sidebarId }}">
    <ul class="sidebar-nav">
        @foreach ($navItems as $item)
            <li>
                <a href="{{ $item['href'] ?? route($item['route']) }}" @if (!empty($item['panel'])) data-student-panel="{{ $item['panel'] }}" @endif class="{{ !empty($item['active']) ? 'active' : '' }}" @if (!empty($item['active'])) aria-current="page" @endif>
                    <i class="fas {{ $item['icon'] }} sidebar-icon" aria-hidden="true"></i>{{ $item['label'] }}
                </a>
            </li>
        @endforeach
        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link text-white text-decoration-none px-4 py-3 w-100 text-start">
                    <i class="fas fa-sign-out-alt sidebar-icon" aria-hidden="true"></i>Logout
                </button>
            </form>
        </li>
    </ul>
</aside>
<nav class="student-mobile-nav dashboard-mobile-nav" aria-label="{{ $navLabel }}">
    @foreach ($navItems as $item)
        @if (($item['mobile'] ?? true) !== false)
            <a href="{{ $item['href'] ?? route($item['route']) }}" @if (!empty($item['panel'])) data-student-panel="{{ $item['panel'] }}" @endif class="{{ !empty($item['active']) ? 'active' : '' }}" @if (!empty($item['active'])) aria-current="page" @endif>
                <i class="fas {{ $item['icon'] }}" aria-hidden="true"></i><span>{{ is_string($item['mobile'] ?? null) ? $item['mobile'] : $item['label'] }}</span>
            </a>
        @endif
    @endforeach
</nav>
