<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use App\Models\Modul;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ModulController extends Controller
{

  public function __construct() {
      $this->model = new Modul();
  }

public function menu() {
  if(Auth::check()) {
      $data['title'] = 'Data Menu';
      $data['menu'] = $this->model->db_menu();
  //nested looping
  foreach($data['menu'] as $key => $value) {
      $string = "$value->level_id";
      $level = explode(",", $string);

      $array = array();
      for($i = 0; $i < count($level); $i++) {
          $db = DB::table('level')
          ->select('nama')
          ->where('deleted', '0')
          ->where('id', $level[$i])
          ->orderBy('nama', 'ASC')
          ->first();
          $array[] = $db->nama;
      }
      $data['akses'][$value->id] = $array;
  }
  //nested looping
      return view('modul.menu.menu',$data);
  }
  return redirect()->route('login')->withErrors([
      'email' => 'Please login to access this system',
  ])->onlyInput('email');
}

public function menu_add() {
  if(Auth::check()) {
      $data['title'] = 'Tambah Menu';
      $data['level'] = $this->model->level();
      return view('modul.menu.add', $data);
  }

  return redirect()->route('login')->withErrors([
      'email' => 'Please login to access this system',
  ])->onlyInput('email');
}

public function menu_add_action(Request $request) : RedirectResponse {
  $level_id = $request->hak_akses;
  $hak_akses = implode(',', $level_id);

  $menu = $request->menu;
  $data = [
      'nama' => $menu,
      'uri' => $request->uri,
      'icon' => $request->icon,
      'tipe' => $request->tipe,
      'level_id' => $hak_akses,
      'created_by' => Auth::user()->id,
      'created_username' => Auth::user()->email,
      'created_at' => date('Y-m-d H:i:s')
  ];
  $db = DB::table('menu')->insert($data);
  if($db) {
      return redirect()->route('menu')->with(['success' => 'Data Berhasil Disimpan!']);
  } else {
      return redirect()->route('menu')->with(['danger' => 'Data Gagal Disimpan!']);
  }
}

public function menu_edit($params_id) {
  if(Auth::check()) {
      $decode_id = urldecode($params_id);
      $id = base64_decode($decode_id);

      $data['title'] = 'Ubah Menu';
      $data['level'] = $this->model->level();
      $data['e'] = $this->model->view_menu($id);
      return view('modul.menu.edit', $data);
  }

  return redirect()->route('login')->withErrors([
      'email' => 'Please login to access this system',
  ])->onlyInput('email');
}

public function menu_update(Request $request) {
  $level_id = $request->hak_akses;
  $hak_akses = implode(',', $level_id);
  $id = $request->menu_id;
  $menu = $request->menu;

  $data = [
      'nama' => $menu,
      'uri' => $request->uri,
      'icon' => $request->icon,
      'tipe' => $request->tipe,
      'level_id' => $hak_akses,
      'deleted' => $request->deleted,
      'updated_by' => Auth::user()->id,
      'updated_username' => Auth::user()->email,
      'updated_at' => date('Y-m-d H:i:s')
  ];
  DB::table('menu')->where('id', $id)->update($data);
  return redirect()->route('menu')
    ->with('success', 'Data Berhasil Diupdate!');
}

public function submenu($params_id) {
  if(Auth::check()) {
      $decode_id = urldecode($params_id);
      $id = base64_decode($decode_id);

      $data['title'] = 'Sub Menu';
      $data['sub'] = $this->model->db_submenu($id);

      foreach($data['sub'] as $key => $v) {
        $string = "$v->level_id";
        $level = explode(",", $string);
        $array = array();
        for($i=0; $i < count($level); $i++) {
          $db = DB::table('level')
          ->select('nama')
          ->where('deleted', '0')
          ->where('id', $level[$i])
          ->orderBy('nama', 'ASC')
          ->first();
          $array[] = $db->nama;
      }
      $data['akses'][$v->id] = $array;
  }
      $data['val_id'] = $params_id;
      return view('modul.sub_menu.sub_menu',$data);
  }

  return redirect()->route('login')->withErrors([
      'email' => 'Please login to access this system',
  ])->onlyInput('email');
}

public function submenu_add($params_id) {
  if(Auth::check()) {
      $decode_id = urldecode($params_id);
      $id = base64_decode($decode_id);

      $data['title'] = 'Tambah Sub Menu';
      $data['menu'] = $this->model->menu_modul($id);
      $data['level'] = $this->model->level();
      return view('modul.sub_menu.add', $data);
  }

  return redirect()->route('login')->withErrors([
      'email' => 'Please login to access this system',
  ])->onlyInput('email');
}

public function submenu_edit($params_id) {

  if(Auth::check()) {
      $decode_id = urldecode($params_id);
      $id = base64_decode($decode_id);
      $menu_id = DB::table('sub_menu')->select('menu_id')->where('id', $id)->first();

      $data['title'] = 'Edit Sub Menu';
      $data['menu'] = $this->model->menu_modul($menu_id->menu_id);
      $data['level'] = $this->model->level();
      $data['e'] = $this->model->db_submenu_row($id);
      return view('modul.sub_menu.edit', $data);
  }

  return redirect()->route('login')->withErrors([
      'email' => 'Please login to access this system',
  ])->onlyInput('email');
}

public function submenu_add_action(Request $request) : RedirectResponse {
  $level_id = $request->hak_akses;
  $hak_akses = implode(',', $level_id);

  $sub_menu = $request->sub_menu;
  $data = array(
      'menu_id' => $request->menu_id,
      'nama' => $sub_menu,
      'uri' => $request->uri,
      'icon' => $request->icon,
      'level_id' => $hak_akses,
      'created_by' => Auth::user()->id,
      'created_username' => Auth::user()->email,
      'created_at' => date('Y-m-d H:i:s')
  );
  $db = DB::table('sub_menu')->insert($data);
  if($db) {
    return redirect()->route(
      'sub_menu',
      urlencode(base64_encode($request->menu_id))
    )->with('success', 'Data Berhasil Disimpan!');
  } else {
    return redirect()->route(
        'sub_menu',
        urlencode(base64_encode($request->menu_id))
    )->with('danger', 'Data Gagal Disimpan!');
  }
}

public function submenu_update($id, Request $request) : RedirectResponse {
  $level_id = $request->hak_akses;
  $hak_akses = implode(',', $level_id);

  $sub_menu = $request->sub_menu;
  $data = array(
      'menu_id' => $request->menu_id,
      'nama' => $sub_menu,
      'uri' => $request->uri,
      'icon' => $request->icon,
      'level_id' => $hak_akses,
      'deleted' => $request->deleted,
      'updated_by' => Auth::user()->id,
      'updated_username' => Auth::user()->email,
      'updated_at' => date('Y-m-d H:i:s')
  );
  $db = DB::table('sub_menu')->where('id',$id)->update($data);
  if($db) {
    return redirect()->route(
      'sub_menu',
      urlencode(base64_encode($request->menu_id))
    )->with('success', 'Data Berhasil Diupdate!');
  } else {
    return redirect()->route(
        'sub_menu',
        urlencode(base64_encode($request->menu_id))
    )->with('danger', 'Data Gagal Diupdate!');
  }
}

public function modul_sub_menu(Request $request) {
  $level_akses = Auth::user()->level_id;
  $menu_id = [$request->menu_id];

  $db = DB::table('sub_menu AS a')
  ->select('a.id', 'a.menu_id', 'a.nama AS sub_menu', 'a.icon AS icon_sub', 'a.uri AS function', 'b.uri AS class',)
  ->join('menu AS b', 'a.menu_id', '=', 'b.id')
  ->whereIn('a.menu_id', $menu_id)
  ->where('a.deleted','0')
  ->where('b.deleted', '0')
  ->whereRaw('FIND_IN_SET(?, b.level_id) > 0', [$level_akses])
  // ->groupBy('a.id')
  ->orderBy('a.nama', 'ASC')
  ->get();

  $array = array();
  foreach($db as $key => $row) {

  $count_notif = '';
  switch ($row->id) {
    case '19':
      $count_notif = '17';
      break;
    case '16':
      $count_notif = '21';
      break;
    case '18':
      $count_notif = '15';
      break;
  }

  $array[] = array(
    'id' => $row->id,
    'menu_id' => $row->menu_id,
    'sub_menu' => $row->sub_menu,
    'class' => $row->class,
    'function' => $row->function,
    'total' => $count_notif,
    'icon_sub' => $row->icon_sub,
    'uri_sub' => $row->function,
  );
}
echo json_encode($array);
}

public function all_menu(Request $request) {
$level_akses = Auth::user()->level_id;

//menu tunggal
$menu = DB::table('menu AS a')
->select('a.id', 'a.icon', 'a.nama AS menu', 'a.uri AS class')
->where('a.deleted','0')
->where('a.tipe','menu')
->whereRaw('FIND_IN_SET(?, a.level_id) > 0', [$level_akses])
->orderBy('a.nama','ASC')
->get();
//menu tunggal

//sub menu
$dropdown = DB::table('menu')
->select('id', 'icon', 'nama AS menu', 'uri AS class')
->where('deleted','0')
->where('tipe','dropdown')
->whereRaw('FIND_IN_SET(?, level_id) > 0', [$level_akses])
->orderBy('nama','ASC')
->get();
//sub menu

$dropdown_ids = $dropdown->pluck('id')->toArray();
$grouped_sub = [];

if (count($dropdown_ids) > 0) {
    $all_sub_items = DB::table('sub_menu AS a')
        ->select('a.id', 'a.menu_id', 'a.nama AS sub_menu', 'a.icon AS icon_sub', 'a.uri AS function', 'b.uri AS class')
        ->join('menu AS b', 'a.menu_id', '=', 'b.id')
        ->whereIn('a.menu_id', $dropdown_ids)
        ->where('a.deleted', '0')
        ->where('b.deleted', '0')
        ->whereRaw('FIND_IN_SET(?, b.level_id) > 0', [$level_akses])
        ->orderBy('a.nama', 'ASC')
        ->get();

    foreach ($all_sub_items as $row) {
        $count_notif = '';
        switch ($row->id) {
            case '19':
                $count_notif = '17';
                break;
            case '16':
                $count_notif = '21';
                break;
            case '18':
                $count_notif = '15';
                break;
        }

        $grouped_sub[$row->menu_id][] = array(
            'id' => $row->id,
            'menu_id' => $row->menu_id,
            'sub_menu' => $row->sub_menu,
            'class' => $row->class,
            'function' => $row->function,
            'total' => $count_notif,
            'icon_sub' => $row->icon_sub,
            'uri_sub' => $row->function,
        );
    }
}

$array = array();
foreach($menu as $ket => $menu_tunggal) {
  $array['menu_tunggal'][] = $menu_tunggal;
}
foreach($dropdown as $key => $sub) {
  $array['sub_menu'][] = $sub;
}
$array['grouped_sub'] = $grouped_sub;

echo json_encode($array);
}

}