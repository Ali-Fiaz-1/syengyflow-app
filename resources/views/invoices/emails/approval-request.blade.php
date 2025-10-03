@component('mail::message')
# Invoice Approval Request

A new invoice has been submitted for approval.

**Employee:** {{ $invoice->employee_name }}  
**Project:** {{ $invoice->project_name }}  
**Client:** {{ $invoice->client_name ?? 'N/A' }}  
**Amount:** {{ number_format($invoice->amount, 2) }}  
**Payment Mode:** {{ $invoice->mode_of_payment }}  
**Date:** {{ $invoice->date }}

@component('mail::button', ['url' => route('invoices.approve', $invoice->id)])
Approve Invoice
@endcomponent

@component('mail::button', ['url' => route('invoices.reject', $invoice->id)])
Reject Invoice
@endcomponent


Thanks,  
{{ config('app.name') }}
@endcomponent
