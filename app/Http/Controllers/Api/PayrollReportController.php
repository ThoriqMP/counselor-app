<?php

namespace App\Http\Controllers\Api;

use App\Models\AssessmentTicket;
use App\Models\Escalation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PayrollReportController extends ApiController
{
    public function monthlyReport(Request $request)
    {
        $data = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $month = $data['month'] ?? Carbon::now()->format('Y-m');
        $user = Auth::user();

        $ticketQuery = AssessmentTicket::query()
            ->select([
                'counselor_id',
                DB::raw('SUM(instruments.price * 0.3) as assessment_fee'),
                DB::raw('COUNT(assessment_tickets.id) as assessment_count'),
            ])
            ->join('instruments', 'instruments.id', '=', 'assessment_tickets.instrument_id')
            ->where('assessment_tickets.status', 'completed')
            ->whereNotNull('assessment_tickets.completed_at')
            ->whereRaw("strftime('%Y-%m', assessment_tickets.completed_at) = ?", [$month])
            ->groupBy('counselor_id');

        if ($user->role === 'counselor') {
            $ticketQuery->where('assessment_tickets.counselor_id', $user->id);
        }

        $assessmentFees = $ticketQuery->get()->keyBy('counselor_id');

        $escalationQuery = Escalation::query()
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
            ->groupBy('escalations.created_by');

        if ($user->role === 'counselor') {
            $escalationQuery->where('escalations.created_by', $user->id);
        }

        $referralFees = $escalationQuery->get()->keyBy('counselor_id');

        $counselorIds = $assessmentFees->keys()->merge($referralFees->keys())->unique()->values();
        if ($user->role === 'counselor' && $counselorIds->isEmpty()) {
            $counselorIds = collect([$user->id]);
        }

        $rows = [];
        foreach ($counselorIds as $counselorId) {
            $assess = $assessmentFees->get($counselorId);
            $ref = $referralFees->get($counselorId);

            $assessmentFee = (float) ($assess?->assessment_fee ?? 0);
            $referralFee = (float) ($ref?->referral_fee ?? 0);
            $total = $assessmentFee + $referralFee;

            $rows[] = [
                'counselor_id' => $counselorId,
                'month' => $month,
                'assessment' => [
                    'count' => (int) ($assess?->assessment_count ?? 0),
                    'fee' => $assessmentFee,
                ],
                'referral' => [
                    'count' => (int) ($ref?->referral_count ?? 0),
                    'fee' => $referralFee,
                ],
                'total_fee' => $total,
            ];
        }

        return $this->ok([
            'month' => $month,
            'items' => $rows,
        ], 'OK');
    }
}
