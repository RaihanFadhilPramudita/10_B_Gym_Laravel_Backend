<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LayananController extends Controller
{
    public function index()
    {
        try {
            $layanan = Layanan::all();
            return response()->json([
                'status' => 'success',
                'data' => $layanan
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
                'nama_layanan' => 'required|string|max:255',
                'deskripsi' => 'required|string',
                'harga' => 'required|numeric',
                'tipe_layanan' => 'required|in:Personal Trainer,Alat,Kelas'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $layanan = Layanan::create($request->all());
            return response()->json([
                'status' => 'success',
                'data' => $layanan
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
            $layanan = Layanan::findOrFail($id);
            return response()->json([
                'status' => 'success',
                'data' => $layanan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Layanan not found'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nama_layanan' => 'string|max:255',
                'deskripsi' => 'string',
                'harga' => 'numeric',
                'tipe_layanan' => 'in:Personal Trainer,Alat,Kelas'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $layanan = Layanan::findOrFail($id);
            $layanan->update($request->all());

            return response()->json([
                'status' => 'success',
                'data' => $layanan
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
            $layanan = Layanan::findOrFail($id);
            $layanan->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Layanan deleted successfully'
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
            $tipe = $request->get('tipe_layanan');

            $layanan = Layanan::where(function($q) use ($query) {
                $q->where('nama_layanan', 'LIKE', "%{$query}%")
                  ->orWhere('deskripsi', 'LIKE', "%{$query}%");
            });

            if ($tipe) {
                $layanan->where('tipe_layanan', $tipe);
            }

            return response()->json([
                'status' => 'success',
                'data' => $layanan->get()
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}