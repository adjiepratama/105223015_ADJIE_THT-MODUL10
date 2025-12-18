<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
  
    public function index()
    {
        
        $menus = Menu::with('restoran')->get();

        return response()->json([
            'message' => 'true',
            'data' => $menus
        ], 200);
    }


    public function show($id)
    {

        $menu = Menu::with('restoran')->find($id);

        if (!$menu) {
            return response()->json(['message' => 'Menu tidak ditemukan'], 404);
        }

        return response()->json([
            'message' => 'Detail menu',
            'data' => $menu
        ], 200);
    }

   
    public function store(Request $request)
    {

        $request->validate([
            'restoran_id' => 'required|exists:restorans,id',
            'nama' => 'required|string',
            'harga' => 'required|numeric',
            'jumlah' => 'required|numeric',
        ]);

        
        $menu = Menu::create($request->all());

        return response()->json([
            'message' => 'Menu berhasil dibuat',
            'data' => $menu
        ], 201);
    }


    public function update(Request $request, $id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json(['message' => 'Menu tidak ditemukan'], 404);
        }

     
        $menu->update($request->all());

        return response()->json([
            'message' => 'Menu berhasil diupdate',
            'data' => $menu
        ], 200);
    }

   
    public function destroy($id)
    {
        $menu = Menu::find($id);

        if (!$menu) {
            return response()->json(['message' => 'Menu tidak ditemukan'], 404);
        }

        $menu->delete();

        return response()->json([
            'message' => 'Menu berhasil dihapus'
        ], 200);
    }
}