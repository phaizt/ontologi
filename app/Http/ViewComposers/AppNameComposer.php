<?php namespace App\Http\ViewComposers;
use Illuminate\Contracts\View\View;

/**
* 
*/
class AppNameComposer
{
	
	public function compose(View $view)
	{
		$view->with('APP_PREFIX', 'faiz_ontologi_');
	}
}