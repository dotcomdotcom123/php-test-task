@extends('layouts.app')

@section('title', 'Webhook платежей')

@section('content')
<h1>Webhook платежей</h1>

<p>Всего: {{ $payments->count() }}</p>

<table>
    <thead>
        <tr>
            <th>Payment ID</th>
            <th>Статус</th>
            <th>Сумма</th>
            <th>Дата</th>
            <th>Ошибка</th>
        </tr>
    </thead>
    <tbody>
        @forelse($payments as $payment)
            <tr>
                <td>{{ $payment->payment_id }}</td>
                <td class="{{ $payment->status }}">{{ $payment->status }}</td>
                <td>{{ number_format($payment->amount, 2) }} {{ $payment->currency }}</td>
                <td>{{ $payment->created_at->format('d.m.Y H:i:s') }}</td>
                <td>{{ $payment->error_message ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #999;">Нет данных</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
