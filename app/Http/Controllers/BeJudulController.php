<?php namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use DB;
use Session;
use App\Models\Judul;
use Illuminate\Http\Request;
use App\Helpers\Myhelper;

class BeJudulController extends Controller {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		$judul = Judul::all();
		return view('backend.be_judul', ['data' => $judul, 'judul' => 'active']);
	}

	public function add()
	{
		return view('backend.be_judul_add_edit', ['judul' => 'active']);
	}

	public function edit($id)
	{
		$judul = Judul::find($id);
		return view('backend.be_judul_add_edit', ['data' => $judul, 'judul' => 'active']);
	}

	public function detail($id)
	{
		$judul = Judul::find($id);
		return view('backend.be_judul_detail', ['data' => $judul, 'judul' => 'active']);
	}

	public function submit(Request $request)
	{
		$action = $request->input('action');
		$arr = array('nim', 'name', 'angkatan', 'title', 'abstract');
		$arrData = array();
		foreach ($arr as $key) {
			$arrData[$key] = $request->input($key);
		}
		if ($action == 'add') {
			if (substr($arrData['nim'], 0,2) == "20") {
				$arrData['angkatan'] = substr($arrData['nim'], 0, 4);
			}else{
				$arrData['angkatan'] = '20'.substr($arrData['nim'], 0, 2);
			}
			$judul = Judul::create($arrData);
			$arrData['id'] = $judul['id'];
			$this->create_index($arrData, 'add');
			DB::table('ta_judul')->update(['change_status' => 1]);
			$msg = Myhelper::refresh_page('Sukses Menambah Data', url('e-admin/judul'));
		}else{
			$judul = Judul::find($action);
			$judul->update($arrData);
			$arrData['id'] = $action;
			$this->create_index($arrData, 'edit');
			$msg = Myhelper::refresh_page('Sukses Merubah Data', url('e-admin/judul'));
		}
		return view('backend.be_judul_add_edit', ['data' => $judul, 'error' => $msg, 'judul' => 'active']);
	}

	public function del(Request $request)
	{
		$id = $request->input('id');
		$del = Judul::find($id);
		$del->delete();
		DB::table('ta_indexing')->where('docId', $id)->delete();
		$judul = Judul::all();
		DB::table('ta_judul')->update(['change_status' => 1]);
		$msg = Myhelper::refresh_page('Sukses Menghapus Data', url('e-admin/judul'));
		return view('backend.be_judul', ['data' => $judul, 'error' => $msg, 'judul' => 'active']);
	}

	protected function create_index($data, $action='add')
	{
		if ($action=='edit') {
			DB::table('ta_indexing')->where('docId', $data['id'])->delete();
		}
		DB::statement('ALTER TABLE ta_indexing AUTO_INCREMENT = 1');
		$docId = $data['id'];
		$abstract = trim(preg_replace('/\s+/', ' ', $data['abstract']));
		$judul = $data['title']." ".strip_tags($abstract);
		$judul = Myhelper::preprocess($judul); // preprocess text
		$judul_explode = explode(" ", trim($judul));
		foreach ($judul_explode as $key => $val) {	
			$result = DB::table('ta_indexing')->select('count')
						->where('term', $judul_explode[$key])->where('docId', $docId);
			if ($result->count() > 0) {
				DB::table('ta_indexing')->where('term', $judul_explode[$key])->where('docId', $docId)->increment('tf');
			}else{
				$key = array(
					'term' => $judul_explode[$key], 
					'docId' => $docId,
					'tf' => 1,
				);
				DB::table('ta_indexing')->insert($key);
			}
		}
		$this->count_weight($docId);
		$this->vector_lenght($docId);
	}

	protected function count_weight($docId)
	{
		// count docId
		$count_data = DB::table('ta_judul')->count();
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
