<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::all();
        return view('administration.produit.index', compact('produits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('administration.produit.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomproduit' => 'required|string|max:255',
            'imgproduit' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'colorproduit' => 'nullable|string|max:7',
            'prixproduit' => 'required|numeric',
            'materielapplication' => 'required|string|max:255',
            'dilution' => 'required|string|max:255',
            'nettoyagemateriel' => 'required|string|max:255',
            'hygienesecurite' => 'nullable|string|max:255',
            'conditionnement' => 'nullable|string|max:255',
            'dureeconservation' => 'nullable|string|max:255',
            'support' => 'nullable|string|max:255',
            'impression' => 'nullable|string|max:255',
            'finition' => 'nullable|string|max:255',
            'neufanciens' => 'nullable|string',
            'caracteristiquetechnique' => 'nullable|string',
            'destination' => 'nullable|string',
            'particularite' => 'nullable|string',
        ]);
        

        if($request->has('imgproduit'))
        {
            $file = $request->file('imgproduit');
            $extension = $file->getClientOriginalExtension();

            $imagename = "product_".time().'.'.$extension;
            $file->move('uploads/products/', $imagename);

            // On ajoute le nom de l’image dans le tableau validé
            $validated['imgproduit'] = 'uploads/products/' . $imagename;
        }


        // Générer un slug unique (ex: "peinture-de-luxe", "peinture-de-luxe-1", etc.)
        $baseSlug = Str::slug($validated['nomproduit']);
        $slug = $baseSlug;
        $counter = 1;

        while (Produit::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $validated['slug'] = $slug;

        // Création du produit
        Produit::create($validated);
        
        return redirect()->route('products.index')->with('success', 'Produit ajouté avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produit $product)
    {

        return view('administration.produit.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produit $product)
    {
        $validated = $request->validate([
            'nomproduit' => 'required|string|max:255',
            'imgproduit' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'colorproduit' => 'nullable|string|max:7',
            'prixproduit' => 'required|numeric',
            'materielapplication' => 'required|string|max:255',
            'dilution' => 'required|string|max:255',
            'nettoyagemateriel' => 'required|string|max:255',
            'hygienesecurite' => 'nullable|string|max:255',
            'conditionnement' => 'nullable|string|max:255',
            'dureeconservation' => 'nullable|string|max:255',
            'support' => 'nullable|string|max:255',
            'impression' => 'nullable|string|max:255',
            'finition' => 'nullable|string|max:255',
            'neufanciens' => 'nullable|string',
            'caracteristiquetechnique' => 'nullable|string',
            'destination' => 'nullable|string',
            'particularite' => 'nullable|string',
        ]);

        //Mise à jour de l'image principale si un nouveau fichier est fourni
        if ($request->hasFile('imgproduit')) {
            // Supprimer l'ancienne image si elle existe
            if ($product->imgproduit && file_exists(public_path('uploads/products/' . $product->imgproduit))) {
                unlink(public_path('uploads/products/' . $product->imgproduit));
            }

            // Sauvegarde de la nouvelle image principale
            $file = $request->file('imgproduit');
            $extension = $file->getClientOriginalExtension();
            $imagenameone = "product_" . time() . '.' . $extension;
            $file->move('uploads/products/', $imagenameone);
            $validated['imgproduit'] = $imagenameone;
            // $product->imgvente = $imagenameone;  // Met à jour le chemin de l'image
        }


        // Regénérer le slug uniquement si le nom du produit a changé
        if ($validated['nomproduit'] !== $product->nomproduit) {
            $baseSlug = Str::slug($validated['nomproduit']);
            $slug = $baseSlug;
            $counter = 1;

            while (Produit::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $validated['slug'] = $slug;
        }

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Produit mis à jour avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produit $produit)
    {
        $produit->delete();

        // Rediriger vers la liste des produits avec un message de succès
        return redirect()->route('produits.index')->with('success', 'Produit supprimé avec succès');
    }
}
