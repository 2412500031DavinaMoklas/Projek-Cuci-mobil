<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class TransaksiController extends BaseController
{
    public function store()
    {
        try {
            $db = \Config\Database::connect();

            /* ================= AMBIL DATA ================= */

            $servicesJson = $this->request->getPost('services');
            $paymentMethod = $this->request->getPost('payment_method') ?? 'cash';
            $cashReceived = ($paymentMethod === 'cash') ? (int) $this->request->getPost('cash_received') : 0;
            $discountPercent = (int) $this->request->getPost('discount_percent');
            $autoDiscountPercent = (int) $this->request->getPost('auto_discount_percent');
            $discountTier = (int) $this->request->getPost('discount_tier');
            $claimFreeWash = $this->request->getPost('claim_free_wash') ? 1 : 0;
            $claimedServiceId = $this->request->getPost('claimed_service_id');

            $memberId = $this->request->getPost('member_id');
            $namaPelanggan = $this->request->getPost('nama_pelanggan');

            // DEBUG: Log received data
            log_message('debug', 'Transaction Data: ' . json_encode([
                'memberId' => $memberId,
                'paymentMethod' => $paymentMethod,
                'cashReceived' => $cashReceived,
                'autoDiscountPercent' => $autoDiscountPercent,
                'discountTier' => $discountTier,
                'claimFreeWash' => $claimFreeWash,
                'servicesJson' => $servicesJson
            ]));

            // DEFAULT GUEST
            if (empty($namaPelanggan)) {
                $namaPelanggan = 'Guest';
            }

            // VALIDASI SERVICE
            if (empty($servicesJson)) {
                return '<div class="alert alert-danger">Transaksi tidak valid: Pilih layanan terlebih dahulu</div>';
            }

            $services = json_decode($servicesJson, true);
            if (!is_array($services) || empty($services)) {
                return '<div class="alert alert-danger">Data layanan tidak valid</div>';
            }

            // Calculate backend totals
            $subtotal = 0;
            foreach ($services as $s) {
                $subtotal += $s['harga'];
            }

            // Determine discount tier and percent based on member points (backend calculation)
            $autoDiscountPercent = 0;
            $calculatedDiscountTier = 0;

            if (!empty($memberId)) {
                // Get current member points from database
                $member = $db->table('members')
                    ->select('point')
                    ->where('member_id', $memberId)
                    ->get()
                    ->getRow();

                if ($member) {
                    $currentPoints = $member->point;

                    // Determine discount tier based on points
                    if ($currentPoints >= 300) {
                        $autoDiscountPercent = 75;
                        $calculatedDiscountTier = 300;
                    } elseif ($currentPoints >= 200) {
                        $autoDiscountPercent = 50;
                        $calculatedDiscountTier = 200;
                    } elseif ($currentPoints >= 100) {
                        $autoDiscountPercent = 25;
                        $calculatedDiscountTier = 100;
                    }
                }
            }

            // Calculate total with manual discount first
            $manualDiscountAmount = $subtotal * ($discountPercent / 100);
            $tempTotal = $subtotal - $manualDiscountAmount;

            // Apply free wash: only for specific services and if available
            $freeWashApplied = false;
            $freeWashPrice = 0;
            $claimedServiceName = '';
            $adjustedServices = $services; // Copy services for receipt display

            if ($claimFreeWash && !empty($memberId) && !empty($claimedServiceId)) {
                // Get member free wash available
                $memberData = $db->table('members')
                    ->select('free_wash_available')
                    ->where('member_id', $memberId)
                    ->get()
                    ->getRow();

                if ($memberData && $memberData->free_wash_available > 0) {
                    // Find the claimed service
                    $claimedService = null;
                    foreach ($services as $key => $s) {
                        if ($s['layanan_id'] == $claimedServiceId) {
                            $claimedService = $s;
                            $claimedServiceKey = $key;
                            break;
                        }
                    }

                    if ($claimedService) {
                        // Get service name for validation
                        $serviceData = $db->table('layanan')
                            ->select('nama_layanan')
                            ->where('layanan_id', $claimedServiceId)
                            ->get()
                            ->getRow();

                        if ($serviceData) {
                            $serviceName = $serviceData->nama_layanan;
                            // Valid services for free wash
                            $validServices = ['Cuci Body', 'Cuci Komplit', 'Cuci Robotik'];
                            if (in_array($serviceName, $validServices)) {
                                $freeWashPrice = $claimedService['harga'];
                                $tempTotal -= $freeWashPrice;
                                $tempTotal = max(0, $tempTotal);
                                $freeWashApplied = true;
                                $claimedServiceName = $serviceName;

                                // Adjust the service price to 0 for receipt display
                                $adjustedServices[$claimedServiceKey]['harga'] = 0;
                            }
                        }
                    }
                }
            }

            // Apply automatic discount only if tempTotal > 0
            $totalDiscountPercent = $discountPercent; // Start with manual discount
            $autoDiscountAmount = 0;
            if (!empty($memberId) && $autoDiscountPercent > 0 && $tempTotal > 0) {
                $totalDiscountPercent += $autoDiscountPercent;
                $autoDiscountAmount = $subtotal * ($autoDiscountPercent / 100);
            }

            // Calculate final discount amount and total
            $discountAmount = $subtotal * ($totalDiscountPercent / 100);
            $finalTotal = $subtotal - $discountAmount;

            // Re-apply free wash to final total
            if ($freeWashApplied) {
                $finalTotal = max(0, $finalTotal - $freeWashPrice);
            }

            // DEBUG: Log calculation details
            log_message('debug', 'Calculation Details: ' . json_encode([
                'subtotal' => $subtotal,
                'totalDiscountPercent' => $totalDiscountPercent,
                'calculatedDiscountTier' => $calculatedDiscountTier,
                'discountAmount' => $discountAmount,
                'finalTotalBeforeFreeWash' => $subtotal - $discountAmount,
                'freeWashApplied' => $freeWashApplied,
                'freeWashPrice' => $freeWashPrice,
                'finalTotal' => $finalTotal,
                'cashReceived' => $cashReceived,
                'paymentMethod' => $paymentMethod
            ]));

            /* ================= VALIDASI CASH JIKA METODE CASH ================= */
            if ($paymentMethod === 'cash' && $cashReceived < $finalTotal) {
                log_message('debug', 'Cash validation failed: cashReceived=' . $cashReceived . ' < finalTotal=' . $finalTotal);
                return '<div class="alert alert-danger">Uang tunai tidak cukup</div>';
            }

            /* ================= INSERT TRANSAKSI ================= */

            $statusBayar = 'paid'; // Always paid for both cash and QRIS

            $transaksiData = [
                'nama_pelanggan' => $namaPelanggan,
                'total_bayar' => $finalTotal,
                'cash_received' => $cashReceived,
                'metode_bayar' => $paymentMethod,
                'status_bayar' => $statusBayar,
                'user_id' => session()->get('user_id'),
                'member_id' => !empty($memberId) ? $memberId : null,
                'discount_percent' => $totalDiscountPercent,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $db->table('transaksi')->insert($transaksiData);
            $transaksiId = $db->insertID();

            /* ================= INSERT DETAIL ================= */

            foreach ($services as $s) {
                $db->table('transaksi_detail')->insert([
                    'transaksi_id' => $transaksiId,
                    'layanan_id' => $s['layanan_id'],
                    'harga' => $s['harga'],
                ]);
            }

            /* ================= UPDATE MEMBER ================= */

            if (!empty($memberId)) {
                // Get current visit count before increment
                $currentMember = $db->table('members')
                    ->select('visit')
                    ->where('member_id', $memberId)
                    ->get()
                    ->getRow();

                $currentVisit = $currentMember ? $currentMember->visit : 0;

                // Increment visit only if free wash was not claimed
                if (!$freeWashApplied) {
                    $db->table('members')
                        ->where('member_id', $memberId)
                        ->set('visit', 'visit + 1', false)
                        ->update();
                    $newVisit = $currentVisit + 1;
                } else {
                    $newVisit = $currentVisit;
                }

                // Check if we need to increment free_wash (every 7 visits)
                $oldFreeWashCount = floor($currentVisit / 7);
                $newFreeWashCount = floor($newVisit / 7);
                if ($newFreeWashCount > $oldFreeWashCount) {
                    $db->table('members')
                        ->where('member_id', $memberId)
                        ->set('free_wash_available', 'free_wash_available + 1', false)
                        ->update();
                }

                // Decrement free_wash if claimed
                if ($freeWashApplied) {
                    $db->table('members')
                        ->where('member_id', $memberId)
                        ->set('free_wash_available', 'free_wash_available - 1', false)
                        ->update();
                }

                // Deduct points if automatic discount was used
                if ($totalDiscountPercent > 0) {
                    $db->table('members')
                        ->where('member_id', $memberId)
                        ->set('point', 'point - ' . $calculatedDiscountTier, false)
                        ->update();
                }

                // Increment points: +10 for every successful transaction
                $db->table('members')
                    ->where('member_id', $memberId)
                    ->set('point', 'point + 10', false)
                    ->update();
            }

            // Calculate daily queue number
            $today = date('Y-m-d');
            $queueNumber = $db->table('transaksi')
                ->where('DATE(created_at)', $today)
                ->countAllResults();

            $discountDetails = [];
            // Only show automatic discount if it was actually applied (tempTotal > 0)
            if ($autoDiscountPercent > 0 && $tempTotal > 0) {
                $autoDiscountAmount = $subtotal * ($autoDiscountPercent / 100);
                $discountDetails[] = [
                    'type' => 'point_discount',
                    'description' => $calculatedDiscountTier . ' points = ' . $autoDiscountPercent . '%',
                    'amount' => $autoDiscountAmount
                ];
            }
            if ($discountPercent > 0) {
                $manualDiscountAmount = $subtotal * ($discountPercent / 100);
                $discountDetails[] = [
                    'type' => 'discount_percent',
                    'description' => 'Manual Discount ' . $discountPercent . '%',
                    'amount' => $manualDiscountAmount
                ];
            }
            if ($freeWashApplied) {
                $discountDetails[] = [
                    'type' => 'free_wash',
                    'description' => 'Free Wash Reward (' . $claimedServiceName . ')',
                    'amount' => $freeWashPrice
                ];
            }

            $transaksi = [
                'transaksi_id' => $transaksiId,
                'nama_pelanggan' => $namaPelanggan,
                'subtotal' => $subtotal,
                'discount_percent' => $totalDiscountPercent,
                'discount_amount' => $discountAmount,
                'total_bayar' => $finalTotal,
                'cash_received' => $cashReceived,
                'metode_bayar' => $paymentMethod,
                'created_at' => $transaksiData['created_at']
            ];

            $change = $cashReceived - $finalTotal;

            // Always return nota_modal.php for both payment methods
            return view('transaksi/nota_modal', [
                'transaksi' => $transaksi,
                'details' => $adjustedServices, // Use adjusted services for receipt display
                'change' => $change,
                'cashier' => session()->get('username') ?? 'Admin',
                'queue_number' => $queueNumber,
                'discount_details' => $discountDetails
            ]);

        } catch (\Exception $e) {
            return '<div class="alert alert-danger">Error: ' . esc($e->getMessage()) . '</div>';
        }
    }
}
