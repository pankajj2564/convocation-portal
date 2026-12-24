<?php

namespace App\Exports;

use App\Models\Student;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class StudentsExport extends DefaultValueBinder implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithCustomValueBinder,
    ShouldAutoSize
{
    public function __construct(private readonly Request $request) {}

    public function collection()
    {
        $query = Student::query()->with('latestPayment');

        if ($this->request->filled('degree')) {
            $query->where('degree', $this->request->degree);
        }
        if ($this->request->filled('branch')) {
            $query->where('branch', $this->request->branch);
        }
        if ($this->request->filled('status')) {
            $query->where('is_registered', $this->request->status == 'registered' ? 1 : 0);
        }
        if ($this->request->filled('payment_status')) {
            $query->where('payment_status', $this->request->payment_status);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Roll No', 'Name', 'Email', 'Phone', 'Degree', 'Branch',
            'Status', 'Passing Year', 'Overdue', 'Amount Paid',
            'PayU Id', 'Bank Reference', 'Payment Status',
        ];
    }

    public function map($student): array
    {
        $payment = $student->latestPayment;

        return [
            $student->roll_no ? (string) $student->roll_no : 'N/A',
            $student->name,
            $student->email,
            $student->phone ? (string) $student->phone : 'N/A',
            $student->degree,
            $student->branch,
            $student->is_registered ? 'Registered' : 'Unregistered',
            $student->passing_year,
            $student->overdue !== null ? $student->overdue : 'N/A',
            $payment?->amount ?? 'N/A',
            $payment?->gateway_reference_id ? (string) $payment->gateway_reference_id : 'N/A',
            $payment?->bank_ref_num ? (string) $payment->bank_ref_num : 'N/A',
            $student->payment_status,
        ];
    }

    public function bindValue(Cell $cell, $value): bool
    {
        if (in_array($cell->getColumn(), ['A', 'D', 'K', 'L'], true) && is_string($value) && preg_match('/^\d{10,}$/', $value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }
}