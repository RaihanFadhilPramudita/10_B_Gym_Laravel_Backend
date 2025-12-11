<?php

namespace App\Http\Controllers;

use App\Models\AlatGym;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AlatGymController extends Controller
{
    public function index()
    {
        try {
            $alatGym = AlatGym::all();
            return response()->json([
                'status' => 'success',
                'data' => $alatGym
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nama_alat' => 'required|string|max:255',
                'keterangan' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $alatGym = AlatGym::create($request->all());
            return response()->json([
                'status' => 'success',
                'data' => $alatGym,
                'message' => 'Alat gym berhasil ditambahkan'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $alatGym = AlatGym::findOrFail($id);
            return response()->json([
                'status' => 'success',
                'data' => $alatGym
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Alat gym tidak ditemukan'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nama_alat' => 'string|max:255',
                'keterangan' => 'string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $alatGym = AlatGym::findOrFail($id);
            $alatGym->update($request->all());

            return response()->json([
                'status' => 'success',
                'data' => $alatGym,
                'message' => 'Alat gym berhasil diupdate'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $alatGym = AlatGym::findOrFail($id);
            $alatGym->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Alat gym berhasil dihapus'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function search(Request $request)
    {
        try {
            $query = $request->get('query');
            $alatGym = AlatGym::where('nama_alat', 'LIKE', "%{$query}%")
                             ->orWhere('keterangan', 'LIKE', "%{$query}%")
                             ->get();

            return response()->json([
                'status' => 'success',
                'data' => $alatGym
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}