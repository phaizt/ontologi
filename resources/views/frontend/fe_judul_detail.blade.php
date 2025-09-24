@extends('frontend')
@section('content')
<style type="text/css">
    label{
        text-align: right;
    }
    .panel{
    	margin-top: 50px;
    }
</style>
<section class="container">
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
                                <p>{!! $data['nim'] or '' !!}</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2">Nama</label>
                            <div class="col-sm-10">
                                <p>{!! isset($data['name']) ? ucwords($data['name']):'' !!}</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2">Angkatan</label>
                            <div class="col-sm-10">
                                <p>{!! $data['angkatan'] or '' !!}</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2">Judul</label>
                            <div class="col-sm-10">
                                <p>{!! $data['title'] or '' !!}</p>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2">Abstract</label>
                            <div class="col-sm-10">
                                {!! $data['abstract'] or '' !!}
                            </div>
                        </div>
                    </form>

                </div> <!-- /.panel-body -->
            </div> <!-- /.panel -->
        </div>
    </div>
</section>
@stop