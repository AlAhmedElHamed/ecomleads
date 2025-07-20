<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Services\Payment\InstapayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InstapayController extends Controller
{
    protected InstapayService $instapayService;

    public function __construct(InstapayService $instapayService)
    {
        $this->instapayService = $instapayService;
    }

    public function handleCallback(Request $request)
    {
        try {
            $reference = $request->get('reference');
            $result = $this->instapayService->verifyPayment($reference);

            if ($result['success']) {
                return redirect()->route('payment.instapay')->with('success', 'Payment processed successfully');
            }

            return redirect()->route('payment.instapay')->with('error', 'Payment verification failed');
        } catch (\Exception $e) {
            Log::error('Instapay callback error', [
                'error' => $e->getMessage(),
                'data' => $request->all(),
            ]);

            return redirect()->route('payment.instapay')->with('error', 'Payment verification failed');
        }
    }

    public function handleWebhook(Request $request)
    {
        try {
            $this->instapayService->processWebhook($request->all());
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('Instapay webhook error', [
                'error' => $e->getMessage(),
                'data' => $request->all(),
            ]);

            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}
