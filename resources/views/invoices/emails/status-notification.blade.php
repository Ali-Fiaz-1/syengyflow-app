@component('mail::message')
# Invoice Status Update

Your invoice **{{ $invoice->id }}** for project **{{ $invoice->project_name }}** has been **{{ ucfirst($status) }}**.

@if($status === 'rejected' && !empty($reason))
**Reason:** {{ $reason }}
@endif

Thanks,  
{{ config('app.name') }}
@endcomponent
