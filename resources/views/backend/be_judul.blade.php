@extends('backend')
@section('content')
<style type="text/css">
    td.action{
        text-align: center;
    }
    td.action a{
        margin: 2px 5px;
    }
</style>
<section class="content-header">
    <h1>
        Judul
        <small>Management</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{!! url('e-admin') !!}"><i class="fa fa-home"></i></a></li>
        <li class="active">Judul</li>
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
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">Data Table With Full Features</h3>
                    <a href="{!! url('e-admin/judul/add') !!}" type="button" class="btn btn-primary btn-xs pull-right" style="margin:10px; color:#ffffff;"><i class="fa fa-plus"></i> Tambah</a>
                </div><!-- /.box-header -->
                <div class="box-body table-responsive">
                    <table id="data-table-1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nim</th>
                                <th>Nama</th>
                                <th>Judul</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        @if($data)
                            @foreach ($data as $key => $val)
                            <tr>
                                <td>{!! $key+=1 !!}</td>
                                <td>{!! $val['nim'] !!}</td>
                                <td>{!! $val['name'] !!}</td>
                                <td>{!! $val['title'] !!}</td>
                                <td class="action col-xs-1">
                                    <a href="{!! url('e-admin/judul/detail') !!}/{!! $val['id'] !!}" data-tooltip="tooltip" data-placement="top" title="Detail">
                                        <i class='fa fa-search'></i>
                                    </a>
                                    <a href="{!! url('e-admin/judul/edit') !!}/{!! $val['id'] !!}" data-tooltip="tooltip" data-placement="top" title="Edit">
                                        <i class='fa fa-edit'></i>
                                    </a>
                                    <a href="javascript:;" data-id="{!! $val['id'] !!}" class="del-judul" data-tooltip="tooltip" data-placement="top" title="Delete">
                                        <i class='fa fa-trash'></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        @endif
                        </tbody>
                    </table>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
        </div>
    </div>
</section>
<div class="modal fade" id="modal-delete" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="myModalLabel">
            Delete Data
          </h4>
        </div>
        <div class="modal-body">
          Anda Yakin menghapus Judul ini ??
        </div>
        <div class="modal-footer">
          <form action="{!! url('e-admin/judul/del') !!}" method="post">
            <input type="hidden" name="_token" value="{!! csrf_token() !!}">
            <a type="button" class="btn btn-primary" data-dismiss="modal">
              Close
            </a> 
            <input type="hidden" name="id" id="id-del">
            <button class="btn btn-danger" type="submit">
              Delete
            </button>
          </form>
        </div>
      </div>
    </div>
</div>
<script type="text/javascript">
    $('.del-judul').click(function() {
        $('#modal-delete').modal('show');
        $('#id-del').val($(this).attr('data-id'));
    });
</script>
@stop