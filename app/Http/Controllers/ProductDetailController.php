<?php

namespace App\Http\Controllers;

use App\Models\Product_detail;
use App\Http\Requests\StoreProduct_detailRequest;
use App\Http\Requests\UpdateProduct_detailRequest;

class ProductDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $product_detail = Product_detail::all();
        return view('product_detail/product_detail');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreProduct_detailRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreProduct_detailRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Product_detail  $product_detail
     * @return \Illuminate\Http\Response
     */
    public function show(Product_detail $product_detail)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Product_detail  $product_detail
     * @return \Illuminate\Http\Response
     */
    public function edit(Product_detail $product_detail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateProduct_detailRequest  $request
     * @param  \App\Models\Product_detail  $product_detail
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateProduct_detailRequest $request, Product_detail $product_detail)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Product_detail  $product_detail
     * @return \Illuminate\Http\Response
     */
    public function destroy(Product_detail $product_detail)
    {
        //
    }
}
