@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('content')
@php
    $u = auth()->user();
    $quick = [
        ['Business Idea', 'admin.business-ideas.create', 'bi-lightbulb-fill'],
        ['Skill', 'admin.skills.create', 'bi-mortarboard-fill'],
        ['Opportunity', 'admin.opportunities.create', 'bi-rocket-takeoff-fill'],
        ['Article', 'admin.articles.create', 'bi-journal-text'],
        ['Photo', 'admin.photos.create', 'bi-images'],
        ['Video', 'admin.videos.create', 'bi-camera-video-fill'],
    ];
    $statusColor = ['published' => 'success', 'draft' => 'secondary'];
@endphp

<div class="dash-hero p-4 mb-4">
    <div class="d-flex align-items-center gap-3 flex-wrap">
        @if ($u->profile_image_key)
            <img src="{{ \App\Support\R2::url($u->profile_image_key) }}" alt="" class="rounded-circle border border-2 border-white" width="64" height="64" style="object-fit:cover">
        @else
            <div class="avatar-ph">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</div>
        @endif
        <div class="flex-grow-1">
            <div class="opacity-75 small">{{ now()->format('l, d F Y') }}</div>
            <h1 class="h3 fw-bold mb-0">{{ $greeting }}, {{ $u->name }}</h1>
            <div class="opacity-75">Here is what is happening on your website.</div>
        </div>
        <a href="{{ route('site.home') }}" target="_blank" class="btn btn-light"><i class="bi bi-box-arrow-up-right me-1"></i> View website</a>
    </div>
    <div class="d-flex flex-wrap gap-2 mt-4">
        @foreach ($quick as $q)
            <a href="{{ route($q[1]) }}" class="quick-chip"><i class="bi {{ $q[2] }}"></i> New {{ $q[0] }}</a>
        @endforeach
    </div>
</div>

<div class="row g-3 mb-3">
    @foreach ($cards as $c)
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ route('admin.' . $c['key'] . '.index') }}" class="card dash-stat h-100 text-decoration-none">
                <div class="card-body">
                    <div class="dash-icon bg-{{ $c['color'] }}-subtle text-{{ $c['color'] }}-emphasis mb-3"><i class="bi {{ $c['icon'] }}"></i></div>
                    <div class="text-muted small">{{ $c['label'] }}</div>
                    <div class="fs-2 fw-bold text-dark lh-1 my-1">{{ number_format($c['total']) }}</div>
                    <div class="small text-muted">{{ $c['note'] }}</div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    @foreach ($engage as $e)
        <div class="col-6 col-lg-3">
            <div class="card dash-card h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="dash-icon bg-{{ $e[3] }}-subtle text-{{ $e[3] }}-emphasis"><i class="bi {{ $e[2] }}"></i></div>
                <div>
                    <div class="fs-4 fw-bold lh-1">{{ number_format($e[1]) }}</div>
                    <div class="small text-muted">{{ $e[0] }}</div>
                </div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-xl-8">
        <div class="card dash-card h-100"><div class="card-body">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-graph-up-arrow text-success me-2"></i>Visitor activity, last 14 days</h2>
            <div style="height:280px"><canvas id="viewsChart" aria-label="Visitor activity chart" role="img"></canvas></div>
        </div></div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="card dash-card h-100"><div class="card-body">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-pie-chart-fill text-success me-2"></i>Content by type</h2>
            <div style="height:280px"><canvas id="typeChart" aria-label="Content by type chart" role="img"></canvas></div>
        </div></div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-xl-6">
        <div class="card dash-card h-100">
            <div class="card-body pb-0"><h2 class="h6 fw-bold mb-0"><i class="bi bi-clock-history text-success me-2"></i>Recently added</h2></div>
            <div class="list-group list-group-flush dash-list">
                @forelse ($recent as $r)
                    <a href="{{ route('admin.' . $r['key'] . '.edit', $r['id']) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                        <div class="dash-icon sm bg-{{ $r['color'] }}-subtle text-{{ $r['color'] }}-emphasis"><i class="bi {{ $r['icon'] }}"></i></div>
                        <div class="flex-grow-1" style="min-width:0">
                            <div class="text-truncate fw-semibold">{{ $r['title'] }}</div>
                            <div class="small text-muted">{{ $r['label'] }} - {{ $r['at']->diffForHumans() }}</div>
                        </div>
                        <span class="badge text-bg-{{ $statusColor[$r['status']] ?? 'secondary' }}">{{ ucfirst($r['status']) }}</span>
                    </a>
                @empty
                    <div class="list-group-item text-muted">Nothing here yet. Use the quick buttons above to add your first item.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-6">
        <div class="card dash-card h-100">
            <div class="card-body pb-0 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-chat-dots-fill text-success me-2"></i>Latest comments</h2>
                <a href="{{ route('admin.comments.index') }}" class="small">View all</a>
            </div>
            <div class="list-group list-group-flush dash-list">
                @forelse ($comments as $c)
                    <div class="list-group-item d-flex gap-3">
                        <div class="avatar-ph sm">{{ strtoupper(mb_substr($c->name, 0, 1)) }}</div>
                        <div style="min-width:0">
                            <div><strong>{{ $c->name }}</strong> <span class="small text-muted">{{ $c->created_at->diffForHumans() }}</span></div>
                            <div class="text-muted small text-truncate">{{ $c->body }}</div>
                            <div class="small text-muted">On: {{ $c->commentable->title ?? 'Deleted item' }}</div>
                        </div>
                    </div>
                @empty
                    <div class="list-group-item text-muted">No comments yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-xl-6">
        <div class="card dash-card h-100">
            <div class="card-body pb-0"><h2 class="h6 fw-bold mb-0"><i class="bi bi-trophy-fill text-success me-2"></i>Most viewed content</h2></div>
            <div class="list-group list-group-flush dash-list">
                @forelse ($top as $t)
                    <a href="{{ route('admin.' . $t['key'] . '.edit', $t['id']) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                        <div class="dash-icon sm bg-{{ $t['color'] }}-subtle text-{{ $t['color'] }}-emphasis"><i class="bi {{ $t['icon'] }}"></i></div>
                        <div class="flex-grow-1 text-truncate fw-semibold">{{ $t['title'] }}</div>
                        <div class="small text-muted text-nowrap"><i class="bi bi-eye"></i> {{ number_format($t['views']) }} <i class="bi bi-heart ms-2"></i> {{ number_format($t['likes']) }}</div>
                    </a>
                @empty
                    <div class="list-group-item text-muted">Views will appear here when visitors open your pages.</div>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-6">
        <div class="card dash-card h-100">
            <div class="card-body pb-0"><h2 class="h6 fw-bold mb-0"><i class="bi bi-bell-fill text-success me-2"></i>Needs your attention</h2></div>
            <div class="list-group list-group-flush dash-list">
                @php $any = false; @endphp
                @foreach ($cards as $c)
                    @if ($c['drafts'] > 0)
                        @php $any = true; @endphp
                        <a href="{{ route('admin.' . $c['key'] . '.index', ['status' => 'draft']) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                            <div class="dash-icon sm bg-secondary-subtle text-secondary-emphasis"><i class="bi {{ $c['icon'] }}"></i></div>
                            <div class="flex-grow-1">{{ $c['drafts'] }} draft {{ strtolower($c['label']) }} waiting to be published</div>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    @endif
                @endforeach
                @if ($reported > 0)
                    @php $any = true; @endphp
                    <a href="{{ route('admin.comments.index') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                        <div class="dash-icon sm bg-danger-subtle text-danger-emphasis"><i class="bi bi-flag-fill"></i></div>
                        <div class="flex-grow-1">{{ $reported }} reported comment(s) to review</div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                @endif
                @unless ($any)
                    <div class="list-group-item text-muted"><i class="bi bi-check-circle-fill text-success me-1"></i> All caught up. Nothing needs your attention.</div>
                @endunless
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
(function () {
  var D = @json($chart);
  if (!window.Chart) { return; }
  new Chart(document.getElementById('viewsChart'), {
    type: 'line',
    data: {
      labels: D.labels,
      datasets: [
        {label: 'Visitor views', data: D.views, borderColor: '#0b6b3a', backgroundColor: 'rgba(11,107,58,0.12)', fill: true, tension: 0.35},
        {label: 'Comments', data: D.comments, borderColor: '#e8a317', backgroundColor: 'rgba(232,163,23,0.12)', fill: true, tension: 0.35}
      ]
    },
    options: {responsive: true, maintainAspectRatio: false, plugins: {legend: {position: 'bottom'}}, scales: {y: {beginAtZero: true, ticks: {precision: 0}}}}
  });
  new Chart(document.getElementById('typeChart'), {
    type: 'doughnut',
    data: {labels: D.types.labels, datasets: [{data: D.types.data, backgroundColor: ['#1a8a4f', '#0b6b3a', '#e8a317', '#0dcaf0', '#dc3545', '#0f1f3d']}]},
    options: {responsive: true, maintainAspectRatio: false, plugins: {legend: {position: 'bottom'}}}
  });
})();
</script>
@endsection
