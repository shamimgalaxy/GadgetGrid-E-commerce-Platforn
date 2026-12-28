<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\SslCommerzService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class PaymentController extends Controller
{
    public function __construct(private SslCommerzService $sslcommerz)
    {
    }

    public function success(Request $request)
    {
        $order = $this->findOrder($request);
        $this->confirm($order, $request);

        return $this->showResult($order);
    }

    public function fail(Request $request)
    {
        return $this->close($request, 'failed');
    }

    public function cancel(Request $request)
    {
        return $this->close($request, 'cancelled');
    }

    public function ipn(Request $request)
    {
        $this->confirm($this->findOrder($request), $request);

        return response('OK');
    }

    private function findOrder(Request $request): Order
    {
        return Order::where('transaction_id', (string) $request->input('tran_id'))
            ->where('payment_method', 'online')
            ->firstOrFail();
    }

    private function confirm(Order $order, Request $request): void
    {
        $valId = (string) $request->input('val_id');

        if ($order->payment_status !== 'paid' && $valId && $this->sslcommerz->isPaid($order, $valId)) {
            $order->update(['payment_status' => 'paid', 'status' => 'pending']);
        }
    }

    private function close(Request $request, string $status)
    {
        $order = $this->findOrder($request);

        if ($order->payment_status !== 'paid') {
            $order->update(['payment_status' => $status, 'status' => 'cancelled']);
        }

        return $this->showResult($order);
    }

    private function showResult(Order $order)
    {
        return redirect()->to(URL::temporarySignedRoute('checkout.result', now()->addMinutes(30), ['order' => $order->id]), 303);
    }
}