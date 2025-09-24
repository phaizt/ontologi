<style type="text/css">
.form-signin
{
    max-width: 330px;
    padding: 15px;
    margin: 0 auto;
}
.form-signin .form-signin-heading, .form-signin .checkbox
{
    margin-bottom: 50px;
}
.form-signin .checkbox
{
    font-weight: normal;
}
.form-signin .form-control
{
    position: relative;
    font-size: 16px;
    height: auto;
    padding: 10px;
    background-color: #f7f7f7;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
}
.account-wall
{
	display: inline-block;
    margin-top: 20px;
    padding: 20px;
    background-color: #ffffff;
    -moz-box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
    -webkit-box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
    box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.3);
    width: 300px;
}
.login-title
{
    color: #555;
    font-size: 18px;
    font-weight: 400;
    display: block;
}
.title-login{
	padding: 0;
	margin: 0 !important;
	font-weight: bold;
	font-size: 24px !important;
}
.no-padding{
	padding: 0 !important;
}
</style>
@extends('frontend')
@section('content')
    <section id="feature" class="search-container">
        <div class="container">
		    <div class="row">
		    	<div class="mb-top"></div>
		    	<div class="col-xs-12 center">
		    		@if (count($errors) > 0)
						<div class="alert alert-danger">
								@foreach ($errors->all() as $error)
									<label>{{ $error }}</label>
								@endforeach
						</div>
					@endif
		            <div class="account-wall">
		            	<center><h2 class="title-login">FORM LOGIN</h2></center>
		                <form class="form-signin" role="form" method="POST" action="{{ url('/auth/login') }}">
						<input type="hidden" name="_token" value="{{ csrf_token() }}">
		                	<hr>
		                	<div class="row">
		                		<div class="form-group">
			                		<input type="text" class="form-control" name="email" value="{{ old('email') }}" placeholder="E-Mail" required>
			                	</div>
			                	<div class="form-group">
				                	<input name="password" type="password" class="form-control" placeholder="Password" required>
				                </div>
				                <div class="form-group col-sm-6 col-sm-12 pull-right no-padding">
				                	<button class="btn btn-lg btn-info btn-block" type="submit">
					                    Sign in <i class="fa fa-sign-in"></i>
				                    </button>
				                </div>
		                	</div>
		                </form>
		            </div>
		    	</div>
		    </div>
		</div>
    </section><!--/#feature-->
@stop