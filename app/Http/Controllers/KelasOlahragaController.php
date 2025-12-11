<?php
// File: KelasOlahragaController.php
namespace App\Http\Controllers;

use App\Models\KelasOlahraga;
use App\Models\RiwayatKelas; // Tambahkan import ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KelasOlahragaController extends Controller
{
    public function index()
    {
        try {
            $kelas = KelasOlahraga::with(['pelanggan', 'trainer'])->get();
            return response()->json([
                'status' => 'success',
                'data' => $kelas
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
                'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
                'id_trainer' => 'required|exists:personal_trainer,id_trainer',
                'nama_kelas' => 'required|string|max:255',
                'jadwal_kelas' => 'required|date_format:Y-m-d H:i:s'
            ]);
    
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }
    
            // Inspect the request data
            // dd($request->all());
    
            $kelas = KelasOlahraga::create($request->all());
            
            return response()->json([
                'status' => 'success',
                'data' => $kelas,
                'message' => 'Kelas berhasil dibuat'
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
            $kelas = KelasOlahraga::with(['pelanggan', 'trainer'])->findOrFail($id);
            return response()->json([
                'status' => 'success',
                'data' => $kelas
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kelas tidak ditemukan'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id_pelanggan' => 'exists:pelanggan,id_pelanggan',
                'id_trainer' => 'exists:personal_trainer,id_trainer',
                'nama_kelas' => 'string|max:255',
                'jadwal_kelas' => 'date_format:Y-m-d H:i:s'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $kelas = KelasOlahraga::findOrFail($id);
            $kelas->update($request->all());

            return response()->json([
                'status' => 'success',
                'data' => $kelas,
                'message' => 'Kelas berhasil diupdate'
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
            $kelas = KelasOlahraga::findOrFail($id);
            $kelas->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Kelas berhasil dihapus'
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
            $kelas = KelasOlahraga::where('nama_kelas', 'LIKE', "%{$query}%")
                                ->orWhere('jadwal_kelas', 'LIKE', "%{$query}%")
                                ->with(['pelanggan', 'trainer'])
                                ->get();

            return response()->json([
                'status' => 'success',
                'data' => $kelas
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function complete($id)
    {
        try {
            $kelas = KelasOlahraga::findOrFail($id);
            
            // Debug log
            Log::info('Completing class:', ['kelas' => $kelas->toArray()]);
            
            // Buat record di riwayat_kelas
            $riwayat = RiwayatKelas::create([
                'id_kelas' => $kelas->id_kelas,
                'id_pelanggan' => $kelas->id_pelanggan,
                'id_trainer' => $kelas->id_trainer,
                'nama_kelas' => $kelas->nama_kelas,
                'tanggal_selesai' => now()
            ]);
        
            // Debug log
            Log::info('Created history record:', ['riwayat' => $riwayat->toArray()]);
        
            // Hapus kelas asli
            $kelas->delete();
        
            return response()->json([
                'status' => 'success',
                'message' => 'Kelas berhasil diselesaikan'
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error completing class:', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    
    public function history(Request $request)
    {
        try {
            // Retrieve trainer ID from request input (if applicable)
            $trainerID = $request->input('trainer_id'); // Assuming frontend sends this

            // Base query with relationship loading
            $query = RiwayatKelas::with('trainer'); // 'trainer' should be a valid relationship in RiwayatKelas model

            // If a specific trainer ID is provided, filter the query
            if ($trainerID) {
                $query->where('id_trainer', $trainerID);
            }

            // Execute the query and get results
            $history = $query->get();

            // Return success response with the data
            return response()->json([
                'status' => 'success',
                'data' => $history
            ]);
        } catch (\Exception $e) {
            // Catch any exceptions and return an error response
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}