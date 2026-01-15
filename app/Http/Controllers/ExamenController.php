<?php

namespace App\Http\Controllers;
use App\Models\Examen;
use Illuminate\Http\Request;

class ExamenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    private $Exameninformation;

    public function index()
    {
        $results=Examen::all();
        return view('index',compact('results'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $examen = new Examen();
        $examen->code_module  = $request->code_module;
        $examen->titre_module = $request->titre_module;
        $examen->filiere      = $request->filiere;
        $examen->type         = $request->type;
        $examen->duree        = $request->duree;
        $examen->date_examen  = $request->date_examen;
        $examen->save();
        return redirect()->route('examen.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $examen=Examen::find($id);
        $id=$examen->id;
        $code_module=$examen->code_module;
        $titre_module=$examen->titre_module;
        $filiere=$examen->filiere;
        $type=$examen->type;
        $duree=$examen->duree;
        $date_examen=$examen->date_examen;
        $created_at=$examen->created_at;
        $updated_at=$examen->updated_at;
        return view('show',compact(['id','code_module','titre_module','filiere','type','duree','date_examen','created_at','updated_at']));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $examen=Examen::find($id);
        $id=$examen->id;
        $code_module=$examen->code_module;
        $titre_module=$examen->titre_module;
        $filiere=$examen->filiere;
        $type=$examen->type;
        $duree=$examen->duree;
        $date_examen=$examen->date_examen;
        $created_at=$examen->created_at;
        $updated_at=$examen->updated_at;
        return view('edit',compact(['id','code_module','titre_module','filiere','type','duree','date_examen','created_at','updated_at']));
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $examen = Examen::find($id);
    $examen->code_module =$request->code_module;
    $examen->titre_module=$request->titre_module;
    $examen->filiere=$request->filiere;
    $examen->type=$request->type;
    $examen->duree=$request->duree;
    $examen->date_examen=$request->date_examen;
    $examen->save();
    return redirect()->route('examen.index');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    $examen=Examen::find($id);
    $examen->delete();
    return redirect()->route('examen.index');

    }
}
