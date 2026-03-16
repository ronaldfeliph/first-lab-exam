<?php

namespace App\Http\Controllers;

use App\Models\Character;
//use Illuminate\Http\Request;
use App\Http\Requests\StoreCharacterRequest;
use App\Http\Requests\UpdateCharacterRequest;

class CharacterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $character = Character::all();
        return view('characters.index', compact('character'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('characters.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCharacterRequest $request)
    {
        Character::create($request->all());

        return redirect('/characters')->with('success', 'Character added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Character $character)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $character = Character::findOrFail($id);
        return view('characters.edit', compact('character'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCharacterRequest $request, $id)
    {
        $character = Character::findOrFail($id);
        $character->update($request->only(['name','power','universe']));

        return redirect('/characters')->with('success', 'Character updated successfully');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Character::destroy($id);
        return redirect('/characters')->with('success', 'Character deleted successfully');
    }
}
