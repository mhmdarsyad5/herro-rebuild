<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Solution;

class SolutionController extends Controller
{
    public function retail()
    {
        $retails =  Solution::where('industry', 'Retail/Grosir' )->get();
        
        return view('layouts.solusi.retail', compact('retails'));
    }

    public function makanan()
    {
        $makanans = Solution::where('industry', 'Makanan/Farmasi')->get();

        return view('layouts.solusi.makanan', compact('makanans'));
    }

    public function logistik()
    {
        $logistiks = Solution::where('industry', 'Transport/Logistik')->get();

        return view('layouts.solusi.logistik', compact('logistiks'));
    }

    public function pabrik()
    {
        $pabriks = Solution::where('industry', 'Pabrik')->get();

        return view('layouts.solusi.pabrik', compact('pabriks'));
    }

    public function automotive()
    {
        $automotives = Solution::where('industry', 'Autonomous')->get();

        return view('layouts.solusi.automotive', compact('automotives'));
    }

    public function pelabuhan()
    {
        $pelabuhans = Solution::where('industry', 'Pelabuhan/Bandara')->get();

        return view('layouts.solusi.pelabuhan', compact('pelabuhans'));
    }

    public function chemical()
    {
        $chemicals = Solution::where('industry', 'Chemical/Energy')->get();

        return view('layouts.solusi.chemical', compact('chemicals'));
    }

    public function tambang()
    {
        $tambangs = Solution::where('industry', 'Kayu/Tambang')->get();

        return view('layouts.solusi.tambang', compact('tambangs'));
    }

    public function lainnya()
    {
        $lainnyas = Solution::where('industry', 'Lainnya')->get();

        return view('layouts.solusi.lainnya', compact('lainnyas'));
    }
}
