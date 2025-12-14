<?php
// app/Http/Controllers/Api/KategoriController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KategoriController extends Controller
{
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kategori' => 'required|string|max:255|unique:kategoris',
            'deskripsi' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $kategori = Kategori::create($request->all());

        return response()->json([
            'message' => 'Kategori created successfully',
            'data' => $kategori
        ], 201);
    }

    public function read(Request $request)
    {
        $kategori = Kategori::with('produks')->get();

        return response()->json([
            'data' => $kategori
        ]);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:kategoris,id',
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $request->id,
            'deskripsi' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $kategori = Kategori::find($request->id);
        $kategori->update($request->except('id'));

        return response()->json([
            'message' => 'Kategori updated successfully',
            'data' => $kategori
        ]);
    }

    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:kategoris,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $kategori = Kategori::find($request->id);
        $kategori->delete();

        return response()->json([
            'message' => 'Kategori deleted successfully'
        ]);
    }
}