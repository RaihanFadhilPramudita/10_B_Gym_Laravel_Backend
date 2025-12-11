<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    public function index()
    {
        try {
            $reviews = Review::with(['pelanggan', 'layanan'])->get();
            return response()->json([
                'status' => 'success',
                'data' => $reviews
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
                'rating' => 'required|numeric|min:0|max:5',
                'komentar' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $review = Review::create($request->all());
            return response()->json([
                'status' => 'success',
                'data' => $review,
                'message' => 'Review berhasil ditambahkan'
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
            $review = Review::with(['pelanggan', 'layanan'])->findOrFail($id);
            return response()->json([
                'status' => 'success',
                'data' => $review
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Review tidak ditemukan'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'rating' => 'numeric|min:0|max:5',
                'komentar' => 'string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            $review = Review::findOrFail($id);
            $review->update($request->all());

            return response()->json([
                'status' => 'success',
                'data' => $review,
                'message' => 'Review berhasil diupdate'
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
            $review = Review::findOrFail($id);
            $review->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Review berhasil dihapus'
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
            $rating = $request->get('rating');
            $layananId = $request->get('id_layanan');

            $reviews = Review::with(['pelanggan', 'layanan'])
                ->where(function($q) use ($query) {
                    $q->where('komentar', 'LIKE', "%{$query}%");
                });

            if ($rating) {
                $reviews->where('rating', $rating);
            }

            if ($layananId) {
                $reviews->where('id_layanan', $layananId);
            }

            return response()->json([
                'status' => 'success',
                'data' => $reviews->get()
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getByLayanan($layananId)
    {
        try {
            $reviews = Review::with(['pelanggan', 'layanan'])
                           ->where('id_layanan', $layananId)
                           ->get();
            
            $averageRating = $reviews->avg('rating');

            return response()->json([
                'status' => 'success',
                'data' => [
                    'reviews' => $reviews,
                    'average_rating' => round($averageRating, 2)
                ]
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
            $reviews = Review::with(['pelanggan', 'layanan'])
                           ->where('id_pelanggan', $pelangganId)
                           ->get();
            return response()->json([
                'status' => 'success',
                'data' => $reviews
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}