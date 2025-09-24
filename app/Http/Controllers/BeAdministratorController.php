<?php namespace App\Http\Controllers;

use App\Http\Requests;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use DB;
use App\Models\Admin;
use App\Helpers\Myhelper;

class BeAdministratorController extends Controller {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		$data = Admin::where('type', '1')->get()->toArray();
		return view('backend.be_admin', ['data' => $data, 'user' => 'active', 'admin' => 'active']);
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create()
	{
		return view('backend.be_admin_add_edit', ['user' => 'active', 'admin' => 'active']);
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @return Response
	 */
	public function store(Request $request)
	{
		$action = $request->input('action');
		$arr = array('name', 'email', 'password');
		$arrData = array();
		foreach ($arr as $key) {
			$arrData[$key] = $request->input($key);
		}
		$arrData['password'] = Myhelper::encrypt_text($arrData['password']);
		// dd($arrData);
		if ($action == 'add') {
			$data = Admin::create($arrData);
			$msg = Myhelper::refresh_page('Sukses Menambah Data', url('e-admin/administrator'));
		}else{
			$data = Admin::find($action);
			$data->update($arrData);
			$msg = Myhelper::refresh_page('Sukses Merubah Data', url('e-admin/administrator'));
		}
		return view('backend.be_admin_add_edit', ['data' => $data, 'error' => $msg]);
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show($id)
	{
		// 
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function edit($id)
	{
		$data = Admin::find($id);
		if (count($data) == 0 || $data['type'] == 0 && session('admin_type') == 1) {
			return redirect('e-admin/administrator');
		}
		// if () {
		// 	# code...
		// }
		$data['password'] = Myhelper::decrypt_text($data['password']);
		return view('backend.be_admin_add_edit', ['data' => $data ,'user' => 'active', 'admin' => 'active']);
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function update($id)
	{
		//
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id)
	{
		$del = Admin::find($id);
		$newUser = $del['email']."-".time();
		$del->email = $newUser;
		$del->save();
		$del->delete();
		$msg = Myhelper::refresh_page('Sukses Menghapus Data', url('e-admin/administrator'));		
		$data = Admin::where('type', '1')->get();
		return view('backend.be_admin', ['data' => $data, 'user' => 'active', 'admin' => 'active', 'error' => $msg]);
	}

}
