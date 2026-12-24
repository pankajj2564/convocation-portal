<?php

namespace App\Imports;

use App\Models\Student;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToCollection, WithHeadingRow
{
    public int $createdCount = 0;
    public int $updatedCount = 0;
    public int $skippedCount = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $rollNo      = trim((string) ($row['roll_no'] ?? ''));
            $email       = trim((string) ($row['email'] ?? ''));
            $phone       = trim((string) ($row['phone'] ?? ''));
            $name        = isset($row['name']) ? trim((string) $row['name']) : null;
            $degree      = isset($row['degree']) ? trim((string) $row['degree']) : null;
            $branch      = isset($row['branch']) ? trim((string) $row['branch']) : null;
            $passingYear = $row['passing_year'] ?? $row['passingyear'] ?? null;

            if ($rollNo === '' && $email === '') {
                $this->skippedCount++;
                continue;
            }

            $student = Student::query()
                ->when($rollNo !== '', fn ($q) => $q->where('roll_no', $rollNo))
                ->when($rollNo === '' && $email !== '', fn ($q) => $q->where('email', $email))
                ->first();

            $payload = [
                'roll_no'      => $rollNo !== '' ? $rollNo : $student?->roll_no,
                'name'         => $name !== '' ? $name : $student?->name,
                'email'        => $email !== '' ? $email : $student?->email,
                'phone'        => $phone !== '' ? $phone : $student?->phone,
                'degree'       => $degree !== '' ? $degree : $student?->degree,
                'branch'       => $branch !== '' ? $branch : $student?->branch,
                'passing_year' => $passingYear ?? $student?->passing_year,
            ];

            if ($student) {
                $student->update($payload);
                $this->updatedCount++;
            } else {
                Student::create($payload);
                $this->createdCount++;
            }
        }
    }
}