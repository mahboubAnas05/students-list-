<?php

namespace App\Http\Controllers;

use App\Models\Stagiaire;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use function PHPUnit\Framework\returnValue;

class StagiaireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       // hna fin kayn data l'affichage dial les donne kamlin (liste)

        $stagiaires = Stagiaire :: all();
        // hadi ra hia : select * from stagiaires 
        return view('stagiaires.index', compact('stagiaires'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // sir l view li fiha l'ajout dial data (formulaire)
        //hadi route de type get
        return view('stagiaires.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // hna ghadi tvalidi lform dialk
        // route de type post
        $request->validate([
            'completedName' => 'required | string | min:10',
            'gender' => 'required | string | max:1',
            'dateNaissance' => 'required | date | before:today',
            'note' => 'required | numeric | max:40 | min:0',
            'groupe' => 'required | string | min:2'
        ]);
        
        //hada object mn lclass li kayna f lmodel 
        $stagiaire = new Stagiaire();
        //hna kt requperer insartion crud
        $stagiaire->completedName = $request->input('completedName');
        $stagiaire->gender = $request->input('gender');
        $stagiaire->dateNaissance =$request->input('dateNaissance');
        $stagiaire->note = $request->input('note');
        $stagiaire->groupe = $request->input('groupe');

        $stagiaire->save(); 

        return redirect()->back()->with('success', 'le stagiaire a été ajouter avec succée ');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
       $stagiaire = Stagiaire::find($id);
       return view('stagiaires.show', compact('stagiaire'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //hada ghdi ydik lform dial modification 
        $stagiaire = Stagiaire::find($id);
        return view("stagiaires.edit", compact('stagiaire'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // hna ghdi tmodifier 
        $request->validate([
            'completedName' => 'required | string | min:10',
            'gender' => 'required | string | max:1',
            'dateNaissance' => 'required | date | before:today',
            'note' => 'required | numeric | max:40 | min:0',
            'groupe' => 'required | string | min:2'
        ]);

        Stagiaire::findOrFail($id)->update($request->all());

        return redirect()->route('stagiaires.index')->with('success', 'modifier avec success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // hadi ghadi tmsaT=7 data specific
        $stagiaire = Stagiaire::find($id);
        $stagiaire->delete();
        return redirect()->route('stagiaires.index')->with('success', 'supprimer avec success');
    }
}
