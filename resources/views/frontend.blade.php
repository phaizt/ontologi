<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Teknik Informatika - UMM</title>
    
    <!-- core CSS -->
    <link href="{!! asset('assets/css/bootstrap.min.css') !!}" rel="stylesheet">
    <link href="{{ asset('assets/css/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{!! asset('assets/css/animate.min.css') !!}" rel="stylesheet">
    <link href="{!! asset('assets/css/prettyPhoto.css') !!}" rel="stylesheet">
    <link href="{!! asset('assets/css/main.css') !!}" rel="stylesheet">
    <link href="{!! asset('assets/css/responsive.css') !!}" rel="stylesheet">
    <link href="{!! asset('assets/css/frontend.css') !!}" rel="stylesheet">
    <link href="{{ asset('assets/css/datatables/dataTables.bootstrap.css') }}" rel="stylesheet" type="text/css" />
    <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
    <script src="js/respond.min.js"></script>
    <![endif]-->       
    <link rel="shortcut icon" href="{!! asset('assets/img/logo_umm.png') !!}">
    <script src="{!! asset('assets/js/jquery.js') !!}"></script>
    <!-- <link rel="apple-touch-icon-precomposed" sizes="144x144" href="images/ico/apple-touch-icon-144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="images/ico/apple-touch-icon-114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="images/ico/apple-touch-icon-72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="images/ico/apple-touch-icon-57-precomposed.png"> -->
</head><!--/head-->

<body class="homepage">

    <header id="header" class="fixed-header">
        <nav class="navbar navbar-inverse" role="banner">
            <div class="container">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="{!! url('/'); !!}">
                        <h2 style="color: #ffffff;">
                            <i class="fa fa-home fa-lg"></i> IT - UMM
                        </h2>
                    </a>
                </div>
                
                <div class="collapse navbar-collapse navbar-right">
                    <ul class="nav navbar-nav">
                        <li class="{!! $home or '' !!}"><a href="{!! url(); !!}">Home</a></li>
                        <li class="{!! $judul or '' !!}">
                            <a href="{!! url('judul'); !!}">Direktori Judul</a>
                        </li> 
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                Pendaftaran <i class="fa fa-angle-down"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a href="http://pkn.simanta.net" target="_blank">Praktek Kerja Nyata</a></li>
                                <li><a href="http://pkn.simanta.net" target="_blank">Tugas Akhir</a></li>
                            </ul>
                        </li>
                        <li><a href="contact-us.html">Contact</a></li>                        
                    </ul>
                </div>
            </div><!--/.container-->
        </nav><!--/nav-->
        
    </header><!--/header-->

    @yield('content')

    <footer id="footer" class="midnight-blue">
        <div class="container">
            <div class="row">
                <div class="col-xs-10">
                    &copy; 2015 Teknik Informatika UMM powered by Faiz Rizky
                </div>
                <div class="col-sm-2">
                    <ul class="pull-right">
                        <li><a href="javascript:;" class="btt" title="Back To Top"><i class="fa fa-chevron-up"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer><!--/#footer-->
    <script src="{!! asset('assets/js/bootstrap.min.js') !!}"></script>
    <script src="{{ asset('assets/js/plugins/datatables/jquery.dataTables.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/js/plugins/datatables/dataTables.bootstrap.js') }}" type="text/javascript"></script>
    <script src="{!! asset('assets/js/jquery.prettyPhoto.js') !!}"></script>
    <script src="{!! asset('assets/js/jquery.isotope.min.js') !!}"></script>
    <script src="{!! asset('assets/js/main.js') !!}"></script>
    <script src="{!! asset('assets/js/wow.min.js') !!}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.btt').click(function () {
                $('html, body').animate({
                    scrollTop: 0
                }, 1000); //scrolling
            });
            $('.nav').on('click', 'li', function(){
                $('.nav li').removeClass('active');
                $(this).addClass('active');
            });
        });
    </script>
</body>
</html>