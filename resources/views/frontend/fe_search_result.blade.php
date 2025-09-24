@extends('frontend')
@section('content')
<link href="{!! asset('assets/css/search_result.css') !!}" rel="stylesheet">
<style type="text/css">
	pre.sf-dump{
		z-index: 1 !important;
	}
</style>
<section class="search">
	<div class="container">
		<div class="col-xs-12">
			<div class="row">
				<form class="form-horizontal form-search" action="{!! url('judul') !!}" method="get">
		        	<div class="col-sm-12">
		            	<div class="form-group">
		            		<div class="input-group">
								<input type="text" class="form-control" name="key" value="{!! $keyword or '' !!}">
								{{-- <input type="hidden" name="_token" value="{{ csrf_token() }}"> --}}
								<span class="input-group-btn">
									<button class="btn btn-info" type="sumbit">
										<i class="fa fa-search visible-xs"></i>
										<span class="hidden-xs">Cari</span>
									</button>
								</span>
							</div>
		            	</div>
		            	<div class="panel-group" id="panel-detail">
							<div class="">
								<div class="panel-heading">
									 <a class="panel-title collapsed" data-toggle="collapse" data-parent="#panel-detail" href="#panel-show">
									 Show detail
									 </a>
								</div>
								<div id="panel-show" class="panel-collapse collapse">
									<div class="panel-body">
										<h2>Permutasi</h2>
										{!! dump($permutation) !!}
										<h2>Relevansi</h2>
										{!! dump($relevance) !!}									
									</div>
								</div>
							</div>
						</div>
		            </div>
		        </form>
			</div>
		</div>
	    <hgroup class="mb20">
			<h1>Hasil Pencarian</h1>
			<h2 class="lead">
				<strong class="text-danger">pres {!! $count_pres or 0 !!}</strong> 
				<br>
				<strong class="text-danger">{!! $count_result or 0 !!}</strong> 
				dari
				<strong class="text-danger">{!! $count_data or 0 !!}</strong> 
				hasil ditemukan untuk pencarian 
				<strong class="text-danger">{!! $keyword or '' !!}</strong>
			</h2>								
		</hgroup>
	    <section class="col-xs-12 col-sm-6 col-md-12">
	    	@if ($data)
	    		@foreach ($data as $key)
	    			<article class="search-result row">
						<div class="col-xs-12 col-sm-12 excerpet">
							<h3>
								<a href="{!! url('judul/detail') !!}/{!! $key['id'] !!}" title="" target="_blank">
									{!! $i++ !!}. {!! isset($key['title']) ? ucfirst($key['title']):''; !!}
								</a>
							</h3>
							<p>
								{!! isset($key['abstract']) ? substr($key['abstract'], 0, 200).'...':''; !!}
							</p>
							<span class="tribute">{!! $key['name'] or '' !!} - {!! $key['nim'] or '' !!}</span>
							<br>
							<span class="tribute">weight : {!! $key['weight'] or '' !!}</span>
						</div>
						<span class="clearfix borda"></span>
					</article>
	    		@endforeach
	    	@endif
		</section>
		{!! $pagination->appends(['key' => $keyword])->render() !!}
	</div>
</section>
<script type="text/javascript">
	$('.panel-title').click(function() {
		var a = $(this).html().trim();
		if (a == "Show detail") {
			$(this).html("Hide detail");
		}else{
			$(this).html("Show detail");
		}
	});
</script>
@stop