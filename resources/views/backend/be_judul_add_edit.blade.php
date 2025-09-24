@extends('backend')
@section('content')
<style type="text/css">
    label{
        text-align: right;
    }
    .alert{
        margin-left: 0;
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
            @if(isset($error))
            <div class="alert alert-dismissable alert-success">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <strong><center>{!! $error !!}</center></strong>
            </div><!-- end of alert -->
            @endif
            <div class="panel panel-info">
                <div class="panel-heading">
                    <label>Add/Edit Judul</label>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <form method="post" class="form-horizontal" action="{!! url('e-admin/judul/submit') !!}">
                        <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                        <input type="hidden" name="action" value="{!! $data['id'] or 'add' !!}">
                        <div class="form-group">
                            <label class="col-sm-2">NIM</label>
                            <div class="col-sm-8">
                                <input type="text" name="nim" class="form-control" value="{!! $data['nim'] or '' !!}" required="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2">Nama</label>
                            <div class="col-sm-8">
                                <input type="text" name="name" class="form-control" value="{!! $data['name'] or '' !!}" required="">
                            </div>
                        </div>
                        @if(isset($data['id']))
                        <div class="form-group">
                            <label class="col-sm-2">Angkatan</label>
                            <div class="col-sm-8">
                                <input type="text" name="angkatan" class="form-control" value="{!! $data['angkatan'] or '' !!}" required="">
                            </div>
                        </div>
                        @endif
                        <div class="form-group">
                            <label class="col-sm-2">Judul</label>
                            <div class="col-sm-8">
                                <input type="text" name="title" class="form-control" value="{!! $data['title'] or '' !!}" required="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2">Abstract</label>
                            <div class="col-sm-8">
                                <textarea class="ckeditor" id="editor1" rows="10" name="abstract" required="">
                                    {!! $data['abstract'] or '' !!}
                                </textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-sm-offset-2 col-sm-8">
                               <input type="submit" name="submit" value="Submit" class="btn btn-primary"/>
                            </div>
                        </div>
                    </form>

                </div> <!-- /.panel-body -->
            </div> <!-- /.panel -->
        </div>
    </div>
</section>
@stop