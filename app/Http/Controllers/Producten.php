<?php

namespace App\Http\Controllers;

use App\Models\LeverantModel;
use App\Models\ProductModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Producten extends Controller
{
    private $productModel;
    public function __construct()
    {
       $this->productModel = new LeverantModel();
    }
    
    public function index($id)
    {
        // Haal leverancier info op
        $leverancier = $this->productModel->sp_GetLeverancierInfoById($id);
        
        // Haal alle producten op voor deze leverancier
        $producten = $this->productModel->sp_GetProductsByLeverancier($id);
        
        return view('leveranten.producten', [
            'title' => 'Geleverde Producten',
            'leverancier' => $leverancier,
            'producten' => $producten,
            'leverancierId' => $id
        ]);
    }

    /**
     * Show the form for adding a new delivery
     */
    public function create($leverancierId, $productId)
    {
        // Haal product info op
        $product = DB::selectOne('SELECT * FROM Product WHERE Id = ?', [$productId]);
        // Haal leverancier info op (server-side, read-only in form)
        $leverancier = $this->productModel->sp_GetLeverancierInfoById($leverancierId);
        
        return view('leveranten.add-delivery', [
            'title' => 'Levering toeveogen',
            'productId' => $productId,
            'leverancierId' => $leverancierId,
            'productNaam' => $product?->Naam,
            'leverancier' => $leverancier
        ]);
    }

    /**
     * Store a newly created delivery
     */
    public function store(Request $request)
    {
        // Only accept these fields from the user. Supplier contact data must come from the server.
        $validated = $request->validate([
            'productId' => 'required|integer',
            'leverancierId' => 'required|integer',
            'aantal' => 'required|integer|min:1|max:32767',
            'datumEerstvolgendeLevering' => 'required|date'
        ]);

        // Fetch supplier info from the database (not from user input)
        $leverancier = $this->productModel->sp_GetLeverancierInfoById($validated['leverancierId']);

        // Fetch product info for messages
        $product = DB::selectOne('SELECT Naam, IsActief FROM Product WHERE Id = ?', [$validated['productId']]);

        $result = $this->productModel->sp_AddProductLevering(
            $validated['productId'],
            $validated['aantal'],
            $validated['datumEerstvolgendeLevering']
        );

        if ($result->success == 1) {
            $msg = 'Levering succesvol toegevoegd';
            // Optionally include supplier/product summary in flash data (read-only)
            return redirect()->route('Leverant.Producten', $validated['leverancierId'])
                           ->with('success', $msg);
        }

        // If stored procedure returned failure, show message including product/leverancier info
        $productNaam = $product?->Naam ?? 'Onbekend product';
        $leverancierNaam = $leverancier?->Naam ?? 'Onbekende leverancier';

        return back()->with('error', "Het product {$productNaam} van leverancier {$leverancierNaam} wordt niet meer geproduceerd")
                     ->withInput();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductModel $ProductModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductModel $ProductModel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductModel $ProductModel)
    {
        //
    }
}
