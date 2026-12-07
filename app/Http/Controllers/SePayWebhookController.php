<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use MongoDB\BSON\UTCDateTime;

class SePayWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $apiKey = trim((string) env('SEPAY_WEBHOOK_API_KEY', ''));
        $accountNumber = trim((string) env('SEPAY_ACCOUNT_NUMBER', ''));

        if ($apiKey === '' || $accountNumber === '') {
            return response()->json(['success' => false], 503);
        }

        $authorization = (string) $request->header('Authorization', '');

        if (!hash_equals('Apikey ' . $apiKey, $authorization)) {
            return response()->json(['success' => false], 401);
        }

        $validator = Validator::make($request->all(), [
            'id' => 'required|integer|min:1',
            'accountNumber' => ['required', 'regex:/^[0-9]+$/'],
            'transferType' => 'required|in:in,out',
            'transferAmount' => 'required|integer|min:1',
            'content' => 'nullable|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false], 422);
        }

        $data = $validator->validated();

        if (
            $data['transferType'] !== 'in'
            || (string) $data['accountNumber'] !== $accountNumber
            || !preg_match(
                '/\bMM\s+(DH[0-9]+)\b/i',
                (string) ($data['content'] ?? ''),
                $matches
            )
        ) {
            return response()->json(['success' => true]);
        }

        $code = strtoupper($matches[1]);
        $transactionId = (string) $data['id'];
        $amount = (int) $data['transferAmount'];

        $orders = DB::connection('mongodb')
            ->getMongoDB()
            ->selectCollection('DonHangs');

        $result = $orders->updateOne(
            [
                'MaDH' => $code,
                'PhuongThucThanhToan' => 'Chuyển khoản ngân hàng',
                'TrangThaiThanhToan' => 'Chờ thanh toán',
                'TrangThaiDonHang' => 'Chờ thanh toán',
                'SoTienChuyenKhoanXacMinh' => $amount,
                'SePayTransactionId' => ['$exists' => false],
            ],
            [
                '$set' => [
                    'TrangThaiThanhToan' => 'Đã thanh toán',
                    'TrangThaiDonHang' => 'Chờ xác nhận',
                    'SePayTransactionId' => $transactionId,
                    'NgayCapNhat' => new UTCDateTime(),
                ],
            ]
        );

        if ($result->getModifiedCount() === 0) {
            $alreadyProcessed = $orders->findOne([
                'MaDH' => $code,
                'SePayTransactionId' => $transactionId,
            ]);

            if ($alreadyProcessed === null) {
                logger()->warning('SePay: giao dịch cần đối soát', [
                    'MaDH' => $code,
                    'SePayTransactionId' => $transactionId,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Giao dịch chưa khớp với đơn chờ thanh toán.',
                ], 409);
            }
        }

        return response()->json(['success' => true]);
    }
}