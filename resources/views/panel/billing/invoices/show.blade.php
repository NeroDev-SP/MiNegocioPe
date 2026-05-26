@extends('layouts.panel')

@section('content')

<h1 class="text-xl font-bold mb-4">
    Factura {{ $invoice->period_label }}
</h1>

<x-card title="Resumen">
    <div class="space-y-2">
        <p>Monto: <strong class="text-lg">S/ {{ number_format($invoice->amount, 2) }}</strong></p>
        <p class="text-sm text-gray-600">Período: {{ $invoice->period_start->format('d/m/Y') }} - {{ $invoice->period_end->format('d/m/Y') }}</p>
        <p class="text-sm text-gray-600">Vence: {{ $invoice->due_at->format('d/m/Y H:i') }}</p>
        <p>Estado: <x-badge :status="$invoice->isOverdue() ? 'overdue' : $invoice->status" /></p>
    </div>
</x-card>

@if($invoice->isPending())
    <x-card title="Pagar factura" class="mt-4">
        <p class="text-sm text-gray-600 mb-4">
            Realiza el pago por transferencia o Yape y sube el comprobante. 
            La factura será verificada y marcada como pagada.
        </p>

        <form method="POST"
              action="{{ route('panel.billing.invoices.pay', $invoice) }}"
              enctype="multipart/form-data"
              class="space-y-3">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Comprobante de pago
                </label>
                <input type="file"
                       name="proof"
                       required
                       accept="image/*,application/pdf"
                       class="block w-full text-sm text-gray-500
                           file:mr-4 file:py-2 file:px-4
                           file:rounded-lg file:border-0
                           file:text-sm file:font-semibold
                           file:bg-indigo-50 file:text-indigo-700
                           hover:file:bg-indigo-100" />
                <p class="text-xs text-gray-500 mt-1">
                    Formatos aceptados: JPG, PNG, PDF (máx. 2MB)
                </p>
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                Enviar comprobante
            </button>
        </form>
    </x-card>
@elseif($invoice->status === 'paid')
    <x-card title="Factura pagada" class="mt-4">
        <p class="text-sm text-gray-600">
            Esta factura fue pagada el {{ $invoice->paid_at->format('d/m/Y H:i') }}.
        </p>
        @if($invoice->payment)
            <p class="text-xs text-gray-500 mt-2">
                Pago #{{ $invoice->payment->id }} - Método: {{ $invoice->payment->method ?? 'Manual' }}
            </p>
        @endif
    </x-card>
@endif

@php
    $logs = $invoice->activityLogs;
@endphp

@if($logs->count() > 0)
    <x-card title="Actividad" class="mt-4">
        <ul class="text-sm space-y-2">
            @foreach($logs as $log)
                <li class="flex items-start">
                    <span class="text-gray-400 mr-3">{{ $log->created_at->format('d/m H:i') }}</span>
                    <span>{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span>
                </li>
            @endforeach
        </ul>
    </x-card>
@endif

@endsection

