@php
    $pu = auth()->user();
    $pa = $pu->profile_image_key ? \App\Support\R2::url($pu->profile_image_key) : null;
@endphp
<div class="dropdown ms-auto">
    <button class="profile-btn d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open profile menu">
        @if ($pa)
            <img src="{{ $pa }}" alt="" class="rounded-circle" width="34" height="34" style="object-fit:cover">
        @else
            <span class="avatar-ph sm">{{ strtoupper(mb_substr($pu->name, 0, 1)) }}</span>
        @endif
        <span class="d-none d-sm-inline fw-semibold">{{ $pu->name }}</span>
        <i class="bi bi-chevron-down small"></i>
    </button>
    <div class="dropdown-menu dropdown-menu-end profile-menu p-0 shadow">
        <a href="{{ route('admin.profile.edit') }}" class="profile-head d-block text-center text-decoration-none p-4">
            @if ($pa)
                <img src="{{ $pa }}" alt="" class="rounded-circle border border-3 border-white mb-2" width="84" height="84" style="object-fit:cover">
            @else
                <div class="avatar-ph lg mx-auto mb-2">{{ strtoupper(mb_substr($pu->name, 0, 1)) }}</div>
            @endif
            <div class="fw-bold fs-5">{{ $pu->name }}</div>
            <div class="small opacity-75 text-break">{{ $pu->email }}</div>
            <span class="badge text-bg-warning mt-2"><i class="bi bi-shield-check me-1"></i>Administrator</span>
        </a>
        <div class="px-3 py-2 small text-muted border-bottom">
            <i class="bi bi-info-circle me-1"></i>About: member since {{ $pu->created_at?->format('M Y') }}
        </div>
        <div class="p-2">
            <a class="dropdown-item rounded" href="{{ route('admin.profile.edit') }}"><i class="bi bi-person-circle me-2"></i>My Profile</a>
            <a class="dropdown-item rounded" href="{{ route('admin.profile.edit') }}#password"><i class="bi bi-key-fill me-2"></i>Change Password</a>
            <a class="dropdown-item rounded" href="{{ route('admin.settings.index') }}"><i class="bi bi-gear-fill me-2"></i>Website Settings</a>
            <a class="dropdown-item rounded" href="{{ route('site.home') }}" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i>View Website</a>
            <hr class="dropdown-divider">
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="dropdown-item rounded text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</button></form>
        </div>
    </div>
</div>
