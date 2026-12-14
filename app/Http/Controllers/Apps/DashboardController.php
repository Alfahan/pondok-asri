<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Fund;
use App\Models\Invoice;
use App\Models\News;
use App\Models\Payment;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $month = now()->month;
        $year = now()->year;

        // ringkasan kas per dana
        $funds = Fund::query()
            ->get()
            ->map(function (Fund $fund) use ($month, $year) {
                return [
                    "id" => $fund->id,
                    "code" => $fund->code,
                    "name" => $fund->name,
                    "opening_balance" => (int) $fund->opening_balance,
                    "in_month" => (int) $fund
                        ->cashTransactions()
                        ->where("type", "in")
                        ->whereMonth("transaction_date", $month)
                        ->whereYear("transaction_date", $year)
                        ->sum("amount"),
                    "out_month" => (int) $fund
                        ->cashTransactions()
                        ->where("type", "out")
                        ->whereMonth("transaction_date", $month)
                        ->whereYear("transaction_date", $year)
                        ->sum("amount"),
                    "balance" => $fund->balance,
                ];
            })
            ->values();

        $summary = [
            "total_units" => Unit::count(),
            "occupied_units" => Unit::whereIn("status_huni", ["dihuni", "sewa"])->count(),
            'total_warga' => User::role('warga')->count(),
            "unpaid_invoices" => Invoice::where("status", "!=", "paid")->count(),
            "unpaid_amount" => (int) Invoice::where("status", "!=", "paid")->sum("amount"),
            "pending_payments" => Payment::where("status", "pending")->count(),
            "open_complaints" => Complaint::where("status", "pending")->count(),
        ];

        $news = News::where("status", "published")
            ->latest("published_at")
            ->take(3)
            ->get(["id", "title", "slug", "published_at"]);

        $data = [
            "summary" => $summary,
            "funds" => $funds,
            "news" => $news,
            "isPengurus" => $user->isPengurus(),
        ];

        if ($user->isPengurus()) {
            $data["recent_complaints"] = Complaint::with("unit:id,blok,nomor")
                ->latest()
                ->take(5)
                ->get(["id", "ticket_number", "unit_id", "title", "status", "created_at"]);

            $data["recent_payments"] = Payment::with("unit:id,blok,nomor")
                ->latest()
                ->take(5)
                ->get(["id", "unit_id", "fund_id", "total", "status", "created_at"]);
        } else {
            $data["my_invoices"] = Invoice::with("duesType:id,name")
                ->where("unit_id", $user->unit_id)
                ->where("status", "!=", "paid")
                ->orderBy("period")
                ->get();

            $data["my_payments"] = Payment::where("unit_id", $user->unit_id)
                ->latest()
                ->take(5)
                ->get(["id", "total", "method", "status", "created_at"]);
        }

        return Inertia::render("Apps/Dashboard/Index", $data);
    }
}
