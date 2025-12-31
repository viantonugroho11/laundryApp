<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
	/**
	 * Display the dashboard with metrics.
	 */
	public function index()
	{
		$now = Carbon::now();
		$startDate = $now->copy()->subDays(13)->startOfDay();
		$endDate = $now->copy()->endOfDay();

		$monthlyEarnings = Transaction::where('status', 'success')
			->whereYear('created_at', $now->year)
			->whereMonth('created_at', $now->month)
			->sum('amount');

		$annualEarnings = Transaction::where('status', 'success')
			->whereYear('created_at', $now->year)
			->sum('amount');

		$pendingCount = Order::where('status', '!=', 'success')->count();
		$dueTodayCount = Order::where('status', '!=', 'success')
			->whereDate('deadline', $now->toDateString())
			->count();
		$taskPercent = $pendingCount > 0 ? (int) round(($dueTodayCount / $pendingCount) * 100) : 0;

		// Earnings per day for last 14 days
		$rawDaily = Transaction::where('status', 'success')
			->whereBetween('created_at', [$startDate, $endDate])
			->selectRaw('DATE(created_at) as day_date, SUM(amount) as total_amount')
			->groupBy('day_date')
			->orderBy('day_date')
			->pluck('total_amount', 'day_date');

		$chartLabels = [];
		$chartData = [];
		for ($i = 0; $i < 14; $i++) {
			$day = $startDate->copy()->addDays($i);
			$key = $day->toDateString(); // Y-m-d to match SQL DATE()
			$chartLabels[] = $day->format('d M');
			$chartData[] = (float) ($rawDaily[$key] ?? 0);
		}

		return view('backend.dashboard', [
			'monthlyEarnings' => $monthlyEarnings,
			'annualEarnings' => $annualEarnings,
			'taskPercent' => $taskPercent,
			'pendingCount' => $pendingCount,
			'chartLabels' => $chartLabels,
			'chartData' => $chartData,
		]);
	}
}
