<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function initiatePayment(Request $request)
    {
        $studentId = session('student_id');
        if (!$studentId) {
            return redirect()->route('student.login');
        }

        $student = Student::findOrFail($studentId);

        if ($student->is_registered || $student->payment_status === 'paid') {
            return redirect()->route('student.dashboard')->with('error', 'You are already registered!');
        }

        if (!$student->profile_completed) {
            return redirect()->route('student.dashboard')->with('error', 'Please complete your profile before payment.');
        }

        $merchantKey = config('services.payu.key', env('PAYU_MERCHANT_KEY', ''));
        $merchantSalt = config('services.payu.salt', env('PAYU_MERCHANT_SALT', ''));
        $isTestMode = config('services.payu.mode', env('PAYU_MODE', 'test')) === 'test';

        $payuUrl = $isTestMode
            ? 'https://test.payu.in/_payment'
            : 'https://secure.payu.in/_payment';

        $convocationFee = 1000.00;
        $overdue = (float) ($student->overdue ?? 0);

        $amount = number_format(round($convocationFee + $overdue, 2), 2, '.', '');
        $txnid = 'TXN_' . uniqid();
        $productInfo = $overdue > 0
            ? 'Convocation Registration Fee + Overdue'
            : 'Convocation Registration Fee';

        $firstname = (string) $student->name;
        $email = (string) $student->email;
        $phone = (string) $student->phone;

        $surl = route('student.payment.success');
        $furl = route('student.payment.failure');

        $hashString = "{$merchantKey}|{$txnid}|{$amount}|{$productInfo}|{$firstname}|{$email}|||||||||||{$merchantSalt}";
        $hash = strtolower(hash('sha512', $hashString));

        // 1. Initiate hote hi pending payment row save karein
        Payment::updateOrCreate(
            ['transaction_id' => $txnid],
            [
                'student_id' => $student->id,
                'amount' => $amount,
                'status' => 'pending',
            ]
        );

        $student->update(['payment_status' => 'pending']);

        return view('student.payu-checkout', compact(
            'merchantKey',
            'txnid',
            'amount',
            'productInfo',
            'firstname',
            'email',
            'phone',
            'surl',
            'furl',
            'hash',
            'payuUrl',
            'convocationFee',
            'overdue'
        ));
    }

    public function paymentSuccess(Request $request)
    {
        if (!$this->isValidPayuHash($request)) {
            return redirect()->route('student.dashboard')->with('error', 'Payment verification failed.');
        }

        $status = $request->input('status');
        $txnid = $request->input('txnid');
        $amount = $request->input('amount');
        $email = $request->input('email');
        $mihpayid = $request->input('mihpayid'); // PayU reference ID
        $bankRefNum = $request->input('bank_ref_num'); // Bank / UTR ref (if returned)

        $student = Student::where('email', $email)->first();
        if (!$student) {
            return redirect()->route('student.login')->with('error', 'Student not found from payment response.');
        }

        if ($status === 'success') {
            Payment::updateOrCreate(
                ['transaction_id' => $txnid],
                [
                    'student_id' => $student->id,
                    'amount' => $amount,
                    'status' => 'success',
                    'gateway_reference_id' => $mihpayid,
                    'bank_ref_num' => $bankRefNum,
                    'gateway_response' => $request->all(),
                ]
            );

            $student->update([
                'is_registered' => true,
                'payment_status' => 'paid',
            ]);

            session(['student_id' => $student->id]);

            return redirect()->route('student.dashboard')
                ->with('success', 'Payment successful! You are now successfully registered for the Convocation.');
        }

        return redirect()->route('student.dashboard')->with('error', 'Payment failed or cancelled.');
    }

    public function paymentFailure(Request $request)
    {
        $email = $request->input('email');
        $student = Student::where('email', $email)->first();

        if ($student) {
            session(['student_id' => $student->id]);

            $txnid = $request->input('txnid') ?? ('TXN_FAIL_' . time());
            $existing = Payment::where('transaction_id', $txnid)->first();

            Payment::updateOrCreate(
                ['transaction_id' => $txnid],
                [
                    'student_id' => $student->id,
                    'amount' => $request->input('amount', $existing?->amount ?? 1000.00),
                    'status' => 'failed',
                    'gateway_reference_id' => $request->input('mihpayid'),
                    'bank_ref_num' => $request->input('bank_ref_num'),
                    'gateway_response' => $request->all(),
                ]
            );

            if ($student->payment_status !== 'paid') {
                $student->update(['payment_status' => 'failed']);
            }
        }

        return redirect()->route('student.dashboard')->with('error', 'Payment failed! Please try again.');
    }

    private function isValidPayuHash(Request $request): bool
    {
        $salt = config('services.payu.salt', env('PAYU_MERCHANT_SALT', ''));
        $key = config('services.payu.key', env('PAYU_MERCHANT_KEY', ''));
        $postedHash = strtolower((string) $request->input('hash', ''));

        if ($salt === '' || $key === '' || $postedHash === '') {
            return false;
        }

        // PayU reverse hash format:
        // salt|status||||||udf5|udf4|udf3|udf2|udf1|email|firstname|productinfo|amount|txnid|key
        $udf = [
            $request->input('udf5', ''),
            $request->input('udf4', ''),
            $request->input('udf3', ''),
            $request->input('udf2', ''),
            $request->input('udf1', ''),
        ];

        $reverseHashString = implode('|', [
            $salt,
            $request->input('status', ''),
            '', '', '', '', '',
            $udf[0], $udf[1], $udf[2], $udf[3], $udf[4],
            $request->input('email', ''),
            $request->input('firstname', ''),
            $request->input('productinfo', ''),
            $request->input('amount', ''),
            $request->input('txnid', ''),
            $key,
        ]);

        return hash_equals(strtolower(hash('sha512', $reverseHashString)), $postedHash);
    }
}