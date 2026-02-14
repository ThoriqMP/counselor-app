<?php

namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Models\AssessmentTicket;
use App\Models\Escalation;
use App\Models\PayrollRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', Carbon::now()->format('Y-m'));
        $assessments = AssessmentTicket::query()
            ->with('instrument')
            ->where('counselor_id', Auth::id())
            ->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->whereRaw("DATE_FORMAT(completed_at, '%Y-%m') = ?", [$month])
            ->get();
        $assessmentTotal = 0;
        foreach ($assessments as $r) {
            $assessmentTotal += ($r->instrument?->price ?? 0) * 0.3;
        }
        $escalations = Escalation::where('created_by', Auth::id())
            ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$month])->get();
        $escalationTotal = 0;
        foreach ($escalations as $e) {
            $escalationTotal += 0;
        }
        $total = $assessmentTotal + $escalationTotal;
        
        // Find existing or create new, but don't overwrite status if exists
        $record = PayrollRecord::firstOrCreate(
            ['counselor_id' => Auth::id(), 'month_year' => $month],
            ['assessment_fee' => $assessmentTotal, 'escalation_fee' => $escalationTotal, 'total_amount' => $total, 'status' => 'pending']
        );
        
        // Only update amounts if not paid/requested (or just update amounts regardless? 
        // Usually once requested, amounts shouldn't change, but for MVP let's allow updates until paid)
        if ($record->status === 'pending') {
             $record->update([
                'assessment_fee' => $assessmentTotal, 
                'escalation_fee' => $escalationTotal, 
                'total_amount' => $total
             ]);
        }

        return view('counselor.payroll.index', compact('record'));
    }

    public function requestTransfer(Request $request)
    {
        $request->validate([
            'payroll_id' => 'required|exists:payroll_records,id'
        ]);

        $record = PayrollRecord::where('id', $request->payroll_id)
            ->where('counselor_id', Auth::id())
            ->firstOrFail();

        if ($record->status !== 'pending' && $record->status !== 'rejected') {
            return back()->with('error', 'Pengajuan tidak dapat dilakukan untuk status saat ini.');
        }

        if ($record->total_amount <= 0) {
             return back()->with('error', 'Tidak ada nominal yang dapat diajukan.');
        }

        $record->update([
            'status' => 'requested'
        ]);

        return back()->with('success', 'Pengajuan transfer gaji berhasil dikirim ke Admin.');
    }
}
