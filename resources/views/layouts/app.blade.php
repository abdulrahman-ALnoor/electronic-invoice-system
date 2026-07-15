<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>

        @yield('title')

    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <style>

        body{

            background: #f5f7fb;

            font-family: Tahoma, sans-serif;

            min-height: 100vh;
        }

        .navbar-custom{

            background: white;

            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        .brand-title{

            color: #0d6efd;

            font-weight: bold;

            font-size: 22px;
        }

        .main-container{

            padding-top: 40px;

            padding-bottom: 40px;
        }

        .card{

            border: none;

            border-radius: 15px;

            overflow: hidden;
        }

        .card-header{

            background: white;

            border-bottom: 1px solid #eee;
        }

        .table th{

            background: #f8f9fa;
        }

        .btn{

            border-radius: 10px;
        }

        @media(max-width:768px){

            .table{

                font-size: 14px;
            }

            .btn{

                width: 100%;

                margin-bottom: 5px;
            }

        }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-custom">

    <div class="container">

        <a class="navbar-brand brand-title"
           href="{{ route('invoices.index') }}">

            نظام الفواتير

        </a>

    </div>

</nav>

<div class="container main-container">

    @yield('content')

</div>

</body>

</html>
