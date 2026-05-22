@extends('layouts.userpanel')

@section('title', 'Payments')

@section('userpanel_content')
    <div class="userpanel-page">
        <header class="userpanel-page-head">
            <h1 class="userpanel-page-title">Payments</h1>
            <p class="userpanel-page-lead muted">Completed payments for quotations you sent or received.</p>
        </header>

        @if ($payments->isEmpty())
            <p class="muted">No completed payments yet.</p>
        @else
            <div class="table-responsive">
                <table class="userpanel-table">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Role</th>
                            <th>Counterparty</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            @php
                                $isPayer = $payment->payer_id === auth()->id();
                                $counterparty = $isPayer ? $payment->payee : $payment->payer;
                                $quotation = $payment->payable;
                            @endphp
                            <tr>
                                <td>
                                    @if ($quotation instanceof \Modules\Message\Models\Quotation)
                                        <a href="{{ route('portal.quotations.show', $quotation->uuid) }}">
                                            {{ $payment->reference ?? $quotation->reference }}
                                        </a>
                                    @else
                                        {{ $payment->reference ?? '—' }}
                                    @endif
                                </td>
                                <td>{{ $payment->amount ?? '—' }} {{ $payment->currency }}</td>
                                <td>{{ str_replace('_', ' ', ucfirst($payment->method)) }}</td>
                                <td>{{ $isPayer ? 'Paid' : 'Received' }}</td>
                                <td>{{ $counterparty?->name ?? '—' }}</td>
                                <td>{{ $payment->completed_at?->format('M j, Y g:i A') ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $payments->links() }}
        @endif
    </div>
@endsection
