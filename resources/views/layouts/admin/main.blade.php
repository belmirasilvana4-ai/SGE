<!doctype html>
<html class="no-js" lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>

    
</head>
<body>
    <div id="preloader"></div>
    <div id="wrapper" class="wrapper bg-ash">

        @include('layouts.admin.header')

        <div class="dashboard-page-one">

            @include('layouts.admin.sidebar')

            <div class="dashboard-content-one">
                @yield('content')

                @include('layouts.admin.footer')
            </div>
        </div>
    </div>
