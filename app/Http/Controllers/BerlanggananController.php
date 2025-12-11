<?php

namespace App\Http\Controllers;

use App\Models\Berlangganan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class BerlanggananController extends Controller
{
    public function subscribe(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
                'membership_type' => 'required|in:Basic,Premium,VIP',
                'payment_method' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validator->errors()
                ], 422);
            }

            // Get pelanggan data
            $pelanggan = Pelanggan::findOrFail($request->id_pelanggan);

            // Check existing active membership
            $activeMembership = Berlangganan::where('id_pelanggan', $request->id_pelanggan)
                                          ->where('is_active', true)
                                          ->whereDate('end_date', '>=', Carbon::now())
                                          ->first();

            if ($activeMembership) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User already has active membership'
                ], 422);
            }

            $membershipTypes = Berlangganan::getMembershipTypes();
            $selectedType = $membershipTypes[$request->membership_type];

            $startDate = Carbon::now();
            $endDate = $startDate->copy()->addDays($selectedType['duration']);

            $berlangganan = Berlangganan::create([
                'id_pelanggan' => $request->id_pelanggan,
                'nama_pelanggan' => $pelanggan->nama_pelanggan,
                'email' => $pelanggan->email,
                'no_telepon' => $pelanggan->no_telepon,
                'nama_langganan' => $request->membership_type,
                'membership_type' => $request->membership_type,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'price' => $selectedType['price'],
                'payment_status' => 'paid',
                'is_active' => true
            ]);

            return response()->json([
                'status' => 'success',
                'data' => [
                    'membership_id' => $berlangganan->id_langganan,
                    'membership_type' => $berlangganan->membership_type,
                    'start_date' => $berlangganan->start_date->format('Y-m-d'),
                    'end_date' => $berlangganan->end_date->format('Y-m-d'),
                    'days_left' => $berlangganan->daysLeft()
                ],
                'message' => 'Membership subscription successful'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }
}