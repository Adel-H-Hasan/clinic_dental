<x-workspace title="{{ __('Clinic overview') }}"
    subtitle="{{ __('A clear operational view of your clinic activity.') }}">
    <div class="stats-grid four"><x-stat label="{{ __('Patients') }}" :value="$patientsCount" icon="people" /><x-stat
            label="{{ __('Doctors') }}" :value="$doctorsCount" icon="user" /><x-stat label="{{ __('Appointments') }}"
            :value="$appointmentsCount" /><x-stat label="{{ __('Specialities') }}" :value="$specialitiesCount"
            icon="spark" /></div>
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
            <h2>{{ __('Recent appointments') }}</h2>
            <div class="workspace-table" tabindex="0" role="region" aria-label="{{ __('Recent appointments') }}">
                <table>
                    <thead>
                        <tr>
                            <th>{{ __('Reference') }}</th>
                            <th>{{ __('Patient') }}</th>
                            <th>{{ __('Date') }}</th>
                            <th>{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>@forelse($recentAppointments as $appointment)
                        <tr>
                            <td>#{{ $appointment->id }}</td>
                            <td>{{ $appointment->user?->name ?? __('Account unavailable') }}</td>
                            <td>{{ $appointment->scheduled_at?->locale(app()->getLocale())->translatedFormat('d M Y · H:i') ?? __('Not scheduled') }}
                            </td>
                            <td><x-badge :status="$appointment->status" /></td>
                    </tr>@empty<tr>
                            <td colspan="4">{{ __('No appointments yet.') }}</td>
                        </tr>@endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <section class="panel">
            <div class="section-heading">
                <h2>{{ __('Appointments by speciality') }}</h2>
            </div>
            <x-chart type="donut" :labels="$specialityChart['labels']" :values="$specialityChart['values']"
                :title="__('Appointments by speciality')" :category="__('Speciality')" />
            <h2>{{ __('Quick management') }}</h2>
            <div class="quick-links"><a href="{{ route('admin.users.index') }}">{{ __('Manage accounts') }}</a><a
                    href="{{ route('admin.doctors.index') }}">{{ __('Manage dentists') }}</a><a
                    href="{{ route('admin.specialities.index') }}">{{ __('Manage specialities') }}</a><a
                    href="{{ route('admin.types.workspace') }}">{{ __('Appointment types') }}</a></div>
        </section>
    </div>
    <section class="panel">
        <h2>{{ __('Recently registered users') }}</h2>
        <div class="workspace-table" tabindex="0" role="region" aria-label="{{ __('Recent accounts') }}">
            <table>
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Email') }}</th>
                        <th>{{ __('Role') }}</th>
                        <th>{{ __('Registered') }}</th>
                    </tr>
                </thead>
                <tbody>@forelse($recentUsers as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ __($user->role) }}</td>
                        <td>{{ $user->created_at?->locale(app()->getLocale())->translatedFormat('d M Y') ?? __('Unknown') }}</td>
                </tr>@empty<tr>
                        <td colspan="4">{{ __('No users found.') }}</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-workspace>