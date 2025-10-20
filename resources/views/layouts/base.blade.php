<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Meta -->
        @include('layouts.partials.head')
        @yield('extra-head')
        @livewireStyles
        @include('layouts.partials.jquery')

    </head>
    <body class="@auth hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed bg-accent-foreground @else hold-transition login-page @endauth">
        <div class="@auth wrapper @endauth">

            <!-- Preloader -->
            {{-- @include('layouts.partials.preloader') --}}

            @auth
                <!-- Navbar -->
                @include('layouts.partials.navbar')
                <!-- /.navbar -->

                <!-- Main Sidebar Container -->
                @include('layouts.partials.sidebar')

                <!-- Content Wrapper. Contains page content -->
                <div class="content-wrapper">
                    <!-- Main content -->
                    @include('layouts.partials.alert')
                    <section class="content">

                        {{ $slot }}
                    </section>
                    <!-- /.content -->
                </div>
                <!-- /.content-wrapper -->
                @include('layouts.partials.footer')

                <!-- Control Sidebar -->
                 @include('layouts.partials.controlSidebar')
            @endauth

            @guest
                {{ $slot }}
            @endguest
        </div>
        <!-- ./wrapper -->


        @yield('extra-js')
        @livewireScripts
        @livewireScriptConfig
        @stack('scripts') {{-- This will render pushed scripts --}}

    </body>
</html>
