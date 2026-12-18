@php
    $context = $context ?? 'patient';
    $todayDow = now()->dayOfWeek;
    $todayDateStr = now()->toDateString();
@endphp

<section class="panel" style="margin-top: 1.5rem;" aria-labelledby="doctorScheduleHeading">
    <div class="panel-header">
        <div>
            <h2 class="panel-title" id="doctorScheduleHeading">Clinic Doctors &amp; Weekly Duty Schedule</h2>
            <p class="panel-subtitle">
                @if($context === 'staff')
                    Reference active doctor clinic hours, today's roster status, and upcoming leave blocks before scheduling or triaging patients.
                @else
                    Check each doctor's weekly duty hours and upcoming leave dates before booking your appointment.
                @endif
            </p>
        </div>

        @if($context === 'staff')
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                @if(auth()->user()?->isAdmin())
                    <a href="{{ route('admin.doctor-availability.index') }}" class="btn btn-outline btn-sm">Manage Availability</a>
                @endif
                <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm">+ Schedule Visit</a>
            </div>
        @endif
    </div>

    @if($doctors->isEmpty())
        <div class="empty-state">
            <p>No active clinic doctors are configured yet.</p>
        </div>
    @else
        <div class="doctor-schedule-grid">
            @foreach($doctors as $doc)
                @php
                    $schedulesByDay = $doc->schedules->keyBy('day_of_week');
                    $todaySched = $schedulesByDay->get($todayDow);
                    $todayFullBlock = $doc->unavailabilities->first(function ($b) use ($todayDateStr) {
                        return $b->unavailable_date && $b->unavailable_date->toDateString() === $todayDateStr && $b->isFullDay();
                    });
                    $isOnDutyToday = ! $todayFullBlock && $todaySched && $todaySched->is_available;
                @endphp

                <article class="doctor-schedule-card">
                    <div class="doctor-schedule-card-head">
                        <div>
                            <div class="inline-badges" style="margin-bottom: 0.3rem;">
                                <span class="badge badge-teal">{{ $doc->specialty }}</span>
                                <span class="badge badge-slate">{{ $doc->slot_duration_minutes ?? 30 }}-min slots</span>
                                @if($todayFullBlock)
                                    <span class="badge badge-urgent">On Leave Today</span>
                                @elseif($isOnDutyToday)
                                    <span class="badge badge-approved">On Duty Today · {{ $todaySched->formatted_range }}</span>
                                @else
                                    <span class="badge badge-slate">Off Duty Today</span>
                                @endif
                            </div>
                            <h3 class="doctor-schedule-name">{{ $doc->name }}</h3>
                            @if($doc->bio)
                                <p class="doctor-schedule-bio">{{ $doc->bio }}</p>
                            @endif
                        </div>

                        <div class="doctor-schedule-actions">
                            @if($context === 'patient')
                                <button
                                    type="button"
                                    class="btn btn-outline btn-sm"
                                    data-select-doctor="{{ $doc->id }}"
                                >
                                    Select Doctor to Book
                                </button>
                            @else
                                <span class="text-xs text-muted">
                                    Today's Bookings: <strong>{{ $doc->today_appointments_count ?? 0 }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="schedule-days-strip" role="list" aria-label="Weekly hours for {{ $doc->name }}">
                        @foreach($daysOfWeek as $dayNum => $dayLabel)
                            @php
                                $sched = $schedulesByDay->get($dayNum);
                                $isAvailable = $sched && $sched->is_available;
                                $isTodayCol = ((int) $dayNum === (int) $todayDow);
                            @endphp
                            <div class="schedule-day-cell {{ $isAvailable ? 'is-duty' : 'is-off' }} {{ $isTodayCol ? 'is-today' : '' }}" role="listitem">
                                <span class="schedule-day-name">
                                    {{ substr($dayLabel, 0, 3) }}@if($isTodayCol) <small>(Today)</small>@endif
                                </span>
                                <span class="schedule-day-hours">
                                    {{ $isAvailable ? $sched->formatted_range : 'Day Off' }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    @if($doc->unavailabilities->isNotEmpty())
                        <div class="unavail-notice-box">
                            <span class="unavail-notice-title">Upcoming Blocked / Leave Dates:</span>
                            <div class="unavail-notice-list">
                                @foreach($doc->unavailabilities->take(3) as $block)
                                    <span class="unavail-pill">
                                        <strong>{{ $block->unavailable_date?->format('M d, Y') }}</strong> · {{ $block->formatted_window }}@if($block->reason) ({{ $block->reason }})@endif
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</section>
