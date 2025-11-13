<header>
    <nav>
        <ul>
            <li>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            </li>
            <li>
                <a href="{{ route('geschiedenis') }}" class="{{ request()->routeIs('geschiedenis') ? 'active' : '' }}">Geschiedenis</a>
            </li>
            <li>
                <a href="{{ route('figuren') }}" class="{{ request()->routeIs('figuren') ? 'active' : '' }}">Figuren</a>
            </li>
            <li>
                <a href="{{ route('gevechten') }}" class="{{ request()->routeIs('gevechten') ? 'active' : '' }}">Gevechten</a>
            </li>
            @auth
                @if(auth()->user()->is_admin)
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin*') ? 'active' : '' }}">Admin</a>
                    </li>
                @endif
            @endauth
        </ul>
    </nav>
</header>
