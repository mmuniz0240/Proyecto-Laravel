<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;

class PaymentController extends Controller
{
    public function index()
    {
        return view('user.payment');
    }

    public function store(StorePaymentRequest $request)
    {
        $user = auth()->user();

        // Create or update subscription (Mocking payment success)
        $user->subscription()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'plan' => $request->plan, // 'Standard' or 'Premium' from form
                'status' => 'active',
                'start_date' => now(),
                'end_date' => now()->addMonth(),
            ]
        );

        return redirect()->route('payment_index')->with('success', 'Pago realizado correctamente. ¡Ahora eres ' . $request->plan . '!');
    }
}
