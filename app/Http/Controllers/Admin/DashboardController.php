<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Models\Registration;
use App\Models\Payment;
use App\Models\Attendance;
use Carbon\Carbon;


class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalEvents = Event::count();
        $totalParticipants = User::where('role', 'Peserta')->count();
        $totalRegistrations = Registration::count();
        $totalAttendance = Attendance::where('attendance_status', 'Present')->count();
        $latestEvents = Event::with('category')
            ->latest()
            ->take(5)
            ->get();
        $totalRevenue = Payment::where('payment_status', 'Approved')->sum('amount');
        $popularEvents = Event::with('category')
            ->withCount('registrations')
            ->addSelect([
                'total_revenue' => function ($query) {
                    $query->from('registrations')
                        ->join('payments', 'payments.registration_id', '=', 'registrations.id')
                        ->whereColumn('registrations.event_id', 'events.id')
                        ->where('payments.payment_status', 'Approved')
                        ->selectRaw('COALESCE(SUM(payments.amount), 0)');
                }
            ])
            ->orderByDesc('total_revenue')
            ->take(5)
            ->get();

        $paymentSummary = [
            'approved' => Payment::where('payment_status', 'Approved')->count(),
            'pending' => Payment::where('payment_status', 'Pending')->count(),
            'rejected' => Payment::where('payment_status', 'Rejected')->count(),
        ];

        $revenueByCategory = Event::join('categories', 'categories.id', '=', 'events.category_id')
            ->join('registrations', 'registrations.event_id', '=', 'events.id')
            ->join('payments', 'payments.registration_id', '=', 'registrations.id')
            ->where('payments.payment_status', 'Approved')
            ->selectRaw('
                categories.name as category_name,
                COUNT(DISTINCT events.id) as total_events,
                SUM(payments.amount) as total_revenue
            ')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_revenue')
            ->get();

        $revenueLabels = $revenueByCategory->pluck('category_name')->values();
        $revenueData = $revenueByCategory->pluck('total_revenue')->map(fn($value) => (float) $value)->values();

        // Rata-rata pendapatan per event
        $averageRevenue = $totalEvents > 0
            ? $totalRevenue / $totalEvents
            : 0;

        // Event dengan pendapatan tertinggi
        $topRevenueEvent = $popularEvents->first();

        // Total event yang sudah terlaksana
        $completedEvents = Event::whereDate('event_date', '<', now()->toDateString())
            ->where('status', 'Published')
            ->count();

        // Data grafik berdasarkan bulan
        // Grafik 7 bulan terakhir
        $months = collect(range(6, 0))->map(function ($i) {
            return Carbon::now()->startOfMonth()->subMonths($i);
        });

        $monthNames = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        $labels = $months->map(fn($date) => $monthNames[$date->month])->toArray();

        $eventData = [];
        $registrationData = [];
        $participantData = [];
        $revenueMonthlyData = [];
        $attendanceData = [];

        foreach ($months as $date) {
            $eventData[] = Event::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $registrationData[] = Registration::whereYear('registered_at', $date->year)
                ->whereMonth('registered_at', $date->month)
                ->count();

            $participantData[] = User::where('role', 'Peserta')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();

            $revenueMonthlyData[] = Payment::where('payment_status', 'Approved')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount');

            $attendanceData[] = Attendance::where('attendance_status', 'Present')
                ->whereYear('checked_in_at', $date->year)
                ->whereMonth('checked_in_at', $date->month)
                ->count();
        }

        return view('admin.dashboard', compact(
            'totalEvents',
            'totalParticipants',
            'totalRegistrations',
            'totalRevenue',
            'eventData',
            'registrationData',
            'totalAttendance',
            'latestEvents',
            'popularEvents',
            'paymentSummary',
            'revenueByCategory',
            'revenueData',
            'revenueLabels',
            'averageRevenue',
            'topRevenueEvent',
            'completedEvents',
            'participantData',
            'revenueMonthlyData',
            'attendanceData',
            'labels'
        ));
    }
}
