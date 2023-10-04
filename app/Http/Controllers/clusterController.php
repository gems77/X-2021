<?php

namespace App\Http\Controllers;

use App\Models\Arrondissement;
use App\Models\Cluster;
use App\Models\Commune;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\Village;
use Illuminate\Http\Request;

class clusterController extends Controller
{
    //
    public function all(Request $request){
        $filiere = Filiere::all();
        $departement=Departement::all();
        $commune=Commune::all();
        $arrondissement=Arrondissement::all();
        $village=Village::all();
      //  dd($request->all());
        return view("createCluster", compact('filiere','departement',"commune", "arrondissement","village"));
    }

    public function sendCluster(Request $request){
        //dd($request->all());
        $rules = $request->validate([
            "filiere"=> "required",
            "departement"=> "required",
            "commune"=> "required",
            "arrondissement"=> "required",
            "village"=> "required",
            "nom"=> "required"
        ]);
        if($rules){
            $cluster= new Cluster();
            $cluster->nom=$request->nom;
            $cluster->idFiliere=$request->filiere;
            $cluster->idVillage=$request->village;
            $cluster->save();

           return redirect('/')->with("success","Add succesfully");
        }else{
           return redirect('/')->with("error", "Failed saving");
        }
    }

    public function read(Request $request){
        $clusters = Cluster::with('village', 'filiere')
        ->orderBy('nom', 'asc')
        ->get();

        return view('liste',compact('clusters'));
    }

    public function getByDepartement(String $departement)
    {
        $communes = Commune::where("idDepartement",$departement)->get();
    //    dd($communes);
        return response()->json($communes);
        // return response()->json([
        //     "data" => $communes,
        // ]);
    }
    
}
