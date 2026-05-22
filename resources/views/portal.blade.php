@extends('layouts.userpanel')

@php
    $banksForWizard = $banksForWizard ?? [];
    $influencerAgreementText = $influencerAgreementText ?? '';
    $showInfluencerWizard = $showInfluencerWizard ?? false;
    $showInfluencerTypePanel = $showInfluencerTypePanel ?? false;
    $isMeetings = ($focus ?? null) === 'meetings';
    $taskSummary = $taskSummary ?? [
        'total' => 0,
        'open' => 0,
        'pending' => 0,
        'in_progress' => 0,
        'completed' => 0,
        'due_this_week' => 0,
    ];
    $taskCompletionChart = $taskCompletionChart ?? ['labels' => [], 'per_day' => [], 'cumulative' => [], 'days' => 21];
@endphp

@section('title', $isMeetings ? 'Meetings' : 'Dashboard')

@section('userpanel_content')
    <div class="userpanel-page up-dashboard">
        <header class="up-dash-head">
            <h1 class="up-dash-title">{{ $isMeetings ? 'Meetings' : 'Dashboard' }}</h1>
            <p class="up-dash-lead">
                {{ $isMeetings
                    ? 'Your schedule and client touchpoints at a glance.'
                    : 'Overview of your network, pipeline, and workload.' }}
            </p>
        </header>

        @if ($showInfluencerTypePanel)
            @include('partials.influencer-type-panel')
        @endif

        <section class="up-stat-grid" aria-label="Summary statistics">
            <article class="up-stat-card">
                <div class="up-stat-card-inner">
                    <div class="up-stat-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" width="22" height="22">
                            <path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path d="M9 11C11.2091 11 13 9.20914 13 7C13 4.79086 11.2091 3 9 3C6.79086 3 5 4.79086 5 7C5 9.20914 6.79086 11 9 11Z" stroke="currentColor" stroke-width="1.5" />
                            <path d="M23 21V19C22.9993 18.1137 22.7044 17.2528 22.1614 16.5523C21.6184 15.8519 20.8581 15.3516 20 15.13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path d="M16 3.13C16.8604 3.35031 17.623 3.85071 18.1676 4.55232C18.7122 5.25392 19.0078 6.11683 19.0078 7.005C19.0078 7.89318 18.7122 8.75608 18.1676 9.45769C17.623 10.1593 16.8604 10.6597 16 10.88" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div class="up-stat-body">
                        <p class="up-stat-label">Contacts</p>
                        <p class="up-stat-value">24</p>
                        <p class="up-stat-hint"><span class="up-stat-trend is-up">+12%</span> vs last month</p>
                    </div>
                </div>
            </article>

            <article class="up-stat-card">
                <div class="up-stat-card-inner">
                    <div class="up-stat-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" width="22" height="22">
                            <path d="M14 2H6C5.46957 2 4.96086 2.21071 4.58579 2.58579C4.21071 2.96086 4 3.46957 4 4V20C4 20.5304 4.21071 21.0391 4.58579 21.4142C4.96086 21.7893 5.46957 22 6 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V8L14 2Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                            <path d="M14 2V8H20" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                            <path d="M8 13H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path d="M8 17H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div class="up-stat-body">
                        <p class="up-stat-label">Proposals</p>
                        <p class="up-stat-value">8</p>
                        <p class="up-stat-hint"><span class="up-stat-trend is-neutral">3 pending</span> review</p>
                    </div>
                </div>
            </article>

            <article class="up-stat-card">
                <div class="up-stat-card-inner">
                    <div class="up-stat-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" width="22" height="22">
                            <path d="M12 2V22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            <path d="M17 5H9.5C8.57174 5 7.6815 5.36875 7.02513 6.02513C6.36875 6.6815 6 7.57174 6 8.5C6 9.42826 6.36875 10.3185 7.02513 10.9749C7.6815 11.6313 8.57174 12 9.5 12H14.5C15.4283 12 16.3185 12.3687 16.9749 13.0251C17.6313 13.6815 18 14.5717 18 15.5C18 16.4283 17.6313 17.3185 16.9749 17.9749C16.3185 18.6313 15.4283 19 14.5 19H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="up-stat-body">
                        <p class="up-stat-label">Earnings</p>
                        <p class="up-stat-value">LKR 124,500</p>
                        <p class="up-stat-hint"><span class="up-stat-trend is-up">+8%</span> this quarter</p>
                    </div>
                </div>
            </article>

            <article class="up-stat-card">
                <div class="up-stat-card-inner">
                    <div class="up-stat-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" width="22" height="22">
                            <path d="M9 11L12 14L22 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M21 12V19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="up-stat-body">
                        <p class="up-stat-label">Open tasks</p>
                        <p class="up-stat-value">{{ $isMeetings ? '—' : $taskSummary['open'] }}</p>
                        <p class="up-stat-hint">
                            @if ($isMeetings)
                                <span class="up-stat-trend is-neutral">See dashboard</span>
                            @else
                                <span class="up-stat-trend is-neutral">{{ $taskSummary['due_this_week'] }} due this week</span>
                            @endif
                        </p>
                    </div>
                </div>
            </article>
        </section>

        @if (! $isMeetings)
            <section class="up-task-summary-panel" aria-label="Task breakdown">
                <div class="up-task-summary-panel-head">
                    <h2 class="up-task-summary-title">Task summary</h2>
                    <a class="up-task-summary-link" href="{{ route('tasks.index') }}">View all tasks</a>
                </div>
                <ul class="up-task-summary-grid">
                    <li>
                        <span class="up-task-summary-label">Pending</span>
                        <span class="up-task-summary-num">{{ $taskSummary['pending'] }}</span>
                    </li>
                    <li>
                        <span class="up-task-summary-label">In progress</span>
                        <span class="up-task-summary-num">{{ $taskSummary['in_progress'] }}</span>
                    </li>
                    <li>
                        <span class="up-task-summary-label">Completed</span>
                        <span class="up-task-summary-num">{{ $taskSummary['completed'] }}</span>
                    </li>
                    <li>
                        <span class="up-task-summary-label">Total</span>
                        <span class="up-task-summary-num">{{ $taskSummary['total'] }}</span>
                    </li>
                </ul>
            </section>

            <section class="up-task-chart-panel" aria-label="Task completion timeline">
                <div class="up-task-chart-head">
                    <h2 class="up-task-chart-title">Task completions</h2>
                    <p class="up-task-chart-subtitle">Last {{ $taskCompletionChart['days'] }} days · bar = completed that day · line = cumulative in this window</p>
                </div>
                <div class="up-task-chart-wrap">
                    <canvas id="taskCompletionTimelineChart" role="img" aria-label="Chart of tasks completed over time"></canvas>
                </div>
            </section>
        @endif
    </div>

    @if (! $isMeetings)
        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
            <script>
                (function () {
                    var canvas = document.getElementById('taskCompletionTimelineChart');
                    if (!canvas || typeof Chart === 'undefined') return;

                    var labels = @json($taskCompletionChart['labels']);
                    var perDay = @json($taskCompletionChart['per_day']);
                    var cumulative = @json($taskCompletionChart['cumulative']);
                    var reduceMotion =
                        typeof window.matchMedia === 'function' &&
                        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                    var chartInst = null;

                    function palette() {
                        var light =
                            document.documentElement.getAttribute('data-theme') === 'light';
                        return {
                            light: light,
                            text: light ? '#374151' : '#d1d5db',
                            grid: light ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.08)',
                            bar: light ? 'rgba(184, 146, 46, 0.55)' : 'rgba(212, 175, 55, 0.42)',
                            barBorder: light ? '#9e7f1f' : 'rgba(248, 220, 130, 0.55)',
                            line: light ? '#8b6914' : '#f0d878',
                            lineFill: light ? 'rgba(184, 146, 46, 0.12)' : 'rgba(240, 216, 120, 0.08)'
                        };
                    }

                    function render() {
                        var c = palette();
                        if (chartInst) {
                            chartInst.destroy();
                            chartInst = null;
                        }
                        chartInst = new Chart(canvas.getContext('2d'), {
                            data: {
                                labels: labels,
                                datasets: [
                                    {
                                        type: 'bar',
                                        label: 'Completed that day',
                                        data: perDay,
                                        backgroundColor: c.bar,
                                        borderColor: c.barBorder,
                                        borderWidth: 1,
                                        borderRadius: 4,
                                        maxBarThickness: 22,
                                        yAxisID: 'y'
                                    },
                                    {
                                        type: 'line',
                                        label: 'Cumulative',
                                        data: cumulative,
                                        yAxisID: 'y1',
                                        borderColor: c.line,
                                        backgroundColor: c.lineFill,
                                        borderWidth: 2,
                                        fill: true,
                                        tension: 0.35,
                                        pointRadius: 2,
                                        pointHoverRadius: 4
                                    }
                                ]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: {
                                    mode: 'index',
                                    intersect: false
                                },
                                animation:
                                    reduceMotion === true
                                        ? false
                                        : {
                                              duration: 520
                                          },
                                plugins: {
                                    legend: {
                                        position: 'top',
                                        align: 'end',
                                        labels: {
                                            boxWidth: 12,
                                            color: c.text,
                                            font: { size: 11, weight: '500' }
                                        }
                                    },
                                    tooltip: {
                                        titleColor: c.light ? '#111' : '#f9fafb',
                                        bodyColor: c.light ? '#374151' : '#e5e7eb'
                                    }
                                },
                                scales: {
                                    x: {
                                        stacked: false,
                                        grid: {
                                            display: false
                                        },
                                        ticks: {
                                            color: c.text,
                                            font: { size: 10 },
                                            maxRotation: 45,
                                            minRotation: 0
                                        }
                                    },
                                    y: {
                                        type: 'linear',
                                        position: 'left',
                                        beginAtZero: true,
                                        ticks: {
                                            precision: 0,
                                            stepSize: 1,
                                            color: c.text
                                        },
                                        grid: {
                                            color: c.grid
                                        },
                                        title: {
                                            display: true,
                                            text: 'Per day',
                                            color: c.text,
                                            font: { size: 11 }
                                        }
                                    },
                                    y1: {
                                        type: 'linear',
                                        position: 'right',
                                        beginAtZero: true,
                                        grid: {
                                            drawOnChartArea: false
                                        },
                                        ticks: {
                                            precision: 0,
                                            color: c.text
                                        },
                                        title: {
                                            display: true,
                                            text: 'Cumulative',
                                            color: c.text,
                                            font: { size: 11 }
                                        }
                                    }
                                }
                            }
                        });
                    }

                    render();
                    window.addEventListener('mi-theme-changed', render);
                })();
            </script>
        @endpush
    @endif
@endsection

@section('portal_overlays')
    @if ($showInfluencerWizard)
        @include('partials.influencer-profile-wizard')
    @endif
@endsection

@section('help_tips')
    @if (($focus ?? null) === 'meetings')
        @include('partials.userpanel-help-meetings')
    @else
        @include('partials.userpanel-help-dashboard')
    @endif
@endsection
