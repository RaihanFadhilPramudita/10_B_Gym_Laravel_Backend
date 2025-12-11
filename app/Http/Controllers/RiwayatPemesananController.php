<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RiwayatPemesananController extends Controller
{
    public function index()
    {
        try {
            $riwayat = RiwayatPemesanan::with(['pelanggan', 'layanan'])->get();
            return response()->json([
                'status' => 'success',
                'data' => $riwayat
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
                'id_layanan' => 'required|exists:layanan,id_layanan',
                'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
                'tanggal_pemesanan' => 'required|date_format:Y-m-d H:i:s',
                'status_pemesanan' => 'required|in:lunas,pending,batal'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $riwayat = RiwayatPemesanan::create($request->all());
            return response()->json([
                'status' => 'success',
                'data' => $riwayat,
                'message' => 'Pemesanan berhasil dicatat'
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
            $riwayat = RiwayatPemesanan::with(['pelanggan', 'layanan'])->findOrFail($id);
            return response()->json([
                'status' => 'success',
                'data' => $riwayat
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Riwayat pemesanan tidak ditemukan'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'status_pemesanan' => 'in:lunas,pending,batal',
                'tanggal_pemesanan' => 'date_format:Y-m-d H:i:s'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $riwayat = RiwayatPemesanan::findOrFail($id);
            $riwayat->update($request->all());

            return response()->json([
                'status' => 'success',
                'data' => $riwayat,
                'message' => 'Riwayat pemesanan berhasil diupdate'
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
            $riwayat = RiwayatPemesanan::findOrFail($id);
            $riwayat->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Riwayat pemesanan berhasil dihapus'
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
            $layananId = $request->get('id_layanan');

            $riwayat = RiwayatPemesanan::with(['pelanggan', 'layanan']);

            if ($startDate && $endDate) {
                $riwayat->whereBetween('tanggal_pemesanan', [$startDate, $endDate]);
            }

            if ($status) {
                $riwayat->where('status_pemesanan', $status);
            }

            if ($layananId) {
                $riwayat->where('id_layanan', $layananId);
            }

            return response()->json([
                'status' => 'success',
                'data' => $riwayat->get()
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getByPelanggan($pelangganId)
    {
        try {
            $riwayat = RiwayatPemesanan::with(['pelanggan', 'layanan'])
                                      ->where('id_pelanggan', $pelangganId)
                                      ->orderBy('tanggal_pemesanan', 'desc')
                                      ->get();
            return response()->json([
                'status' => 'success',
                'data' => $riwayat
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getByStatus($status)
    {
        try {
            $riwayat = RiwayatPemesanan::with(['pelanggan', 'layanan'])
                                      ->where('status_pemesanan', $status)
                                      ->orderBy('tanggal_pemesanan', 'desc')
                                      ->get();
            return response()->json([
                'status' => 'success',
                'data' => $riwayat
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}