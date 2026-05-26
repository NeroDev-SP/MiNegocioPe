@extends('layouts.panel')

@section('content')

<h1 class="text-xl font-bold mb-4">Facturación</h1>

@if($invoices->isEmpty())
    <x-empty-state
        title="No hay facturas"
        description="Aquí verás tus facturas mensuales de suscripción."
    />
@else
    <div class="space-y-3">
        @foreach($invoices as $invoice)
            <x-card>
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-semibold">
                            {{ $invoice->period_label }}
                        </p>
                        <p class="text-sm text-gray-500">
                            Vence: {{ $invoice->due_at->format('d/m/Y') }}
                        </p>
                    </div>

                    @if($invoice->isOverdue())
                        <x-badge status="overdue" />
                    @else
                        <x-badge :status="$invoice->status" />
                    @endif
                </div>

                <div class="mt-3 flex justify-between items-center">
                    <span class="font-bold">
                        S/ {{ number_format($invoice->amount, 2) }}
                    </span>

                    <a href="{{ route('panel.billing.invoices.show', $invoice) }}"
                       class="text-indigo-600 text-sm font-medium">
                        Ver →
                    </a>
                </div>
            </x-card>
        @endforeach
    </div>
@endif

@endsection

