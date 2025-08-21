<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="keywords"
        content="admin template, angular admin template, bootstrap admin template, modern admin template, modern design admin template, dashboard template, responsive admin template, angular web app, crypto dashboard, bitcoin dashboard">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin | Dashboard</title>
    @include('admin.includes.style')
</head>

<body>
    <div class="page-wrapper">
        <div class="content-wrapper">
            @include('admin.includes.sidebar')
            <!-- BEGIN: Content-->
            <div class="content-area">
                @include('admin.includes.header')
                <div class="page-content fade-in-up">
                    @yield('content')
                </div>
                @include('admin.includes.footer')
            </div>
            <!-- END: Content-->
        </div>
    </div>
    <!-- BEGIN: Search form-->
    <div class="modal fade" id="search-modal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document" style="margin-top: 100px">
            <div class="modal-content">
                <form class="search-top-bar" action="#"><input class="form-control search-input" type="text" placeholder="Search..."><button class="reset input-search-icon" type="submit"><i
                            class="ft-search"></i></button><button class="reset input-search-close" type="button" data-dismiss="modal"><i class="ft-x"></i></button></form>
            </div>
        </div>
    </div>
    <!-- END: Search form-->

    <!-- BEGIN: Page backdrops-->
    <div class="sidenav-backdrop backdrop"></div>
    <div class="preloader-backdrop">
        <div class="page-preloader">Loading</div>
    </div>
    <!-- END: Page backdrops-->

    <!-- Scripts-->
    @include('admin.includes.script')

    <!-- PAGE LEVEL SCRIPTS-->
    @yield('script')

</body>

</html>
