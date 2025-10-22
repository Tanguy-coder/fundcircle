<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta -->
    @include('layouts.partials.head')
    @yield('extra-head')
    @livewireStyles
    @include('layouts.partials.jquery')

</head>

<body
    class="@auth hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed bg-accent-foreground @else hold-transition login-page @endauth">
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

    <!-- START SCRIPT STACK -->
    @stack('scripts') {{-- This will render pushed scripts --}}
    <!-- END SCRIPT STACK -->


{{-- 
    @push('scripts')
    <script>
    console.log('Livewire listeners script loaded.');
    Livewire.on('alert',(type,message)=>{
    let icon='',alertClass='';
    switch(type){
    case'success':icon='fas fa-check-circle';alertClass='alert-success';break;
    case'warning':icon='fas fa-exclamation-triangle';alertClass='alert-warning';break;
    case'info':icon='fas fa-info-circle';alertClass='alert-info';break;
    case'danger':icon='fas fa-times-circle';alertClass='alert-danger';break;
    }
    let alertHtml=`<div class="alert text-center ${alertClass} alert-dismissible animate__animated animate__fadeInRight" role="alert"><i class="${icon} mr-2"></i><strong class="text-center">${message}</strong><button type="button" class="close btn-dark" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>`;
    let alertContainer=document.querySelector('.col-md-12');
    if(alertContainer){alertContainer.insertAdjacentHTML('beforeend',alertHtml);}
    });
    Livewire.on('log',(message)=>{console.log('Livewire Log:',message);});
    </script>
    @endpush

    @push('scripts')
        <script>
            console.log('Livewire listeners script loaded.'); // Added for debugging





            Livewire.on('alert', (type, message) => {


                let icon = '';


                let alertClass = '';





                switch (type) {


                    case 'success':


                        icon = 'fas fa-check-circle';


                        alertClass = 'alert-success';


                        break;


                    case 'warning':


                        icon = 'fas fa-exclamation-triangle';


                        alertClass = 'alert-warning';


                        break;


                    case 'info':


                        icon = 'fas fa-info-circle';


                        alertClass = 'alert-info';


                        break;


                    case 'danger':


                        icon = 'fas fa-times-circle';


                        alertClass = 'alert-danger';


                        break;


                }





                let alertHtml = `


                            <div class="alert text-center ${alertClass} alert-dismissible animate__animated animate__fadeInRight" role="alert">


                                <i class="${icon} mr-2"></i> <strong class="text-center">${message}</strong>


                                <button type="button" class="close btn-dark" data-dismiss="alert" aria-label="Close">


                                  <span aria-hidden="true">&times;</span>


                                </button>


                            </div>


                        `;





                let alertContainer = document.querySelector('.col-md-12');


                if (alertContainer) {


                    alertContainer.insertAdjacentHTML('beforeend', alertHtml);

                }
            });
            Livewire.on('log', (message) => {
                console.log('Livewire Log:', message);
            });
        </script>
    @endpush --}}





</body>

</html>
