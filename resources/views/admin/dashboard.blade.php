@extends('admin.layouts.app')

@section('title', 'Students Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Students Management</h3>
    @if(auth()->user()->hasRole('Admin'))
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addStudentModal"><i class="fas fa-plus"></i> Add Student</button>
    @endif
</div>

<!-- Count Cards Section (Fixed with row and proper spacing) -->
<div class="row mb-4">
    <div class="col-md-2 mb-3 mb-md-0">
        <div class="card p-3 bg-primary text-white shadow-sm">
            <h5>Total Filtered Students</h5>
            <h3 class="mb-0">{{ $totalStudents }}</h3>
        </div>
    </div>
    <div class="col-md-2 mb-3 mb-md-0">
        <div class="card p-3 bg-success text-white shadow-sm">
            <h5>Registered</h5>
            <h3 class="mb-0">{{ $registeredCount }}</h3>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card p-3 bg-warning text-dark shadow-sm">
            <h5>Unregistered</h5>
            <h3 class="mb-0">{{ $unregisteredCount }}</h3>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card p-3 bg-success text-dark shadow-sm">
            <h5>Payment Success</h5>
            <h3 class="mb-0">{{ $PaymentSuccess }}</h3>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card p-3 bg-warning text-white shadow-sm">
            <h5>Overdue</h5>
            <h3 class="mb-0">{{ $PaymentOverdue }}</h3>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card p-3 bg-info text-white shadow-sm">
            <h5>Pending</h5>
            <h3 class="mb-0">{{ $PaymentPending }}</h3>
        </div>
    </div>    
</div>

<!-- Filters Section -->
<!-- Filters & Export Section -->
<div class="card shadow-sm mb-4">
    <div class="card-body">        
        <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Degree</label>
                <input type="text" name="degree" class="form-control" value="{{ request('degree') }}" placeholder="e.g. B.Tech">
            </div>
            <div class="col-md-3">
                <label class="form-label">Branch</label>
                <input type="text" name="branch" class="form-control" value="{{ request('branch') }}" placeholder="e.g. Computer Science">
            </div>
            <div class="col-md-2">
                <label class="form-label">Payment Status</label>
                <select name="payment_status" class="form-select">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="overdue" {{ request('payment_status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                    <option value="completed" {{ request('payment_status') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Registration Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="registered" {{ request('status') == 'registered' ? 'selected' : '' }}>Registered (Paid)</option>
                    <option value="unregistered" {{ request('status') == 'unregistered' ? 'selected' : '' }}>Unregistered</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-dark w-100 me-2"><i class="fas fa-filter"></i> Filter</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary me-2">Reset</a>
                
                <!-- Export Button (Passes current query parameters) -->
                <a href="{{ route('admin.students.export', request()->all()) }}" class="btn btn-success" title="Export Filtered Data"><i class="fas fa-file-excel"></i></a>
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card shadow">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Roll No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Degree / Branch</th>
                        <th>Overdue</th>
                        <th>Payment Status</th>
                        <th>Payment Details</th>
                        <th>Register</th>
                        @if(auth()->user()->hasRole('Admin'))
                            <th class="text-end">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $student->roll_no }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone }}</td>
                            <td>{{ $student->degree }} / {{ $student->branch }}</td>
                            <td>{{ $student->overdue }}</td>
                            <td>
                                @php
                                    $currentStatus = $student->payment_status ?? ($student->is_registered ? 'completed' : 'pending');
                                @endphp

                                @role('Accounts')
                                    <div class="d-flex align-items-center gap-2">
                                        <select
                                            class="form-select form-select-sm payment-status-select"
                                            data-student-id="{{ $student->id }}"
                                            data-url="{{ route('admin.students.payment-status.update', $student->id) }}"
                                            aria-label="Payment Status"
                                            style="min-width: 140px;"
                                        >
                                            <option value="pending" {{ $currentStatus === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="overdue" {{ $currentStatus === 'overdue' ? 'selected' : '' }}>Overdue</option>
                                            <option value="completed" {{ $currentStatus === 'completed' ? 'selected' : '' }}>Completed</option>
                                        </select>
                                        <span class="status-feedback small text-muted"></span>
                                    </div>
                                @else
                                    @php
                                        $badgeClass = match ($currentStatus) {
                                            'completed' => 'bg-success text-white',
                                            'overdue' => 'bg-danger text-white',
                                            default => 'bg-warning text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }} text-uppercase px-2 py-1">
                                        {{ $currentStatus }}
                                    </span>
                                @endrole
                            </td>
                            <td>
                                @php($payment = $student->latestPayment)
                                @if($payment)
                                    <div><strong>Ammount:</strong> {{ $payment->amount }}</div>
                                    <div><strong>PayU ID:</strong> {{ $payment->gateway_reference_id ?? 'N/A' }}</div>
                                    <div><strong>Ref / UTR:</strong> {{ $payment->bank_ref_num ?? 'N/A' }}</div>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($student->is_registered)
                                    <span class="badge bg-success">Registered</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            @if(auth()->user()->hasRole('Admin'))
                                <td class="text-end">
                                    <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">No students found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">
        {{ $students->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Add Student Modal -->
@if(auth()->user()->hasRole('Admin'))
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.students.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Roll Number</label>
                        <input type="text" name="roll_no" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Degree</label>
                        <input type="text" name="degree" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Branch</label>
                        <input type="text" name="branch" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Passing Year</label>
                        <input type="text" name="passing_year" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save Student</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@once
@push('scripts')
<script>
document.addEventListener('change', async function (event) {
    const select = event.target.closest('.payment-status-select');
    if (!select) return;

    const url = select.dataset.url;
    const newStatus = select.value;
    const previousStatus = select.dataset.previousValue || newStatus;
    const container = select.closest('div');
    const feedback = container ? container.querySelector('.status-feedback') : null;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    if (!csrfToken) {
        console.error('CSRF token meta tag not found.');
        return;
    }

    select.disabled = true;
    if (feedback) {
        feedback.className = 'status-feedback small text-muted';
        feedback.textContent = 'Saving...';
    }

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ payment_status: newStatus })
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Status update failed');
        }

        const savedStatus = data.payment_status || newStatus;
        select.value = savedStatus;
        select.dataset.previousValue = savedStatus;

        if (feedback) {
            feedback.className = 'status-feedback small text-success fw-semibold';
            feedback.textContent = 'Saved';
            setTimeout(() => {
                if (feedback.textContent === 'Saved') {
                    feedback.textContent = '';
                }
            }, 2000);
        }
    } catch (error) {
        select.value = previousStatus;

        if (feedback) {
            feedback.className = 'status-feedback small text-danger fw-semibold';
            feedback.textContent = 'Failed';
        }

        alert(error.message || 'Payment status update nahi ho paya. Kripya dubara try karein.');
    } finally {
        select.disabled = false;
    }
});

document.addEventListener('focusin', function (event) {
    const select = event.target.closest('.payment-status-select');
    if (select && !select.dataset.previousValue) {
        select.dataset.previousValue = select.value;
    }
});
</script>
@endpush
@endonce

@endsection