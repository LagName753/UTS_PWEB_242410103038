<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class PageController extends BaseController
{
    public function Login()
    {
        return view('login');
    }

    public function Dashboard(Request $request)
    {
        $username = $request->query('username', 'Guest'); 
        $dataBarang = $this->getDataBarang();
        
        return view('dashboard', [
            'username' => $username,
            'totalBarang' => count($dataBarang)
        ]);
    }

    public function Profile(Request $request)
    {
        $username = $request->query('username', 'Guest');
        return view('profile', ['username' => $username]);
    }

    public function Inventory()
    {
        return view('inventory', ['listBarang' => $this->getDataBarang()]);
    }

    public function handleLogin(Request $request)
    {
        $username = $request->input('username');
        return redirect()->route('dashboard', ['username' => $username]);
    }

    private function getDataBarang()
    {
        return [
            ['id' => 'B001', 'nama' => 'Indomie Goreng', 'stok' => 68],
            ['id' => 'B002', 'nama' => 'Beras Sania 5kg', 'stok' => 25],
            ['id' => 'B003', 'nama' => 'Gudang Garam Filter', 'stok' => 24],
            ['id' => 'B004', 'nama' => 'Paramex', 'stok' => 13]
        ];
    }
}