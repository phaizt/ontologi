<?php namespace App\Http\Controllers;

use DB;
use App\Pagination;
use App\Models\Judul;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Helpers\Myhelper;
use Illuminate\Http\Request;
use ARC2;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;
use Legierski\AES\AES;

class FeJudulController extends Controller {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	private $px_sparql = "prefix ta: <http://www.semanticweb.org/faizrizky/ontologi_judul_ta#>
			PREFIX rdf: <http://www.w3.org/1999/02/22-rdf-syntax-ns#>
			PREFIX owl: <http://www.w3.org/2002/07/owl#>
			PREFIX xsd: <http://www.w3.org/2001/XMLSchema#>
			PREFIX rdfs: <http://www.w3.org/2000/01/rdf-schema#>";

	public function index(Request $request)
	{	
		$keyword = $request->input('key');
		if ($keyword == '') {
			return view('frontend.fe_judul', ['judul' => 'active']);
		}else{
			$judul = Judul::find(2);
			DB::table('temp_result')->truncate();
			
			$text = Myhelper::preprocess($keyword);
			$permutation = Myhelper::permutation($text);
			
			$query_expansion = $this->sparql_run($permutation, $text);
			$query_expansion = preg_replace("/[^A-Za-z ]/", " ", $query_expansion);
			$query_expansion = array_map('strtolower', $query_expansion);
			$item_per_page = 10;
			$current_page = ($request->input('page') == "") ? 1:$request->input('page');
			$offset = ($current_page*$item_per_page)-$item_per_page;

			$data = Judul::Semantic($query_expansion); //get data
			$count_pres = count($data->get());
			// if ($query_expansion) {
				$this->similirity($query_expansion);
				$data = array();

				$id_judul = DB::table('temp_result')->select('docId','weight')->where('docId', '!=', '0')
							->orderBy('weight', 'desc')->distinct()->groupBy('docId');
				$count = count($id_judul->get()); //count data
				
				$id_judul = $id_judul->limit($item_per_page)->offset($offset);
				if ($id_judul->get()) {
					foreach ($id_judul->get() as $idx => $key) {
						$res = Judul::find($key['docId']);
						if ($res) {
							$data[] = $res;
							$data[$idx]['weight'] = $key['weight'];
						}
					}
				}
			// }else{
			// 	$query_expansion = array('0' => $keyword);
				// $data = Judul::Semantic($query_expansion); //get data
				// $count = count($data->get());
			// 	$data = $data->limit($item_per_page)->offset($offset)->get();
			// 	$data = array_map("unserialize", array_unique(array_map("serialize", $data))); //remove diplicate array multi dimensi				
			// }
			$pagination = new Paginator($data, $count, $item_per_page, null,[
					'path'  => url('judul'),
				]); //create pagination
			
			// with query expantion
			$all_data = Judul::all()->count();
			$parsing = array(
					'judul' => 'active', 
					'data' => $data, 
					'count_result' => $count,
					'count_data' => $all_data,
					'count_pres' => $count_pres,
					'keyword' => $keyword,
					'pagination' => $pagination,
					'i' => ($offset+1),
					'permutation' => $permutation, 
					'relevance' => $query_expansion
				);
			return view('frontend.fe_search_result', $parsing);
		}
	}

	public function detail($id)
	{
		$judul = Judul::find($id);
		return view('frontend.fe_judul_detail', ['data' => $judul]);
	}

	// proses similirity tf.idf
	protected function similirity($keyword) {
		$keyword = is_array($keyword) ? $keyword:array('0' => $keyword);
		if ($keyword) {
			foreach ($keyword as $idx => $key) {			
				$count_data = DB::table('ta_judul')->count(); //count data judul
				$key_explode = explode(" ", $key);
				$key_weight = array();
				$key_lenght = '';
				for ($i=0; $i < count($key_explode); $i++) {
					$idf = 0;
					$count_term = DB::table('ta_indexing')->where('term', $key_explode[$i])->count(); //count data term i
					if($count_term<=0)
					{
						$count_term = 1;
					}
					$idf = log10($count_data/$count_term); //count idf
					$arr_idf[] = $idf;
					$key_lenght += pow($idf, 2);
				}
				$key_lenght = sqrt($key_lenght);
				if ($key_lenght == 0) {
					$key_lenght = 0.01;
				}
				// $similirity = 0;
				// get each term from temp_vector
				$qq = DB::table('temp_vector')->orderBy('docId')->get();
				foreach ($qq as $kk) {
					$dd = 0;
					$docId = $kk['docId'];
					$length_docId = $kk['lenght'];
					$result_term = DB::table('ta_indexing')->where('docId', $docId);
					if ($result_term->count() > 0) {
						foreach ($result_term->get() as $kkk) {
							for ($i=0; $i < count($key_explode); $i++) {
								if (trim($kkk['term']) == trim($key_explode[$i])) {
									$dd += $kkk['weight'] * $arr_idf[$i]; //dd = weight*idf
								}
							}
						}
					}
					if ($dd > 0) {			
						if ($idx == 0) {
							$sim = $dd / ($key_lenght * $length_docId);	//count similirity
						}else{
							$sim = $dd / ($key_lenght * $length_docId *2);	//count similirity
						}		
						$data = array(
							'key' => $key, 
							'docId' => $docId, 
							'weight' => $sim, 
							);
						DB::table('temp_result')->insert($data);
						// $similirity++;
					} else {
						$data = array(
							'key' => $key,
							'docId' => 0,
							'weight' => 0
							);
						DB::table('temp_result')->insert($data);
					}
				}
			}
		}
	} 

	protected function sparql_run($data, $keyword)
	{
		$data = array_unique($data);
		$dbconfig = array(
		  /* db */
		  'db_host' => 'localhost',
		  'db_name' => 'myta',
		  'db_user' => 'root',
		  'db_pwd' => '',
		  /* prefix db */
		  'store_name' => 'ta_arc',
		  /* stop after 100 errors */
		  'max_errors' => 100,
		  'sem_html_formats' => 'rdf',
		);

		//create instance with your configuration
		$store = ARC2::getStore($dbconfig);
		if (!$store->isSetUp()) {
		  	$store->setUp();	//setup n create database according to config
		}else{
			$store->reset();	//reset database (truncate all table arc)
		}
		$file = url('rdf_judul_ta.rdf');
		$store->query('LOAD <'.$file.'>');

		$arrIsPartOf = '';
		$arrEquivalent = '';
		$arrChild = '';
		$arrCurrent = '';
		$temp_partOf = '';
		if ($data) {
			foreach ($data as $key) {
				$result = $this->_currentClass($key, $store);
				if ($result) {
					$arrCurrent = (isset($result[0]) && $result[0]=="Class") ? $key:'';
				}
				$result = $this->_equivalentClass($key, $store);
				if ($result) {
					$arrEquivalent = array_unique($result);
				}
				$result = $this->_childParrentClass($key, $store);
				if ($result) {
					$arrChild = array_unique($result);
				}
				// $result = $this->_isPartOf($key, $store);
				// if ($result) {
				// 	 $temp_partOf = array_unique($result);
				// 	 $temp_partOf = str_replace('isPartOf', '', $temp_partOf[0]);
				// 	 $arrIsPartOf[] = $temp_partOf;
				// }
			}
		}
		// $arrResult[] = $keyword;
		$arrResult[] = $arrCurrent;
		// $arrIsPartOf = $this->_childClass($temp_partOf, $store);
		if ($arrChild) {
			foreach ($arrChild as $key) {
				$arrResult[] = $key;
			}
		}
		if ($arrEquivalent) {
			foreach ($arrEquivalent as $key) {
				$arrResult[] = $key;
			}
		}

		// $arrResult[] = $temp_partOf;
		// if ($arrIsPartOf) {
		// 	foreach ($arrIsPartOf as $key) {
		// 		$arrResult[] = $key;
		// 	}
		// }
		$arrResult = array_unique($arrResult); // remove redundant
		$arrResult = array_filter($arrResult); // remove empty index
		$arrResult = array_values($arrResult); // reindex array
		return $arrResult;
		
        // $errs = $store->getErrors();
        // if($errs = $store->getErrors())
        // {
        //     foreach($errs as $err)
        //     {
        //         echo "<p>".$err."</p>";
        //     }
        // }
	}

	protected function _currentClass($data, $store)
	{
		// current class
		$q = $this->px_sparql."
			SELECT ?subject
			WHERE { ta:".$data." rdf:type ?subject.
		}";
		$result = $this->_getDataSparql($q, $store);
		return $result;
	}

	// proses sparql
	protected function _equivalentClass($data, $store)
	{
		// eqivalent to
		$q = $this->px_sparql."
			SELECT ?subject
			WHERE {
				{ 
					ta:".$data." owl:equivalentClass ?subject
				}
				UNION
				{ 
					?subject owl:equivalentClass ta:".$data."
				}
				UNION
				{
					?subject rdfs:subClassOf ?object.
					?object owl:equivalentClass ta:".$data.".
				}
				UNION
				{
					?subject rdfs:subClassOf ?object.
					ta:".$data." owl:equivalentClass ?object.
				}
			}
		";
		$result = $this->_getDataSparql($q, $store);
		return $result;
	}

	protected function _childParrentClass($data, $store)
	{
		// child class
		$q = $this->px_sparql."
			SELECT ?subject
			WHERE {
				{ 
					ta:".$data." rdfs:subClassOf ?subject. 
				}
				UNION
				{ 
					?subject rdfs:subClassOf ta:".$data.".
				}
			}	
		";
		
		$result = $this->_getDataSparql($q, $store);
		return $result;
	}

	protected function _childClass($data, $store)
	{
		// child class
		$q = $this->px_sparql."
			SELECT ?subject
			WHERE { ?subject rdfs:subClassOf ta:".$data.".
		}";
		$result = $this->_getDataSparql($q, $store);
		return $result;
	}

	protected function _isPartOf($data, $store)
	{
		// eqivalent to
		$q = $this->px_sparql."
			SELECT ?subject
			WHERE { ?subject rdfs:domain ta:".$data.".
		}";
		$result = $this->_getDataSparql($q, $store);
		return $result;
	}

	protected function _getDataSparql($data, $store)
	{
		$data = array('0' => $data);
		$result_return = '';
		if ($data) {
			foreach ($data as $kk) {
				$result = $store->query($kk, 'rows');
			    if ($result){
			        //output results
			        foreach ($result as $row)
			        {
			        	if ($row) {
		        			$result_return[] = ARC2::splitURI($row['subject'])[1];
			        	}
			        }
			    }
			}
		}
		return $result_return;
	}

	// create index
	// protected function create_index(Request $request, $query, $data)
	// {		
	// 	if ($data) {
	// 		foreach ($data as $key) {
	// 			$docId = $key['id'];
	// 			$abstract = trim(preg_replace('/\s+/', ' ', $key['abstract']));
	// 			$judul = $key['title']." ".strip_tags($abstract);
	// 			$judul = Myhelper::preprocess($judul); // preprocess text
	// 			$judul_explode = explode(" ", trim($judul));
	// 			foreach ($judul_explode as $key => $val) {	
	// 				$result = DB::table('temp_index')->select('count')
	// 							->where('term', $judul_explode[$key])->where('docId', $docId);
	// 				if ($result->count() > 0) {
	// 					DB::table('temp_index')->where('term', $judul_explode[$key])->where('docId', $docId)->increment('count');
	// 				}else{
	// 					$data = array(
	// 						'term' => $judul_explode[$key], 
	// 						'docId' => $docId,
	// 						'count' => 1,
	// 					);
	// 					DB::table('temp_index')->insert($data);
	// 				}
	// 			}
	// 		}
	// 	}
	// }

	// count weight
	// protected function count_weight()
	// {
	// 	// count docId
	// 	$docId_count = DB::table('ta_indexing')->select('docid')->distinct()->count();
		
	// 	$result = DB::table('ta_indexing')->orderBy('id');
	// 	$weight_count = $result->count();
	// 	if ($weight_count > 0) {
	// 		foreach ($result->get() as $key) {
	// 			$tf = $key['count']; //term frequency / tf
	// 			$id = $key['id'];
	// 			// document frequency / df
	// 			$count_term = DB::table('ta_indexing')->where('term', $key['term'])->count();
	// 			// count weight tf*idf
	// 			$weight = $tf * log($docId_count/$count_term);
	// 			DB::table('ta_indexing')->where('id', $id)->update(array('weight' => $weight)); // update database
	// 		}
	// 	}
	// }

	// proses vector
	// protected function vector_lenght() {			
	// 	DB::table('ta_indexing')->select('docId')->distinct()->chunk(100, function ($query)
	// 	{
	// 		foreach ($query as $key) {
	// 			$docId = $key['docId'];	
				
	// 			$vector_lenght = 0;		
	// 			$weight = DB::table('ta_indexing')->select('weight')->where('docId', $docId);
	// 			if ($weight->count() > 0) {
	// 				foreach ($weight->get() as $kk) {
	// 					$vector_lenght += pow($kk['weight'], 2); //vector + weight2
	// 				}
	// 			}

	// 			$vector_lenght = sqrt($vector_lenght); //root square
	// 			$data = array(
	// 				'docId' => $docId,
	// 				'lenght' => $vector_lenght
	// 				);
	// 			$result = DB::table('temp_vector')->select('docId')->where('docId', $docId);
	// 			if ($result->count() > 0) {
	// 				// DB::table('temp_vector')->where('docId', $docId)->update($data);
	// 			}else{
	// 				DB::table('temp_vector')->insert($data);
	// 			}
	// 		}
	// 	});	
	// }

}
