<?php

declare(strict_types=1);

namespace Modules\Payment\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Payment\Models\Payment;

class PaymentHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        assert($user instanceof User);

        $payments = Payment::query()
            ->with(['payer', 'payee', 'payable'])
            ->where(function ($query) use ($user): void {
                $query->where('payer_id', $user->id)
                    ->orWhere('payee_id', $user->id);
            })
            ->where('status', Payment::STATUS_COMPLETED)
            ->orderByDesc('completed_at')
            ->orderByDesc('id')
            ->paginate(20);

        return view('payment::index', [
            'payments' => $payments,
        ]);
    }
}
