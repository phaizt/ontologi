@extends('backend')
@section('content')
<section class="content-header">
    <h1>
        Dashboard
        <small>Control panel</small>
    </h1>
    <ol class="breadcrumb">
        <li class="active"><a href="#"><i class="fa fa-dashboard"></i> Dashboard</a></li>
    </ol>
</section>
<section class="content">

    <!-- Main row -->
    <div class="row">
        <section class="col-sm-12">
            <center>
                <h2>Selamat Datang {!! session('admin_name') !!}</h2>
            </center>
        </section>
    </div><!-- /.row (main row) -->

</section><!-- /.content -->
@stop