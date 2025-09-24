<?php namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Judul extends Model{

	use SoftDeletes;

	/**
	 * The database table used by the model.
	 *
	 * @var string
	 */
	protected $table = 'ta_judul';

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array
	 */
	protected $fillable = ['nim', 'name', 'angkatan', 'title', 'abstract'];

	/**
	 * The attributes excluded from the model's JSON form.
	 *
	 * @var array
	 */
	// protected $hidden = ['password', 'remember_token'];
	public function scopeOrder($query, $order, $type = 'asc')
	{
		return $query->orderBy($order,$type);
	}

	public function scopeSemantic($query, $data)
	{
		$data = is_array($data) ? $data:explode(' ', $data);
		$data = preg_replace("/[^A-Za-z ]/", " ", $data);
		$data = array_map('strtolower', $data);
		if ($data) {
			$result = \DB::table($this->table)->where('title','like','%'.$data[0].'%')->orWhere('abstract','like','%'.$data[0].'%')->distinct();
			if (isset($data[0])) {
				unset($data[0]);
				$data = array_values($data);
			}
			if ($data) {
				foreach ($data as $key) {
					$subquery = \DB::table($this->table)->where('title','like','%'.$key.'%')->orWhere('abstract','like','%'.$key.'%')->distinct();
					$result = $result->union($subquery);
				}
			}
			return $result;
		}
	}

}
