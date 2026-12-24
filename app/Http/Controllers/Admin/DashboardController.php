<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Http\JsonResponse;
use App\Exports\StudentsExport;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    // Dashboard & Students List (Accessible by Admin & Staff with Filters)
    public function index(Request $request)
    {
        $query = Student::query()->with('latestPayment');

        // Filters
        if ($request->filled('degree')) {
            $query->where('degree', $request->degree);
        }
        if ($request->filled('branch')) {
            $query->where('branch', $request->branch);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Clone query for counts before status filter
        $baseQuery = clone $query;

        // Dynamic Counts based on Degree/Branch filters
        $totalStudents = (clone $baseQuery)->count();
        $registeredCount = (clone $baseQuery)->where('is_registered', 1)->count();
        $unregisteredCount = (clone $baseQuery)->where('is_registered', 0)->count();
        $PaymentSuccess = (clone $baseQuery)->where('payment_status', 'completed')->count();
        $PaymentOverdue = (clone $baseQuery)->where('payment_status', 'overdue')->count();
        $PaymentPending = (clone $baseQuery)->where('payment_status', 'pending')->count();

        // Now apply status filter if selected
        if ($request->filled('status')) {
            $query->where('is_registered', $request->status == 'registered' ? 1 : 0);
        }

        $students = $query->paginate(2)->withQueryString();

        return view('admin.dashboard', compact('students', 'totalStudents', 'registeredCount', 'unregisteredCount', 'PaymentSuccess', 'PaymentOverdue', 'PaymentPending'));
    }

    public function export(Request $request)
    {
        $fileName = 'convocationStudents' . date('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(new StudentsExport($request), $fileName);
    }

    /* public function export(Request $request): StreamedResponse
    {
        $query = Student::query()->with('latestPayment');

        if ($request->filled('degree')) {
            $query->where('degree', $request->degree);
        }
        if ($request->filled('branch')) {
            $query->where('branch', $request->branch);
        }
        if ($request->filled('status')) {
            $query->where('is_registered', $request->status == 'registered' ? 1 : 0);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $students = $query->get();

        $fileName = 'students_export_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $columns = [
            'Roll No', 'Name', 'Email', 'Phone', 'Degree', 'Branch',
            'Status', 'Passing Year', 'Overdue', 'Ammount Paid',
            'PayU Id', 'Bank Reference', 'Payment Status',
        ];

        $formatCsvText = static function ($value): string {
            $value = trim((string) ($value ?? ''));
            return $value !== '' ? $value : 'N/A';
        };

        $callback = function () use ($students, $columns, $formatCsvText) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM taaki Hindi/special characters bhi Excel mein sahi dikhein
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, $columns);

            foreach ($students as $student) {
                $payment = $student->latestPayment;

                fputcsv($file, [
                    $formatCsvText($student->roll_no),
                    $student->name,
                    $student->email,
                    $formatCsvText($student->phone),
                    $student->degree,
                    $student->branch,
                    $student->is_registered ? 'Registered' : 'Unregistered',
                    $student->passing_year,
                    $student->overdue !== null ? $student->overdue : 'N/A',
                    $payment ? $payment->amount : 'N/A',
                    $payment ? $formatCsvText($payment->gateway_reference_id) : 'N/A',
                    $payment ? $formatCsvText($payment->bank_ref_num) : 'N/A',
                    $student->payment_status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }*/

    // Add Student Manually (Only Admin)
    public function storeStudent(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'roll_no' => 'required|unique:students,roll_no',
            'name' => 'required',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|unique:students,phone',
        ]);

        Student::create($request->all());
        return redirect()->back()->with('success', 'Student added successfully!');
    }

    // Delete Student (Only Admin)
    public function destroyStudent($id)
    {
        $this->authorizeAdmin();
        Student::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Student deleted successfully!');
    }

    // Manage Staff/Other Users (Only Admin can add/delete staff)
    public function manageUsers()
    {
        $this->authorizeAdmin();

        $users = User::whereDoesntHave('roles', function ($query) {
            $query->where('name', 'Admin');
        })
        ->with('roles')
        ->latest()
        ->paginate(10)
        ->withQueryString();

        $roles = Role::where('name', '!=', 'Admin')->orderBy('name')->get();

        return view('admin.manage-users', compact('users', 'roles'));
    }

    public function storeUser(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|string|exists:roles,name|not_in:Admin',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole($validated['role']);

        return redirect()->back()->with('success', $validated['role'] . ' user created successfully!');
    }

    public function destroyUser($id)
    {
        $this->authorizeAdmin();
        User::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Staff user deleted successfully!');
    }

    private function authorizeAdmin()
    {
        if (!auth()->user()->hasRole('Admin')) {
            abort(403, 'Unauthorized action. Only Admin can perform this task.');
        }
    }

    public function transactions()
    {
        $this->authorizeAdmin();
        $payments = \App\Models\Payment::with('student')->latest()->paginate(15);
        return view('admin.transactions', compact('payments'));
    }

    public function updatePaymentStatus(Request $request, Student $student)
    {
        $user = $request->user();

        if (!$user || !$user->hasRole('Accounts')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: Only Accounts users can update payment status.',
            ], 403);
        }

        $validated = $request->validate([
            'payment_status' => ['required', 'in:pending,overdue,completed'],
        ]);

        $status = $validated['payment_status'];

        $updates = [
            'payment_status' => $status,
        ];

        /* if ($status === 'completed') {
            $updates['is_registered'] = true;
        } elseif (in_array($status, ['pending', 'overdue'], true)) {
            $updates['is_registered'] = false;
        } */

        $student->update($updates);

        return response()->json([
            'success' => true,
            'message' => 'Payment status updated successfully.',
            'payment_status' => $student->payment_status,
            //'is_registered' => $student->is_registered,
        ]);
    }
}
