<?php

namespace App\Exports;

use App\Models\Expense;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ExpensesExport implements FromView
{
    protected $department;
    protected $project;
    protected $start_date;
    protected $end_date;

    public function __construct($department = null, $project = null, $start_date = null, $end_date = null)
    {
        $this->department = $department;
        $this->project = $project;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    public function view(): View
    {
        $query = Expense::with('employee')
            ->where('division_code', $this->department)
            ->where('project_name', $this->project);

        if ($this->start_date) {
            $query->whereDate('date', '>=', $this->start_date);
        }
        if ($this->end_date) {
            $query->whereDate('date', '<=', $this->end_date);
        }

        // get collection once
        $expensesCollection = $query->get();

        // keep grouping by exact category for the rows (so export layout matches the page)
        $expenses = $expensesCollection->groupBy('expense_category');

        // compute totals using case-insensitive substring matching,
        // so categories like "Office_Expense" or "office expense" both match.
        $officeTotal = $expensesCollection
            ->filter(fn($e) => stripos($e->expense_category ?? '', 'office') !== false)
            ->sum('amount');

        $projectTotal = $expensesCollection
            ->filter(fn($e) => stripos($e->expense_category ?? '', 'project') !== false)
            ->sum('amount');

        $personalTotal = $expensesCollection
            ->filter(fn($e) => stripos($e->expense_category ?? '', 'personal') !== false)
            ->sum('amount');

        $overall = $expensesCollection->sum('amount');

        $totals = [
            'office'   => $officeTotal,
            'project'  => $projectTotal,
            'personal' => $personalTotal,
            'overall'  => $overall,
        ];

        return view('exports.expenses', [
            'department' => $this->department,
            'project'    => $this->project,
            'start_date' => $this->start_date,
            'end_date'   => $this->end_date,
            'expenses'   => $expenses,
            'totals'     => $totals,
        ]);
    }
}
