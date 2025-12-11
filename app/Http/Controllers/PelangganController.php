<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class PelangganController extends Controller
{
    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nama_pelanggan' => 'required|string|max:255',
                'email' => 'required|email|unique:pelanggan',
                'password' => 'required|min:6',
                'no_telepon' => 'required|string',
                'alamat' => 'required|string',
                'gender' => 'required|in:Male,Female',
                'date_of_birth' => 'required|date_format:j/n/Y'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $pelanggan = Pelanggan::create([
                'nama_pelanggan' => $request->nama_pelanggan,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
                'gender' => $request->gender,
                'date_of_birth' => date('Y-m-d', strtotime(str_replace('/', '-', $request->date_of_birth)))
            ]);

            return response()->json([
                'status' => 'success',
                'data' => $pelanggan,
                'message' => 'Registration successful'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $pelanggan = Pelanggan::where('email', $request->email)->first();

            if (!$pelanggan || !Hash::check($request->password, $pelanggan->password)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid credentials'
                ], 401);
            }

            // Remove sensitive data before sending response
            $pelangganData = $pelanggan->makeVisible(['nama_pelanggan', 'email', 'no_telepon', 'alamat', 'gender', 'date_of_birth'])
                                     ->makeHidden(['password', 'created_at', 'updated_at']);

            return response()->json([
                'status' => 'success',
                'data' => $pelangganData,
                'message' => 'Login successful'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function index()
    {
        try {
            $pelanggan = Pelanggan::all();
            return response()->json([
                'status' => 'success',
                'data' => $pelanggan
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
                'nama_pelanggan' => 'required|string|max:255',
                'email' => 'required|email|unique:pelanggan',
                'password' => 'required|min:6',
                'no_telepon' => 'required|string',
                'alamat' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $request->merge([
                'password' => Hash::make($request->password)
            ]);

            $pelanggan = Pelanggan::create($request->all());
            return response()->json([
                'status' => 'success',
                'data' => $pelanggan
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
            $pelanggan = Pelanggan::findOrFail($id);
            return response()->json([
                'status' => 'success',
                'data' => $pelanggan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pelanggan not found'
            ], 404);
        }
    }

    public function update(Request $request, $id) {
        try {
            // Validate ID is not null
            if (!$id) {
                return response()->json([
                    'status' => 'error', 
                    'message' => 'Invalid user ID provided'
                ], 400);
            }
    
            $pelanggan = Pelanggan::find($id);
            
            if (!$pelanggan) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not found'
                ], 404); 
            }
    
            // Rest of update logic...
    
            $validator = Validator::make($request->all(), [
                'nama_pelanggan' => 'string|max:255',
                'email' => 'email|unique:pelanggan,email,'.$id.',id_pelanggan',
                'no_telepon' => 'string',
                'alamat' => 'string',
                'gender' => 'in:Male,Female',
                'date_of_birth' => 'date_format:j/n/Y'
            ]);
    
            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }
    
            // Convert date format if date_of_birth is being updated
            if ($request->has('date_of_birth')) {
                $request->merge([
                    'date_of_birth' => date('Y-m-d', strtotime(str_replace('/', '-', $request->date_of_birth)))
                ]);
            }
    
            $pelanggan->update($request->all());
    
            return response()->json([
                'status' => 'success',
                'data' => $pelanggan->fresh()
            ], 200);
            
        } catch (\Exception $e) {
            \Log::error('Update pelanggan error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update profile: ' . $e->getMessage()
            ], 500);
        }
    }
    public function destroy($id)
    {
        try {
            $pelanggan = Pelanggan::findOrFail($id);
            $pelanggan->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Pelanggan deleted successfully'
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
            $pelanggan = Pelanggan::where('nama_pelanggan', 'LIKE', "%{$query}%")
                                 ->orWhere('email', 'LIKE', "%{$query}%")
                                 ->get();

            return response()->json([
                'status' => 'success',
                'data' => $pelanggan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}