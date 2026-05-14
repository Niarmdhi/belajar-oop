<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ProdukController extends BaseController
{
    public function index()
    
    {
    if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
    }

    return view('v_produk');
    }
}
