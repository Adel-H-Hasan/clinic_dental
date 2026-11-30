<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Specialities;
use App\Models\Appointments;
use App\Models\User;
use App\Support\AppointmentCharts;


class DashboardController extends Controller
{
    public function index(){
        $specialitiesCount=Specialities::count();
        $appointmentsCount=Appointments::count();
        $doctorsCount=User::where('role','doctor')->count();
        $patientsCount=User::where('role','patient')->count();
        $recentAppointments=Appointments::with('user')->latest()->take(5)->get();
        $recentUsers=User::latest()->take(5)->get();
        $recentPatients=User::where('role','patient')->latest()->take(5)->get();
       

        $appointmentsByStatus=Appointments::select('status')
        ->selectRaw('COUNT(*) as total')
        ->groupBy('status')
        ->get();

        $upcomingAppointments = Appointments::where('scheduled_at', '>', now())
          ->whereIn('status', ['pending', 'confirmed'])
          ->orderBy('scheduled_at', 'asc')
          ->take(5)
          ->get();

        // Chart data
        $statusChart = AppointmentCharts::byStatus($appointmentsByStatus->pluck('total', 'status'));
        $monthlyChart = AppointmentCharts::monthly(
            Appointments::where('scheduled_at', '>=', now()->startOfMonth()->subMonths(5))->pluck('scheduled_at')
        );

        // Appointments per speciality: appointment -> doctor service -> doctor -> speciality
        $specialityChart = AppointmentCharts::share(
            Appointments::query()
                ->join('doctor_appointment_types', 'doctor_appointment_types.id', '=', 'appointments.doctor_appointment_type_id')
                ->join('doctor_profiles', 'doctor_profiles.id', '=', 'doctor_appointment_types.doctor_profile_id')
                ->join('specialities', 'specialities.id', '=', 'doctor_profiles.speciality_id')
                ->groupBy('specialities.id', 'specialities.name')
                ->selectRaw('specialities.name as name, COUNT(*) as total')
                ->pluck('total', 'name')
        );

        return view('admin.dashboard',compact
        ('specialitiesCount',
          'appointmentsCount',
          'doctorsCount',
          'patientsCount',
          'recentAppointments',
          'appointmentsByStatus',
          'recentUsers',
          'recentPatients',
          'upcomingAppointments',
          'statusChart',
          'monthlyChart',
          'specialityChart'

        ));

        

    }
}
