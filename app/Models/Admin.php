<?php namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Admin extends Model {
	use SoftDeletes;
	protected $table = 'ta_users';
	protected $fillable = array('name', 'email', 'password');
	public function scopeCurrentAdmin($query, $username)
	{
		return $query->where('email', $username);
	}
}
