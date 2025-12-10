<?php

namespace App\Http\Controllers;

use App\Models\ProductModel;
use Illuminate\Http\Request;

class Producten extends Controller
{
    private $productModel;
    public function __construct()
    {
       $this->productModel = new ProductModel();
    }
    public function index($id)
    {
        // gebruik het id uit de URL
        $leverancier = $this->productModel->sp_GetLeverantieInfo($id);



        return view('product.leverantieInfo', [
            'title' => 'Leverings Informatie',
            'Leverancier' => $leverancier,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductModel $ProductModel)
    {
        //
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
