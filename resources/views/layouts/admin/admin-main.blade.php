<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ __('Project Name') }} - @stack('title')</title>


    @include('layouts.admin.includes.style')

    @stack('css')

    <style>
        .cke_notification cke_notification_warning {
            display: none !important;
        }

        .cke_notifications_area {
            display: none !important;
        }
    </style>

</head>

<body>

    @include('layouts.admin.includes.loader')


{{--    @include('layouts.admin.includes.aside')--}}


    <main class="main-content">

{{--        @include('layouts.admin.includes.header')--}}

        <div class="conatiner-fluid content-inner py-4 mt-0">
            @yield('content')
        </div>


        @include('layouts.admin.includes.footer')
    </main>



    @include('layouts.admin.modals.modal_component')
    @include('layouts.admin.modals.delete_modal')

    @include('layouts.admin.includes.script')

    @stack('js')

</body>

</html>
