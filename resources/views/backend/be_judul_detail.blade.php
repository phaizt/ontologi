@extends('backend')
@section('content')
<style type="text/css">
    label{
        text-align: right;
    }
</style>
<section class="content-header">
    <h1>
        Judul
        <small>Management</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{!! url('e-admin') !!}"><i class="fa fa-home"></i></a></li>
        <li><a href="{!! url('e-admin/judul') !!}"></i> Judul</a></li>
        <li class="active">Detail</li>
    </ol>
</section>
<section class="content">
    <div class="row">
        <div class="col-xs-12">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <label>Detail Data Judul</label>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <form method="post" class="form-horizontal"> 
                        <div class="form-group">
                            <label class="col-sm-2">NIM</label>
                            <div class="col-sm-10">
                                <p>{!! $data['nim'] !!}</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2">Nama</label>
                            <div class="col-sm-10">
                                <p>{!! ucwords($data['name']) !!}</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2">Angkatan</label>
                            <div class="col-sm-10">
                                <p>{!! $data['angkatan'] !!}</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2">Judul</label>
                            <div class="col-sm-10">
                                <p>{!! $data['title'] !!}</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2">Abstract</label>
                            <div class="col-sm-10">
                                {!! $data['abstract'] !!}
                            </div>
                        </div>
                    </form>

                </div> <!-- /.panel-body -->
            </div> <!-- /.panel -->
        </div>
    </div>
</section>
@stop