@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-4">Edit Invoice</h2>

    <form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold mb-1">Employee ID</label>
                <input type="text" name="employee_id" value="{{ $invoice->employee_id }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Employee Name</label>
                <input type="text" name="employee_name" value="{{ $invoice->employee_name }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Project Name</label>
                <input type="text" name="project_name" value="{{ $invoice->project_name }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Client Name</label>
                <input type="text" name="client_name" value="{{ $invoice->client_name }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Amount</label>
                <input type="number" step="0.01" name="amount" value="{{ $invoice->amount }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Mode of Payment</label>
                <input type="text" name="mode_of_payment" value="{{ $invoice->mode_of_payment }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">PO Number</label>
                <input type="text" name="po_number" value="{{ $invoice->po_number }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">PO Amount</label>
                <input type="number" step="0.01" name="po_amount" value="{{ $invoice->po_amount }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Total Received</label>
                <input type="number" step="0.01" name="total_received" value="{{ $invoice->total_received }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block font-semibold mb-1">Remaining Amount</label>
                <input type="number" step="0.01" name="remaining_amount" value="{{ $invoice->remaining_amount }}" class="w-full border rounded p-2">
            </div>

            <div class="col-span-2">
                <label class="block font-semibold mb-1">Comment</label>
                <textarea name="comment" rows="3" class="w-full border rounded p-2">{{ $invoice->comment }}</textarea>
            </div>
        </div>

        <div class="mt-4 flex justify-end space-x-3">
            <a href="{{ route('invoices.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
        </div>
    </form>
</div>
@endsection
