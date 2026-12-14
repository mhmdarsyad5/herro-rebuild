<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function product()
    {
        $lithiumetrucks =  Product::where('type', 'Lithium E-Trucks' )->get();

        $etruck3wheels = Product::where('type', 'E-Trucks 3 Wheels') -> get();

        $aseriesics = Product::where('type', 'A Series IC Forklift')->get();

        $pallettrucks = Product::where('type','Pallet Trucks')->get();

        $palletstackers = Product::where('type','Pallet Stacker')->get();

        $orderpickers = Product::where('type', 'Order Picker')->get();

        $towtractors = Product::where('type', 'Tow Tractor')->get();

        $rttrucks = Product::where('type', 'Rough Terrain Truck')->get();

        $reachtrucks = Product::where('type', 'Reach Trucks')->get();

        $aerialplatforms = Product::where('type', 'Aerial Platforms')->get();

        $vnatrucks = Product::where('type', 'Very Narrow Aisle Truck')->get();

        $exproofs = Product::where('type', 'Explosion Proof')->get();

        $patrulions  = Product::where('type', 'Pallet Trucks Lithium')->get(); 

        $packerlions  = Product::where('type', 'Pallet Stacker Lithium')-> get();

        $retrucklions = Product::where('type', 'Reach Trucks Lithium')->get();

        $opicklions = Product::where('type', 'Order Pickers Lithium')->get();

        $totorlions = Product::where('type', 'Tow Tractor Lithium')->get();

        $rtlions = Product::where('type', 'Rough Terrain Lithium')->get();

        $vnalions = Product::where('type', 'Very Narrow Aisle Truck Lithium')->get();

        $aeriallions = Product::where('type', 'Aerial Platforms Lithium')->get();

        $etruck4wheels = Product::where('type', 'E-Trucks 4 Wheel')->get();

        $xfseriesics = Product::where('type', 'XF Series IC Forklift')->get();

        $hdseriesics = Product::where('type', 'Heavy Duty IC Forklift')->get();

        $xseriesics = Product::where('type', 'X Series IC Forklift')->get();
        
        return view('product.product', compact('lithiumetrucks', 'etruck3wheels', 'aseriesics', 'pallettrucks', 'palletstackers', 'orderpickers', 'towtractors', 'rttrucks', 'reachtrucks', 'aerialplatforms', 'vnatrucks', 'exproofs', 'patrulions', 'packerlions', 'retrucklions', 'opicklions', 'totorlions', 'rtlions', 'vnalions', 'aeriallions', 'etruck4wheels', 'xfseriesics', 'hdseriesics', 'xseriesics'));
    }

    public function etrucklion()
    {
        $etrucklion = Product::where('type', 'Lithium E-Trucks' )->get();

        $patrulion = Product::where('type', 'Pallet Trucks Lithium' )->get();

        $packerlion = Product::where('type', 'Pallet Stacker Lithium' )->get();

        $retrucklion = Product::where('type', 'Reach Trucks Lithium' )->get();

        $opicklion = Product::where('type', 'Order Pickers Lithium' )->get();

        $totorlion = Product::where('type', 'Tow Tractor Lithium' )->get();

        $rtlion = Product::where('type', 'Rough Terrain Lithium' )->get();

        $vnalion = Product::where('type', 'Very Narrow Aisle Truck Lithium' )->get();

        $aeriallion = Product::where('type', 'Aerial Platforms Lithium' )->get();

        return view('product.list.etrucklion', compact( 'etrucklion', 'patrulion', 'packerlion', 'retrucklion', 'opicklion', 'totorlion', 'rtlion', 'vnalion', 'aeriallion'));
    }

    public function etruck()
    {
        $etruck3wheel = Product::where('type', 'E-Trucks 3 Wheels' )->get();

        $etruck4wheel = Product::where('type', 'E-Trucks 4 Wheel' )->get();

        return view('product.list.e-trucks', compact( 'etruck3wheel', 'etruck4wheel'));
    }

    public function diesel()
    {
        $aseries = Product::where('type', 'A Series IC Forklift' )->get();

        $xseries = Product::where('type', 'X Series IC Forklift' )->get();

        $xfseries = Product::where('type', 'XF Series IC Forklift' )->get();

        $hdseries = Product::where('type', 'Heavy Duty IC Forklift' )->get();

        return view('product.list.diesel-forklift', compact( 'aseries', 'xseries', 'xfseries','hdseries'));
    }

    public function patru()
    {
        $pallettrucks = Product::where('type', 'Pallet Trucks' )->get();
        $patrulion = Product::where('type', 'Pallet Trucks Lithium' )->get();

        return view('product.list.pallet-trucks', compact( 'pallettrucks', 'patrulion'));
    }

    public function pastack()
    {
        $palletstackers = Product::where('type', 'Pallet Stacker' )->get();
        $packerlion = Product::where('type', 'Pallet Stacker Lithium' )->get();

        return view('product.list.pallet-stackers', compact( 'palletstackers', 'packerlion'));
    }

    public function retru()
    {
        $reachtrucks = Product::where('type', 'Reach Trucks' )->get();
        $retrucklion = Product::where('type', 'Reach Trucks Lithium' )->get();

        return view('product.list.reach-trucks', compact( 'reachtrucks', 'retrucklion'));
    }

    public function orpick()
    {
        $orderpickers = Product::where('type', 'Order Picker' )->get();
        $opicklion = Product::where('type', 'Order Pickers Lithium' )->get();

        return view('product.list.order-pickers', compact( 'orderpickers', 'opicklion'));
    }

    public function towtracs()
    {
        $towtracs = Product::where('type', 'Tow Tractor' )->get();
        $totorlion = Product::where('type', 'Tow Tractor Lithium' )->get();

        return view('product.list.tow-tractors', compact( 'towtracs', 'totorlion'));
    }

    public function vnat()
    {
        $vnat = Product::where('type', 'Very Narrow Aisle Truck' )->get();
        $vnalion = Product::where('type', 'Very Narrow Aisle Truck Lithium' )->get();

        return view('product.list.vna-trucks', compact( 'vnat', 'vnalion'));
    }

    public function rttru()
    {
        $rttru = Product::where('type', 'Rough Terrain Truck' )->get();
        $rtlion = Product::where('type', 'Rough Terrain Lithium' )->get();

        return view('product.list.rough-terrain', compact( 'rttru', 'rtlion'));
    }

    public function aptru()
    {
        $aptru = Product::where('type', 'Aerial Platforms' )->get();
        $aeriallion = Product::where('type', 'Aerial Platforms Lithium' )->get();

        return view('product.list.aerial-platform', compact( 'aptru', 'aeriallion'));
    }

    public function expro()
    {
        $expro = Product::where('type', 'Explosion Proof' )->get();

        return view('product.list.exproof', compact( 'expro'));
    }
    

    public function productDetail(Request $request)
    {
        $item = Product::whereSlug($request->slug)->firstOrFail();
        $recentProducts = Product::orderBy('created_at', 'desc')->take(7)->get();
        return view('product.product-detail', compact('item', 'recentProducts'));
    }
}
