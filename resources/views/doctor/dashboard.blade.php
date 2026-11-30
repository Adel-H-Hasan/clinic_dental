<<<<<<< HEAD
<x-workspace :title="__('Welcome, Dr. :name', ['name' => $doctor->user->name])"
    subtitle="{{ __('Your appointments, schedule and patient visits.') }}">
    <div class="stats-grid"><x-stat label="{{ __('Appointments today') }}" :value="$todayAppointments"
            hint="{{ __('Your daily schedule') }}" /><x-stat label="{{ __('Patients to date') }}"
            :value="$totalPatients" hint="{{ __('Across your visits') }}" icon="people" /><x-stat
            label="{{ __('Pending requests') }}" :value="$pendingAppointments"
            hint="{{ __('Awaiting confirmation') }}" /></div>
    <div class="dashboard-grid">
        <section class="panel">
            <div class="section-heading">
                <h2>{{ __('Appointments over time') }}</h2><span class="muted">{{ __('Last 6 months') }}</span>
            </div>
            <x-chart type="column" :labels="$monthlyChart['labels']" :values="$monthlyChart['values']"
                :title="__('Appointments over time')" :category="__('Month')" />
        </section>
        <section class="panel">
            <div class="section-heading">
                <h2>{{ __('Appointments by status') }}</h2>
            </div>
            <x-chart type="bar" :labels="$statusChart['labels']" :values="$statusChart['values']"
                :title="__('Appointments by status')" :category="__('Status')" />
        </section>
    </div>
    <div class="dashboard-grid">
        <section class="panel">
            <div class="section-heading">
                <h2>{{ __('Upcoming visits') }}</h2><a href="{{ route('doctor.workspace') }}">{{ __('View all') }}</a>
            </div>
            <div class="workspace-table" tabindex="0" role="region" aria-label="{{ __('Upcoming appointments') }}">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('Time') }}</th>
                            <th>{{ __('Patient') }}</th>
                            <th>{{ __('Service') }}</th>
                            <th>{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>@forelse($upcomingAppointments as $appointment)
                        <tr>
                            <td>{{ $appointment->scheduled_at->locale(app()->getLocale())->translatedFormat('d M · H:i') }}
                            </td>
                            <td><a
                                    href="{{ route('doctor.appointments.medical-notes.index', $appointment->id) }}">{{ $appointment->user->name }}</a>
                            </td>
                            <td>{{ $appointment->doctor_appointment_type->appointment_type->name }}</td>
                            <td><x-badge :status="$appointment->status" /></td>
                    </tr>@empty<tr>
                            <td colspan="4">{{ __('No upcoming confirmed visits.') }}</td>
                        </tr>@endforelse
                    </tbody>
                </table>
            </div>
            {{ $upcomingAppointments->links() }}
        </section>
        <section class="panel">
            <h2>{{ __('Next patient') }}</h2>@if($nextAppointment)
                <div class="provider"><span class="avatar">{{ mb_substr($nextAppointment->user->name, 0, 1) }}</span>
                    <div>
                        <h3>{{ $nextAppointment->user->name }}</h3>
                        <p>{{ $nextAppointment->scheduled_at->locale(app()->getLocale())->translatedFormat('d M · H:i') }}
                        </p>
                    </div>
                </div><a class="button"
            href="{{ route('doctor.appointments.medical-notes.index', $nextAppointment->id) }}">{{ __('Open visit') }}</a>@else
                <p class="muted">{{ __('Your next confirmed visit will appear here.') }}</p>@endif<div class="quick-links">
                <a href="{{ route('doctor.schedules.index') }}">{{ __('Manage my schedule') }}</a><a
                    href="{{ route('doctor.workspace') }}">{{ __('Review appointment requests') }}</a><a
                    href="{{ route('doctor.services.index') }}">{{ __('Manage services') }}</a></div>
        </section>
    </div>
</x-workspace>
=======
<x-workspace :title="__('Welcome, Dr. :name', ['name'=>$doctor->user->name])" subtitle="{{ __('Your appointments, schedule and patient visits.') }}">
@if ($reportDemoAppointment)
    <div class="panel">
        <a class="button" href="{{ route('doctor.appointments.medical-notes.index', $reportDemoAppointment->id) }}#saved-notes">
            {{ __('Try an AI report') }}
        </a>
    </div>
@endif
<div class="stats-grid"><x-stat label="{{ __('Appointments today') }}" :value="$todayAppointments" hint="{{ __('Your daily schedule') }}"/><x-stat label="{{ __('Patients to date') }}" :value="$totalPatients" hint="{{ __('Across your visits') }}" icon="people"/><x-stat label="{{ __('Pending requests') }}" :value="$pendingAppointments" hint="{{ __('Awaiting confirmation') }}"/></div>
<div class="dashboard-grid"><section class="panel"><div class="section-heading"><h2>{{ __('Upcoming visits') }}</h2><a href="{{ route('doctor.workspace') }}">{{ __('View all') }}</a></div><div class="workspace-table" tabindex="0" role="region" aria-label="{{ __('Upcoming appointments') }}"><table><thead><tr><th>{{ __('Time') }}</th><th>{{ __('Patient') }}</th><th>{{ __('Service') }}</th><th>{{ __('Status') }}</th></tr></thead><tbody>@forelse($upcomingAppointments->sortBy('scheduled_at') as $appointment)<tr><td>{{ $appointment->scheduled_at->locale(app()->getLocale())->translatedFormat('d M · H:i') }}</td><td><a href="{{ route('doctor.appointments.medical-notes.index',$appointment->id) }}">{{ $appointment->user->name }}</a></td><td>{{ $appointment->doctor_appointment_type->appointment_type->name }}</td><td><x-badge :status="$appointment->status"/></td></tr>@empty<tr><td colspan="4">{{ __('No upcoming confirmed visits.') }}</td></tr>@endforelse</tbody></table></div></section>
<section class="panel"><h2>{{ __('Next patient') }}</h2>@if($nextAppointment)<div class="provider"><span class="avatar">{{ mb_substr($nextAppointment->user->name,0,1) }}</span><div><h3>{{ $nextAppointment->user->name }}</h3><p>{{ $nextAppointment->scheduled_at->locale(app()->getLocale())->translatedFormat('d M · H:i') }}</p></div></div><a class="button" href="{{ route('doctor.appointments.medical-notes.index',$nextAppointment->id) }}">{{ __('Open visit') }}</a>@else<p class="muted">{{ __('Your next confirmed visit will appear here.') }}</p>@endif<div class="quick-links"><a href="{{ route('doctor.schedules.index') }}">{{ __('Manage my schedule') }}</a><a href="{{ route('doctor.workspace') }}">{{ __('Review appointment requests') }}</a><a href="{{ route('doctor.services.index') }}">{{ __('Manage services') }}</a></div></section></div>
<section class="panel"><h2>{{ __('Appointments over time') }}</h2><div class="workspace-table"><table><thead><tr><th>{{ __('Month') }}</th><th>{{ __('Appointments') }}</th></tr></thead><tbody>@forelse($appointmentsPerMonth->sortKeys() as $month=>$count)<tr><td>{{ $month }}</td><td>{{ $count }}</td></tr>@empty<tr><td colspan="2">{{ __('Activity appears after your first appointment.') }}</td></tr>@endforelse</tbody></table></div></section></x-workspace>
>>>>>>> fc0c03b90520ff849776160374165a70f1a5e814
