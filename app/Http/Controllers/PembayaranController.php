<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PembayaranController extends Controller
{
    public function index()
    {
        try {
            $pembayaran = Pembayaran::with('riwayatPemesanan')->get();
            return response()->json([
                'status' => 'success',
                'data' => $pembayaran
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
                'id_pemesanan' => 'required|exists:riwayat_pemesanan,id_pemesanan',
                'metode_pembayaran' => 'required|string',
                'tanggal_pembayaran' => 'required|date_format:Y-m-d H:i:s',
                'jumlah' => 'required|numeric',
                'status_pembayaran' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $pembayaran = Pembayaran::create($request->all());
            return response()->json([
                'status' => 'success',
                'data' => $pembayaran,
                'message' => 'Pembayaran berhasil dicatat'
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
            $pembayaran = Pembayaran::with('riwayatPemesanan')->findOrFail($id);
            return response()->json([
                'status' => 'success',
                'data' => $pembayaran
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pembayaran tidak ditemukan'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'metode_pembayaran' => 'string',
                'tanggal_pembayaran' => 'date_format:Y-m-d H:i:s',
                'jumlah' => 'numeric',
                'status_pembayaran' => 'string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $pembayaran = Pembayaran::findOrFail($id);
            $pembayaran->update($request->all());

            return response()->json([
                'status' => 'success',
                'data' => $pembayaran,
                'message' => 'Data pembayaran berhasil diupdate'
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
            $pembayaran = Pembayaran::findOrFail($id);
            $pembayaran->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Data pembayaran berhasil dihapus'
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
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');
            $status = $request->get('status');
            $metode = $request->get('metode_pembayaran');

            $pembayaran = Pembayaran::with('riwayatPemesanan');

            if ($startDate && $endDate) {
                $pembayaran->whereBetween('tanggal_pembayaran', [$startDate, $endDate]);
            }

            if ($status) {
                $pembayaran->where('status_pembayaran', $status);
            }

            if ($metode) {
                $pembayaran->where('metode_pembayaran', $metode);
            }

            return response()->json([
                'status' => 'success',
                'data' => $pembayaran->get()
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getByPemesanan($pemesananId)
    {
        try {
            $pembayaran = Pembayaran::with('riwayatPemesanan')
                                   ->where('id_pemesanan', $pemesananId)
                                   ->get();
            return response()->json([
                'status' => 'success',
                'data' => $pembayaran
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}