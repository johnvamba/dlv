<?php

namespace App\Http\Controllers;

use App\Models\Tick;
use Illuminate\Http\Request;
use App\Http\Resources\TickResource;

class TickController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return TickResource::collection( Tick::paginate(40) );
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
    public function show(Tick $tick)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tick $tick)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tick $tick)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tick $tick)
    {
        //
    }
}
