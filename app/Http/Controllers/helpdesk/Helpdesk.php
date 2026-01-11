<?php

namespace App\Http\Controllers\helpdesk;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Helpdesk extends Controller
{

  public function __construct() {
      // $this->model = new Modul();
  }

  public function total_helpdesk() {
    $data = array(
      'total' => '7'
    );
    echo json_encode($data);
  }

  public function helpdesk_in() {
    $data = array();
    for($i = 0; $i < 5; $i++) {
      $data[] = array(
        'url' => 'https://www.youtube.com/',
        'image' => 'https://static-00.iconduck.com/assets.00/user-icon-1024x1024-dtzturco.png',
        'name' => 'Diky Anwar', // batasi jangan sampai panjang
        'helpdesk' => 'Tolong bantuannya untuk memperbaiki system error', //batasi jangan sampai panjang
        'waktu' => '2 Hari yang lalu'
      );
    }
    echo json_encode($data);
  }

}
