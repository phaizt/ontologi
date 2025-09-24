<?php namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use DB;
use App\Models\Judul;

class Kernel extends ConsoleKernel {

	/**
	 * The Artisan commands provided by your application.
	 *
	 * @var array
	 */
	protected $commands = [
		'App\Console\Commands\Inspire',
	];

	/**
	 * Define the application's command schedule.
	 *
	 * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
	 * @return void
	 */
	protected function schedule(Schedule $schedule)
	{
		// $schedule->command('inspire')
		// 		 ->hourly();
		$h = (int) date('H');
		if ($h >= 1 && $h <=4) {
			$schedule->call(function () {
				$res = Judul::where('change_status', 1)->limit(10)->get();
				if ($res) {
					foreach ($res as $key) {
						$this->count_weight($key['id']);
						$this->vector_lenght($key['id']);
						$up = Judul::find($key['id']);
						$up->change_status = 0;
						$up->save();
					}
				}
	        })->everyFiveMinutes();	
		}
	}

	protected function count_weight($docId)
	{
		// count docId
		$count_data = DB::table('ta_judul')->count(); //n
		$result = DB::table('ta_indexing')->where('docId', $docId)->orderBy('id');		
		$weight_count = $result->count();
		if ($weight_count > 0) {
			foreach ($result->get() as $key) {
				$tf = $key['tf']; //term frequency / tf
				$id = $key['id'];
				// document frequency / df
				$df = DB::table('ta_indexing')->where('term', $key['term'])->count();
				// count weight tf*idf
				$idf = log10($count_data/$df);
				$weight = $tf * $idf;
				DB::table('ta_indexing')->where('id', $id)->update(array('df' => $df, 'idf' => $idf, 'weight' => $weight)); // update database
			}
		}
	}

	protected function vector_lenght($docId) {
		$query = DB::table('ta_indexing')->select('docId')->where('docId', $docId)->distinct()->get();
		foreach ($query as $key) {
			$docId = $key['docId'];
			$vector_lenght = 0;		
			$weight = DB::table('ta_indexing')->select('weight')->where('docId', $docId);
			if ($weight->count() > 0) {
				foreach ($weight->get() as $kk) {
					$vector_lenght += pow($kk['weight'], 2); //vector + weight2
				}
			}

			$vector_lenght = sqrt($vector_lenght); //root square
			$data = array(
				'docId' => $docId,
				'lenght' => $vector_lenght
				);
			$result = DB::table('temp_vector')->select('docId')->where('docId', $docId);
			if ($result->count() > 0) {
				// DB::table('temp_vector')->where('docId', $docId)->update($data);
			}else{
				DB::table('temp_vector')->insert($data);
			}
		}
	}

}
