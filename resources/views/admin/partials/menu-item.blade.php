{{--
    Partial: satu item menu sidebar
    Param : $menu (label, route, active, icon[])
--}}
<li class="nav-item {{ request()->routeIs($menu['active'] ?? $menu['route']) ? 'active' : '' }}">
    <a href="{{ route($menu['route']) }}" class="nav-link">
        <span class="sidebar-icon">
            <svg class="icon icon-xs me-2" fill="none" stroke-width="1.5" stroke="currentColor"
                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                @foreach ($menu['icon'] as $path)
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"></path>
                @endforeach
            </svg>
        </span>
        <span class="sidebar-text">{{ $menu['label'] }}</span>
    </a>
</li>
