<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DoctorProfile;
use App\Support\AppointmentCharts;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Appointments;



class DoctorDashboardController extends Controller
{
    public function index(Request $request)
    {
        
    
        $doctor=$request->user()->doctor_profile;


       $appointments = $doctor->doctor_appointment_types()
         ->with([
        'appointment_type',
        'appointments.user',
        ])
           ->get()
           ->flatMap(function ($type) {
        return $type->appointments;
         });

         $todayAppointments = $appointments->filter(function ($appointment) {
        return $appointment->scheduled_at->isToday();
        })->count();

        
          $totalAppointments = $appointments->count();
          $pendingAppointments = $appointments->where('status', 'pending')->count();
         
          $totalPatients = $appointments->pluck('patient_id')->unique()->count();

          $appointmentsPerMonth = $appointments
          ->groupBy(function ($appointment) {
        return $appointment->scheduled_at->format('Y-m');
          })
         ->map(function ($monthlyAppointments) {
        return $monthlyAppointments->count();
          });
        

  
 
           $upcomingAppointments=$appointments
           ->filter(function($appointment){
            return $appointment->scheduled_at->isFuture()
            && $appointment->status=='confirmed';

           })
           ->sortBy('scheduled_at')
           ->values();
           
           $perPage=5;
           $currentPage=LengthAwarePaginator::resolveCurrentPage();

           $upcomingAppointments=new LengthAwarePaginator(
            $upcomingAppointments
            ->forPage($currentPage,$perPage)
            ->values(),
            $upcomingAppointments->count(),
            $perPage,
            $currentPage,
            [
              'path' =>$request->url(),
              'query' =>$request->query(),
            ]
           );


           
            $nextAppointment = $upcomingAppointments
            ->sortBy('scheduled_at')
            ->first();

            // Chart data
            $monthlyChart = AppointmentCharts::monthly($appointments->pluck('scheduled_at'));
            $statusChart = AppointmentCharts::byStatus($appointments->countBy('status'));

        $reportDemoAppointment = null;
        if (app()->environment('local') && config('services.gemini.demo_review')
            && $request->user()->email === 'yazan@taqweem.test') {
            $reportDemoAppointment = $appointments->first(
                fn (Appointments $appointment) => $appointment->status === 'completed'
                    && $appointment->reason === Appointments::AI_REPORT_DEMO_REASON
                    && $appointment->user?->email === 'ahmad@taqweem.test'
            );
        }

        return view('doctor.dashboard', compact(
           'doctor',
           'appointments',
           'todayAppointments',
           'totalAppointments',
           'pendingAppointments',
           'totalPatients',
           'upcomingAppointments',
           'appointmentsPerMonth',
           'nextAppointment',
           'monthlyChart',
           'statusChart',
           'reportDemoAppointment'
            ));

     

    }
}
