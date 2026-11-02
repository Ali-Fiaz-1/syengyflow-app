@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto bg-white shadow-lg rounded-lg p-8 mt-8">
    <h1 class="text-2xl font-semibold mb-6">Edit Expense ({{ $expense->tracking_number }})</h1>

    <form action="{{ route('expenses.update', $expense->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-4">
            <!-- Employee -->
            <div>
                <label class="block font-medium mb-1">Employee</label>
                <select name="employee_id" class="w-full border rounded p-2" required>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" {{ $expense->employee_id == $emp->id ? 'selected' : '' }}>
                            {{ $emp->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Date -->
            <div>
                <label class="block font-medium mb-1">Date</label>
                <input type="date" name="date" class="w-full border rounded p-2" value="{{ $expense->date }}" required>
            </div>

            <!-- Approved By -->
            <div>
                <label class="block font-medium mb-1">Approved By</label>
                <input type="text" name="approved_by" class="w-full border rounded p-2" value="{{ $expense->approved_by }}">
            </div>

            <!-- Project Name -->
            <div>
                <label class="block font-medium mb-1">Project Name</label>
                <input type="text" name="project_name" class="w-full border rounded p-2" value="{{ $expense->project_name }}" required>
            </div>

            <!-- Client Name -->
            <div>
                <label class="block font-medium mb-1">Client Name</label>
                <input type="text" name="client_name" class="w-full border rounded p-2" value="{{ $expense->client_name }}">
            </div>

            <!-- PO Number -->
            <div>
                <label class="block font-medium mb-1">PO Number</label>
                <input type="text" name="po_number" class="w-full border rounded p-2" value="{{ $expense->po_number }}">
            </div>

            <!-- Expense Category -->
            <div>
                <label class="block font-medium mb-1">Expense Category</label>
                <input type="text" name="expense_category" class="w-full border rounded p-2" value="{{ $expense->expense_category }}" required>
            </div>

            <!-- Sub Category -->
            <div>
                <label class="block font-medium mb-1">Expense Subcategory</label>
                <input type="text" name="expense_subcategory" class="w-full border rounded p-2" value="{{ $expense->expense_subcategory }}">
            </div>

            <!-- Nested Sub Category -->
            <div>
                <label class="block font-medium mb-1">Nested Subcategory</label>
                <input type="text" name="expense_nested_subcategory" class="w-full border rounded p-2" value="{{ $expense->expense_nested_subcategory }}">
            </div>

            <!-- Amount -->
            <div>
                <label class="block font-medium mb-1">Amount</label>
                <input type="number" step="0.01" name="amount" class="w-full border rounded p-2" value="{{ $expense->amount }}" required>
            </div>

            <!-- Bill Status -->
            <div>
                <label class="block font-medium mb-1">Bill Status</label>
                <select name="bill_status" class="w-full border rounded p-2" required>
                    <option {{ $expense->bill_status == 'Available' ? 'selected' : '' }}>Available</option>
                    <option {{ $expense->bill_status == 'Not Available' ? 'selected' : '' }}>Not Available</option>
                    <option {{ $expense->bill_status == 'Pending' ? 'selected' : '' }}>Pending</option>
                </select>
            </div>

            <!-- Mode of Payment -->
            <div>
                <label class="block font-medium mb-1">Mode of Payment</label>
                <select name="mode_of_payment" class="w-full border rounded p-2" required>
                    <option {{ $expense->mode_of_payment == 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option {{ $expense->mode_of_payment == 'Cheque' ? 'selected' : '' }}>Cheque</option>
                    <option {{ $expense->mode_of_payment == 'Online' ? 'selected' : '' }}>Online</option>
                </select>
            </div>

            <!-- Paid By -->
            <div class="col-span-2">
                <label class="block font-medium mb-1">Paid By</label>
                <input type="text" name="paid_by" class="w-full border rounded p-2" value="{{ $expense->paid_by }}" required>
            </div>

            <!-- Paid By Other -->
            <div class="col-span-2">
                <label class="block font-medium mb-1">Paid By Other</label>
                <input type="text" name="paid_by_other" class="w-full border rounded p-2" value="{{ $expense->paid_by_other }}">
            </div>

            <!-- Comment -->
            <div class="col-span-2">
                <label class="block font-medium mb-1">Comment</label>
                <textarea name="comment" rows="3" class="w-full border rounded p-2">{{ $expense->comment }}</textarea>
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('expenses.index') }}" class="bg-gray-300 px-4 py-2 rounded mr-2">Cancel</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update Expense</button>
        </div>
    </form>
</div>
@endsection
