<?php

namespace App\Http\Controllers;

use App\Models\suspects;
use Illuminate\Http\Request;

class SuspectsController extends Controller
{
    public function index(){
        try {
            $lekerdezes = suspects::all();
            return response() ->json(["Sikeres lekérdezés","data"=>$lekerdezes],200,options:JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $th) {
            return response()  ->json(["Hiba a lekérdezés során",$th->getMessage()],500,options:JSON_UNESCAPED_UNICODE);
        }
    }

    public function store(Request $request){
        try {
            $request->validate([
                "name"=>"required",
                "danger_level"=>"required|string|in:Kicsi,Közepes,Nagy"
            ],[
                "name.required"=>"A név megadása kötelező",
                "danger_level.required"=>"A veszélyességi szint megadása kötelező",
                "danger_level.in"=>"A veszélyességi szintnek Kicsi, Közepes vagy Nagy értékek egyikének kell lennie"
             ],[
                "name"=>"Név",
                "danger_level"=>"Veszélyességi szint"
             ]);
            suspects::create($request->all());
            return response()->json(["Sikeres létrehozás"],201,options:JSON_UNESCAPED_UNICODE);
        
        } catch (\Throwable $th) {
          return response()->json(["Hiba a lekérdezés során",$th->getMessage()],500,options:JSON_UNESCAPED_UNICODE);
        }
    }
}
