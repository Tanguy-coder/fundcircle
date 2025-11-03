<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ url('/') }}" wire:navigate class="brand-link d-flex align-items-center ">
        <i class="fas fa-hand-holding-usd rounded-br-full brand-image  text-yellow-600" style="font-size: 43px; "></i>
        <span class="brand-text font-weight-bold ml-2 text-yellow-600" style="font-size: 28px;">
            {{ config('app.name', 'Tontine') }}
        </span>
    </a>


    <!-- Sidebar -->
    <div class="sidebar ">
        <!-- Sidebar user panel (optional) -->
        @auth
            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
                <div class="image position-relative">
                    <i class="fas fa-user-circle text-5xl text-amber-50"></i>
                    <!-- Point vert un peu plus gros -->
                    <span class="position-absolute bottom-0 end-0 translate-middle bg-success border border-light rounded-circle"
                        style="width: 14px; height: 14px;"></span>
                </div>
                <div class="info">
                    <a href="/profil" wire:navigate class="d-block" title="Mon profil">
                        {{ Auth::user()->nom }} <br>
                        {{ Auth::user()->prenom }}
                    </a>
                </div>
            </div>
        @endauth

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Rechercher" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        @php
            $menu = \App\Helpers\MenuHelper::getUserMenus();

            function isMenuItemActive($url) {
                $trimmedUrl = ltrim($url, '/');
                if ($trimmedUrl === '') { // Root URL
                    return request()->is('/');
                }
                return request()->is($trimmedUrl . '*');
            }
        @endphp

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                @foreach ($menu as $item)
                    @php
                        $hasSubmenu = isset($item['submenu']) && count($item['submenu']) > 0;
                        $isSingleSubmenu = $hasSubmenu && count($item['submenu']) === 1;

                        $isActive = false;
                        if ($isSingleSubmenu) {
                            $singleSubitem = $item['submenu'][0];
                            $isActive = isMenuItemActive($singleSubitem['url']);
                        } else {
                            if (isset($item['url'])) {
                                $isActive = isMenuItemActive($item['url']);
                            }
                            if ($hasSubmenu) {
                                foreach ($item['submenu'] as $subitem) {
                                    if (isMenuItemActive($subitem['url'])) {
                                        $isActive = true;
                                        break;
                                    }
                                }
                            }
                        }
                    @endphp

                    @if ($isSingleSubmenu)
                        @php
                            $singleSubitem = $item['submenu'][0];
                        @endphp
                        <li class="nav-item">
                            <a href="{{ url($singleSubitem['url']) }}" wire:navigate class="nav-link {{ $isActive ? 'active' : '' }}">
                                <i class="nav-icon {{ $item['icon'] }}"></i> {{-- Use parent's icon --}}
                                <p>{{ $item['text'] }}</p>
                            </a>
                        </li>
                    @else
                        <li class="nav-item {{ $hasSubmenu ? 'has-treeview' : '' }} {{ $isActive ? 'menu-open' : '' }}">
                            <a href="{{ isset($item['url']) ? url($item['url']) : '#' }}" @if(isset($item['url'])) wire:navigate @endif class="nav-link {{ $isActive ? 'active' : '' }}">
                                <i class="nav-icon {{ $item['icon'] }}"></i>
                                <p>
                                    {{ $item['text'] }}
                                    @if ($hasSubmenu)
                                        <i class="right fas fa-angle-left"></i>
                                    @endif
                                </p>
                            </a>
                            @if ($hasSubmenu)
                                <ul class="nav nav-treeview">
                                    @foreach ($item['submenu'] as $subitem)
                                        <li class="nav-item">
                                            <a href="{{ url($subitem['url']) }}" wire:navigate class="nav-link {{ isMenuItemActive($subitem['url']) ? 'active' : '' }}">
                                                <i class="nav-icon {{ $subitem['icon'] }}"></i>
                                                <p>{{ $subitem['text'] }}</p>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
