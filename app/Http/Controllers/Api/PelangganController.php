<?php
// app/Http/Controllers/Api/PelangganController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PelangganController extends Controller
{
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_pelanggan' => 'required|string|max:255',
            'email' => 'required|email|unique:pelanggans',
            'telepon' => 'required|string|max:15',
            'alamat' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $pelanggan = Pelanggan::create($request->all());

        return response()->json([
            'message' => 'Pelanggan created successfully',
            'data' => $pelanggan
        ], 201);
    }

    public function read(Request $request)
    {
        $pelanggan = Pelanggan::all();

        return response()->json([
            'data' => $pelanggan
        ]);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:pelanggans,id',
            'nama_pelanggan' => 'required|string|max:255',
            'email' => 'required|email|unique:pelanggans,email,' . $request->id,
            'telepon' => 'required|string|max:15',
            'alamat' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $pelanggan = Pelanggan::find($request->id);
        $pelanggan->update($request->except('id'));

        return response()->json([
            'message' => 'Pelanggan updated successfully',
            'data' => $pelanggan
        ]);
    }

    public function delete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:pelanggans,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $pelanggan = Pelanggan::find($request->id);
        $pelanggan->delete();

        return response()->json([
            'message' => 'Pelanggan deleted successfully'
        ]);
    }
}