@extends('frontend')
@section('content')
    <section id="feature" class="search-container">
        <div class="container">
            <div class="mb-top"></div>
            <div class="center wow fadeInDown page-title">
                <h2>Pencarian Judul Tugas Akhir dengan Ontologi</h2>
            </div>
            <form class="form-horizontal form-search" action="{!! url('judul') !!}" method="get">
            	<div class="col-sm-8 col-sm-offset-2">
	            	<div class="form-group">
	            		<div class="input-group">
							<input type="text" class="form-control" placeholder="Judul Tugas Akhir" name="key">
							{{-- <input type="hidden" name="_token" value="{{ csrf_token() }}"> --}}
							<span class="input-group-btn">
								<button class="btn btn-info" type="sumbit">
									<i class="fa fa-search visible-xs"></i>
									<span class="hidden-xs">Cari</span>
								</button>
							</span>
						</div>
	            	</div>
	            </div>
            </form>
        </div><!--/.container-->
    </section><!--/#feature-->
@stop