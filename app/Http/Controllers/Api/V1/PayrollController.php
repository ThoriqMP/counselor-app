<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AssessmentTicket;
use App\Models\Escalation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    public function reports(Request $request)
    {
        $data = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $month = $data['month'] ?? Carbon::now()->format('Y-m');

        $assessmentFees = AssessmentTicket::query()
            ->select([
                'counselor_id',
                DB::raw('SUM(instruments.price * 0.3) as assessment_fee'),
                DB::raw('COUNT(assessment_tickets.id) as assessment_count'),
            ])
            ->join('instruments', 'instruments.id', '=', 'assessment_tickets.instrument_id')
            ->where('assessment_tickets.status', 'completed')
            ->whereNotNull('assessment_tickets.completed_at')
            ->whereRaw("strftime('%Y-%m', assessment_tickets.completed_at) = ?", [$month])
            ->groupBy('counselor_id')
            ->get();

        $referralFees = Escalation::query()
            ->select([
                'escalations.created_by as counselor_id',
                DB::raw('SUM(instruments.price * 0.3) as referral_fee'),
                DB::raw('COUNT(escalations.id) as referral_count'),
            ])
            ->leftJoin('assessment_registrations', 'assessment_registrations.id', '=', 'escalations.registration_id')
            ->leftJoin('assessment_tickets', 'assessment_tickets.id', '=', 'escalations.ticket_id')
            ->join('instruments', function ($join) {
                $join->on('instruments.id', '=', 'assessment_registrations.instrument_id')
                    ->orOn('instruments.id', '=', 'assessment_tickets.instrument_id');
            })
            ->whereRaw("strftime('%Y-%m', escalations.created_at) = ?", [$month])
            ->groupBy('escalations.created_by')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => [
                'month' => $month,
                'assessment' => $assessmentFees,
                'referral' => $referralFees,
            ],
        ]);
    }

    public function markPaid(Request $request, $id)
    {
        return response()->json([
            'status' => false,
            'message' => 'Not implemented.',
            'data' => null,
        ], 501);
    }

    public function myReports(Request $request)
    {
        $data = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $month = $data['month'] ?? Carbon::now()->format('Y-m');

        $assessmentFee = AssessmentTicket::query()
            ->join('instruments', 'instruments.id', '=', 'assessment_tickets.instrument_id')
            ->where('assessment_tickets.counselor_id', Auth::id())
            ->where('assessment_tickets.status', 'completed')
            ->whereNotNull('assessment_tickets.completed_at')
            ->whereRaw("strftime('%Y-%m', assessment_tickets.completed_at) = ?", [$month])
            ->sum(DB::raw('instruments.price * 0.3'));

        $referralFee = Escalation::query()
            ->leftJoin('assessment_registrations', 'assessment_registrations.id', '=', 'escalations.registration_id')
            ->leftJoin('assessment_tickets', 'assessment_tickets.id', '=', 'escalations.ticket_id')
            ->join('instruments', function ($join) {
                $join->on('instruments.id', '=', 'assessment_registrations.instrument_id')
                    ->orOn('instruments.id', '=', 'assessment_tickets.instrument_id');
            })
            ->where('escalations.created_by', Auth::id())
            ->whereRaw("strftime('%Y-%m', escalations.created_at) = ?", [$month])
            ->sum(DB::raw('instruments.price * 0.3'));

        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => [
                'month' => $month,
                'assessment_fee' => (float) $assessmentFee,
                'referral_fee' => (float) $referralFee,
                'total_fee' => (float) $assessmentFee + (float) $referralFee,
            ],
        ]);
    }
}
