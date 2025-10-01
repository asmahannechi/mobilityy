<?php

namespace App\Http\Controllers;
use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
     public function index()
    {
        $offers = Offer::all();
        return view('offers.index', compact('offers'));
    }
      public function user()
    {
        $users = Offer::all();
        return view('offers.index', compact('offers'));
    }
    public function indexx()
    {
        $offers = Offer::all();
        dd($offers);
        return view('offers.listeoffres', compact('offers'));
    }
    public function show($id)
    {
        $offer = Offer::findOrFail($id);
        return view('offers.show', compact('offer'));
    }
       public function details($id)
    {
        $offer = Offer::findOrFail($id);
        return view('offers.detailoffre', compact('offer'));
    }
    
    public function create()
    {
        // Vérifier que l'utilisateur est une école
        //if (!auth()->user()->isSchool()) {
            //return redirect('/');
       // }
        return view('offers.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'company' => 'required',
            'location' => 'required'
        ]);
        
        Offer::create([
            'user_id' => auth()->id(),
         
            'title' => $request->title,
            'description' => $request->description,
            'company' => $request->company,
            'location' => $request->location,
            'duration' => $request->duration
        ]);
        
        return redirect('/dashboard')->with('success', 'Offre créée!');
    }
    public function edit($id)
{
    $offer = Offer::findOrFail($id);
    return view('offers.edit', compact('offer'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'company' => 'required',
        'location' => 'required',
        'duration' => 'required'
    ]);

    $offer = Offer::findOrFail($id);
    $offer->update($request->all());

    return redirect()->route('offers.index')->with('success', 'Offre mise à jour avec succès!');
}

public function destroy($id)
{
    $offer = Offer::findOrFail($id);
    $offer->delete();

    return redirect()->route('offers.index')->with('success', 'Offre supprimée avec succès!');
}





}



    /**
     * Show the form for creating a new resource.
     */
   

    /**
     * Store a newly created resource in storage.
     */
   

    /**
     * Display the specified resource.
     */


    /**
     * Show the form for editing the specified resource.
     */
   

    /**
     * Update the specified resource in storage.
     */
   

    /**
     * Remove the specified resource from storage.
     */
   
