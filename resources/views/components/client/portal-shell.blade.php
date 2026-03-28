@props([
    'activePage' => 'dashboard',
    'pageTitle' => 'Dashboard',
    'pageSubtitle' => "Mike's Plumbing Co. · March 2026",
])

<div class="app">
  <aside class="sb" id="sb">
    <div class="sb-brand">
      <div class="sb-av" style="background:linear-gradient(135deg,#0891B2,#4F46E5)">MP</div>
      <div><div class="sb-name">Mike's Plumbing</div><div class="sb-role">Growth Plan</div></div>
    </div>
    <div class="sb-nav">
      <div class="ng">Overview</div>
      <a class="ni {{ $activePage === 'dashboard' ? 'on' : '' }}" href="{{ route('client.dashboard') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><rect x="2" y="2" width="5.5" height="5.5" rx="1.5"/><rect x="8.5" y="2" width="5.5" height="5.5" rx="1.5"/><rect x="2" y="8.5" width="5.5" height="5.5" rx="1.5"/><rect x="8.5" y="8.5" width="5.5" height="5.5" rx="1.5"/></svg>Dashboard</a>
      <a class="ni {{ $activePage === 'calls' ? 'on' : '' }}" href="{{ route('client.calls') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1zm1 3v1h8V5H4zm0 3v1h8V8H4zm0 3v1h5v-1H4z"/></svg>Call History</a>
      <a class="ni {{ $activePage === 'bookings' ? 'on' : '' }}" href="{{ route('client.bookings') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><rect x="2" y="3" width="12" height="11" rx="2"/><path d="M5 2v2M11 2v2M2 7h12"/></svg>Bookings</a>
      <a class="ni {{ $activePage === 'analytics' ? 'on' : '' }}" href="{{ route('client.analytics') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M2 12l4-4 3 3 5-6"/></svg>Analytics</a>
      <a class="ni {{ $activePage === 'leads' ? 'on' : '' }}" href="{{ route('client.leads') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M9 2H4a1 1 0 00-1 1v10a1 1 0 001 1h8a1 1 0 001-1V6l-4-4zm0 0v4h4"/></svg>Leads<span class="nbg" style="margin-left:auto">12</span></a>
      <div class="ng">Account</div>
      <a class="ni {{ $activePage === 'billing' ? 'on' : '' }}" href="{{ route('client.billing') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><rect x="1" y="4" width="14" height="9" rx="2"/><path d="M5 4V3a1 1 0 011-1h4a1 1 0 011 1v1"/></svg>Billing &amp; Usage</a>
      <a class="ni {{ $activePage === 'notifications' ? 'on' : '' }}" href="{{ route('client.notifications') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M8 1a5 5 0 00-5 5v2.5l-1.5 2.5H14.5L13 8.5V6a5 5 0 00-5-5zm0 14a2 2 0 01-2-2h4a2 2 0 01-2 2z"/></svg>Notifications<span class="nbadge">3</span></a>
      <a class="ni {{ $activePage === 'settings' ? 'on' : '' }}" href="{{ route('client.settings') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M8 2a6 6 0 100 12A6 6 0 008 2zm1 9H7V7h2v4zm0-6H7V4h2v1z"/></svg>Settings</a>
    </div>
    <div class="sb-foot">
      <div class="nt nta"><span>⚠</span><span id="clUsageHint">32 of 100 calls used this cycle</span></div>
    </div>
  </aside>

  <div class="mc">
    <div class="pagebar">
      <span class="page-title" id="ptitle">{{ $pageTitle }}</span>
      <span class="page-sub">{{ $pageSubtitle }}</span>
      <div class="page-right">
        <span style="font-size:12px;color:var(--g400)">Resets in <strong style="color:var(--g700)">6 days</strong></span>
        <div class="sb-av avc" style="background:linear-gradient(135deg,#0891B2,#4F46E5);width:30px;height:30px;font-size:10px;border-radius:50%">MP</div>
      </div>
    </div>

    <div class="page">
      {{ $slot }}
    </div>
  </div>
</div>
