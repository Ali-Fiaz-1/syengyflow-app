@component('mail::message')
# Purchase Order Status Update

Your purchase order **{{ $po->po_number }}** for project **{{ $po->project_name }}** has been **{{ ucfirst($status) }}**.

@if($status === 'rejected')
**Reason:** {{ $po->notes }}
@endif

Thanks,  
{{ config('app.name') }}
@endcomponent
