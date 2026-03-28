@props([
    'activePage' => 'dashboard',
    'pageTitle' => 'Overview',
    'pageSubtitle' => 'Thursday, March 26, 2026',
])

<div class="app">
  <aside class="sb" id="sb">
    <div class="sb-brand">
      <div class="sb-av" style="background:linear-gradient(135deg,#F59E0B,#EF4444)">MR</div>
      <div><div class="sb-name">Maria R.</div><div class="sb-role">Receptionist Agent</div></div>
    </div>
    <div class="sb-nav">
      <div class="ng">Workspace</div>
      <a class="ni {{ $activePage === 'dashboard' ? 'on' : '' }}" href="{{ route('agent.dashboard') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><rect x="2" y="2" width="5.5" height="5.5" rx="1.5"/><rect x="8.5" y="2" width="5.5" height="5.5" rx="1.5"/><rect x="2" y="8.5" width="5.5" height="5.5" rx="1.5"/><rect x="8.5" y="8.5" width="5.5" height="5.5" rx="1.5"/></svg>Overview</a>
      <a class="ni {{ $activePage === 'workspace' ? 'on' : '' }}" href="{{ route('agent.workspace') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><rect x="2" y="2" width="12" height="10" rx="2"/><path d="M5 15h6M8 12v3"/></svg>Call Workspace<span class="pill pg" id="wsLive" style="font-size:9px;padding:1px 6px;margin-left:auto;{{ $activePage === 'workspace' ? '' : 'display:none' }}">LIVE</span></a>
      <a class="ni {{ $activePage === 'leads' ? 'on' : '' }}" href="{{ route('agent.leads') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M9 2H4a1 1 0 00-1 1v10a1 1 0 001 1h8a1 1 0 001-1V5L9 2zm0 0v3h3"/></svg>Leads<span class="nbg" style="margin-left:auto">8</span></a>
      <a class="ni {{ $activePage === 'calls' ? 'on' : '' }}" href="{{ route('agent.calls') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1zm1 3v1h8V5H4zm0 3v1h8V8H4zm0 3v1h5v-1H4z"/></svg>Call Log<span class="nbadge">3</span></a>
      <a class="ni {{ $activePage === 'bookings' ? 'on' : '' }}" href="{{ route('agent.bookings') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><rect x="2" y="3" width="12" height="11" rx="2"/><path d="M5 2v2M11 2v2M2 7h12"/></svg>Bookings</a>
      <a class="ni {{ $activePage === 'performance' ? 'on' : '' }}" href="{{ route('agent.performance') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M2 12l4-4 3 3 5-6"/></svg>Performance</a>
      <div class="ng">Account</div>
      <a class="ni {{ $activePage === 'settings' ? 'on' : '' }}" href="{{ route('agent.settings') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M8 2a6 6 0 100 12A6 6 0 008 2zm1 9H7V7h2v4zm0-6H7V4h2v1z"/></svg>Settings</a>
    </div>
    <div class="sb-foot">
      <div class="status-wrap">
        <div class="status-label">My Status</div>
        <div class="status-pills">
          <div class="spill active ok" id="sp-ok" onclick="setStatus('ok')">🟢 On</div>
          <div class="spill busy" id="sp-busy" onclick="setStatus('busy')">🟡 Busy</div>
          <div class="spill off" id="sp-off" onclick="setStatus('off')">⚫ Off</div>
        </div>
      </div>
    </div>
  </aside>

  <div class="mc">
    <div class="pagebar">
      <span class="page-title" id="ptitle">{{ $pageTitle }}</span>
      <span class="page-sub" id="psub">{{ $pageSubtitle }}</span>
    </div>

    <div class="page">
      {{ $slot }}
    </div>
  </div>
</div>
