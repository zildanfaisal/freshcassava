<?php

namespace App\Http\Controllers;

use App\Models\Header;
use Illuminate\Support\Facades\File;
use App\Http\Requests\StoreHeaderRequest;
use App\Http\Requests\UpdateHeaderRequest;


class HeaderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Header::all();
        return view('header/header', compact('data'));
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
     * @param  \App\Http\Requests\StoreHeaderRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreHeaderRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Header  $header
     * @return \Illuminate\Http\Response
     */
    public function show(Header $header)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Header  $header
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Header::find($id);
        return view('header/edit_header', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateHeaderRequest  $request
     * @param  \App\Models\Header  $header
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateHeaderRequest $request, $id)
    {
        $data = Header::find($id);
        $data->text = $request->input('text');
        if($request->hasFile('bg_img'))
        {
            $destination = 'header-images'.$data->bg_img;
            if(File::exists($destination))
            {
                File::delete($destination);
            }
            $file = $request->file('bg_img');
            $extention = $file->getClientOriginalExtension();
            $filename = time().'.'.$extention;
            $file->move('header-images', $filename);
            $data->bg_img = $filename;
        }

        $data->update();
        return redirect()->route('header')->with('success', 'Data berhasil di Update');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Header  $header
     * @return \Illuminate\Http\Response
     */
    public function destroy(Header $header)
    {
        //
    }
}
