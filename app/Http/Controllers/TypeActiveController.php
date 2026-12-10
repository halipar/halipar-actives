<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\TypeActive;
use Exception;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TypeActiveController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public readonly TypeActive $typeActive;
    public readonly Category $category;

    public function __construct()
    {
        $this->typeActive = new TypeActive();
        $this->category = new Category();
    }

    public function index()
    {   
        $tasSelect = $this->typeActive->all();
        $tas = $this->typeActive->paginate(10);
        return view('actives/adm/TypeActive/type_active_list', ['tas' => $tas, 'tasSelect' => $tasSelect]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tas = $this->typeActive->all();
        $ctgs = $this->category->all();
        return view('actives/adm/TypeActive/type_active_create', ['tas' => $tas, 'ctgs' => $ctgs]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        try {

            if ($this->typeActive->where('name', $request->input('type-active-name'))->exists()) {
                return response()->json([
                    'status'=> 'Error',
                    'message' => 'Esse tipo de ativo já existe!'
                
                ], 422);
            }

            $this->typeActive->create([
                'name' => $request->input('type-active-name'),
                'category_id' => $request->input('type-active-category')
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Ativo cadastrado com sucesso!'
            ], 200);
        } catch (Exception $e) {
            //throw $th;
            return response()->json([
                'status' => 'connectionError',
                'logError' => $e->getMessage(),
                "code" => $e->getCode(),
                "message" => 'Erro de conecção.'
            ], 500);
        }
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
