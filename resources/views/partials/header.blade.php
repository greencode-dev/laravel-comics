@php
$menu = config('menu');
@endphp

<header>
    <div class="header-bottom">
        <div class="container">
            <div class="navbar">
                <div class="navbar-logo">
                    <a href="{{ url('/') }}">
                        <img src="{{ Vite::asset('resources/img/dc-logo.png') }}" alt="DC Logo">
                    </a>
                </div>
                <nav>
                    <ul>
                        @foreach($menu as $item)
                            <li class="{{ Route::currentRouteNamed($item['route']) ? 'active' : '' }}">
                                <a href="{{ route($item['route']) }}">
                                    {{ $item['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
              </div>
            </div>
        </div>
    </div>
</header>