<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\cases;

class CasesController extends Controller
{
    public function index(){
        try {
            $lekeres = cases::all();
      return response()->json(["Sikeres lekérdezés","data"=>$lekeres],200,options:JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $th) {
            return response()->json(["Hiba a lekérdezés során",$th->getMessage()],500,options:JSON_UNESCAPED_UNICODE);
        }
    }

    public function update($id){
        try {
              $where = cases::find($id);
        $where->is_solved=1;
        $where->save();
        return response()->json(["Sikeres frissítés"],200,options:JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $th) {
           return response()->json(["Hiba a frissítés során",$th->getMessage()],500,options:JSON_UNESCAPED_UNICODE);
        }
      

    }
}
