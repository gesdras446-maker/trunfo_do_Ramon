<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use 

class CardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $cards = new Card();
        // $cards = $cards->get();

        $card = Card::all();

        return view('cards.index', com)
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cards.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['requirid', 'max:255'],
            'class' => ['required', 'max:255'],
            'is_super' => ['nullable'],
            'size' => ['required']
        ])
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
