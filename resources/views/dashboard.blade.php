@extends('layouts.app')

@section('title', 'Learning hub')

@section('content')
<section class="card p-4 mb-4 animate-in" style="background:linear-gradient(115deg,#063f36,#0b7c68);color:#fff;overflow:hidden;position:relative">
    <div style="position:absolute;width:260px;height:260px;border-radius:50%;background:#4ee1c144;right:-60px;top:-110px"></div>
    <div class="position-relative">
        <span class="badge bg-white text-success mb-2">{{ ucfirst(str_replace('_', ' ', $user->role)) }} workspace</span>
        <h3 class="fw-bold">Good day, {{ strtok($user->name, ' ') }}!</h3>
        <p class="mb-3 text-white-50">Keep your professional learning journey moving forward.</p>
        <a class="btn btn-light text-success fw-semibold d-inline-flex align-items-center" style="width:auto;height:42px" href="{{ route('applications.create') }}"><i class="bi bi-plus-lg me-1"></i>New application</a>
    </div>
</section>
<div class="row g-3 mb-4">
@foreach(['employees'=>['Employees','bi-people-fill','#4ee1c1'],'seminars'=>['Seminars','bi-easel2-fill','#65baff'],'applications'=>['Applications','bi-file-earmark-check-fill','#ffc36d'],'pending'=>['Awaiting action','bi-hourglass-split','#f687b3'],'completed'=>['Completed','bi-patch-check-fill','#a78bfa']] as $key=>[$label,$icon,$color])
    <div class="col-6 col-lg"><div class="card stat-card p-3 animate-in animate-delay" style="--accent:{{ $color }}"><div class="d-flex justify-content-between"><div class="text-muted small">{{ $label }}</div><div class="stat-icon"><i class="bi {{ $icon }}"></i></div></div><div class="stat mt-2">{{ $stats[$key] }}</div></div></div>
@endforeach
</div>
<div class="row g-4"><div class="col-lg-5"><div class="card p-4 h-100 animate-in"><h5 class="fw-bold">Application status</h5><p class="text-muted small">Live database overview</p><canvas id="statusChart"></canvas></div></div><div class="col-lg-7"><div class="card p-4 h-100 animate-in animate-delay"><div class="d-flex justify-content-between"><div><h5 class="fw-bold mb-0">Recent applications</h5><small class="text-muted">Latest L&D activity</small></div><a href="{{ route('applications.index') }}" class="small text-success">View all</a></div><div class="table-responsive mt-3"><table class="table align-middle"><thead><tr><th>Employee</th><th>Seminar</th><th>Status</th></tr></thead><tbody>@forelse($recent as $application)<tr><td class="fw-semibold">{{ $application->employee->name }}</td><td>{{ $application->seminar->title }}</td><td><span class="badge text-bg-{{ in_array($application->status,['approved','completed'])?'success':($application->status==='declined'?'danger':'warning') }}">{{ str_replace('_',' ',$application->status) }}</span></td></tr>@empty<tr><td colspan="3" class="text-muted">No applications yet.</td></tr>@endforelse</tbody></table></div></div></div></div>
@endsection

@push('scripts')
<script>new Chart(document.getElementById('statusChart'),{type:'doughnut',data:{labels:@json($statusData->keys()),datasets:[{data:@json($statusData->values()),backgroundColor:['#0a7965','#4ee1c1','#ffc36d','#f687b3','#a78bfa'],borderWidth:0}]},options:{cutout:'72%',plugins:{legend:{position:'bottom'}}}});</script>
@endpush
