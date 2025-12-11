<?php

namespace App\Http\Controllers;

use App\Models\PersonalTrainer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PersonalTrainerController extends Controller
{
    public function index()
    {
        try {
            $trainers = PersonalTrainer::all();
            return response()->json([
                'status' => 'success',
                'data' => $trainers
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
                'nama_trainer' => 'required|string|max:255',
                'pengalaman' => 'required|string',
                'rating' => 'nullable|numeric|min:0|max:5'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $trainer = PersonalTrainer::create($request->all());
            return response()->json([
                'status' => 'success',
                'data' => $trainer,
                'message' => 'Personal trainer berhasil ditambahkan'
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
            $trainer = PersonalTrainer::findOrFail($id);
            return response()->json([
                'status' => 'success',
                'data' => $trainer
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Trainer tidak ditemukan'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nama_trainer' => 'string|max:255',
                'pengalaman' => 'string',
                'rating' => 'numeric|min:0|max:5'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $trainer = PersonalTrainer::findOrFail($id);
            $trainer->update($request->all());

            return response()->json([
                'status' => 'success',
                'data' => $trainer,
                'message' => 'Data trainer berhasil diupdate'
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
            $trainer = PersonalTrainer::findOrFail($id);
            $trainer->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Trainer berhasil dihapus'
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
            $minRating = $request->get('min_rating');

            $trainers = PersonalTrainer::where(function($q) use ($query) {
                $q->where('nama_trainer', 'LIKE', "%{$query}%")
                  ->orWhere('pengalaman', 'LIKE', "%{$query}%");
            });

            if ($minRating) {
                $trainers->where('rating', '>=', $minRating);
            }

            return response()->json([
                'status' => 'success',
                'data' => $trainers->get()
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function updateRating($id, Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'rating' => 'required|numeric|min:0|max:5'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $trainer = PersonalTrainer::findOrFail($id);
            $trainer->rating = $request->rating;
            $trainer->save();

            return response()->json([
                'status' => 'success',
                'data' => $trainer,
                'message' => 'Rating trainer berhasil diupdate'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getByRating($minRating)
    {
        try {
            $trainers = PersonalTrainer::where('rating', '>=', $minRating)
                                     ->orderBy('rating', 'desc')
                                     ->get();
            return response()->json([
                'status' => 'success',
                'data' => $trainers
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}