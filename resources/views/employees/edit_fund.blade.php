@extends('layouts.app')
@section('content')
<div class="container mx-auto p-6 max-w-md">
    <a href="{{ route('employees.funds.form', $employee) }}" class="btn btn-secondary mb-4">
        <i class="fas fa-arrow-left"></i> Back to Funds
    </a>

    <div class="card p-6">
        <h2 class="text-xl font-bold mb-4">Edit Fund</h2>

        <!-- Update Fund Form -->
        <form action="{{ route('employees.funds.update', $fund) }}" method="POST">
            @csrf
            @method('PUT')

            <label class="block mb-2">Amount</label>
            <input type="number" name="amount" value="{{ $fund->amount }}" class="form-input mb-4">

            <label class="block mb-2">Note</label>
            <textarea name="note" class="form-input mb-4">{{ $fund->note }}</textarea>

            <button type="submit" class="btn btn-primary mt-4">
                <i class="fas fa-save"></i> Update
            </button>
        </form>

        <!-- Delete Fund Form -->
        <form action="{{ route('employees.funds.delete', $fund) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this fund?');" class="mt-4">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete
            </button>
        </form>
    </div>
</div>
@endsection
