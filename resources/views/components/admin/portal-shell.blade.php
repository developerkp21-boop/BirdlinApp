@props([
    'activePage' => 'dashboard',
    'pageTitle' => 'Overview',
    'pageSubtitle' => 'March 2026',
])

<div class="app">
  <aside class="sb" id="sb">
    <div class="sb-brand">
      <div class="sb-av" style="background:linear-gradient(135deg,var(--ind),var(--pur));color:#fff"><svg width="16" height="16" viewBox="0 0 16 16" fill="white"><path d="M8 2C5.8 2 4 3.8 4 6c0 1.4.7 2.6 1.8 3.4V11h4.4V9.4C11.3 8.6 12 7.4 12 6c0-2.2-1.8-4-4-4z"/></svg></div>
      <div><div class="sb-name">Birdlin Admin</div><div class="sb-role">Super Administrator</div></div>
    </div>
    <div class="sb-nav">
      <div class="ng">Operations</div>
      <a class="ni {{ $activePage === 'dashboard' ? 'on' : '' }}" href="{{ route('admin.dashboard') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><rect x="2" y="2" width="5.5" height="5.5" rx="1.5"/><rect x="8.5" y="2" width="5.5" height="5.5" rx="1.5"/><rect x="2" y="8.5" width="5.5" height="5.5" rx="1.5"/><rect x="8.5" y="8.5" width="5.5" height="5.5" rx="1.5"/></svg>Overview</a>
      <a class="ni {{ $activePage === 'clients' ? 'on' : '' }}" href="{{ route('admin.clients') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><circle cx="6" cy="4" r="2"/><circle cx="10" cy="4" r="2"/><path d="M2 12c0-2.2 1.8-4 4-4s4 1.8 4 4H2z"/><path d="M10 8c1.7.4 3 2 3 4h-2"/></svg>Clients<span class="nbg" id="adminClientCountBadge" style="margin-left:auto">8</span></a>
      <a class="ni {{ $activePage === 'agents' ? 'on' : '' }}" href="{{ route('admin.agents') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><circle cx="8" cy="5" r="3"/><path d="M2 13c0-3.3 2.7-6 6-6s6 2.7 6 6H2z"/></svg>Agents<span class="nbg" id="adminAgentCountBadge" style="margin-left:auto">3</span></a>
      <a class="ni {{ $activePage === 'logs' ? 'on' : '' }}" href="{{ route('admin.logs') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1zm1 3v1h8V5H4zm0 3v1h8V8H4zm0 3v1h5v-1H4z"/></svg>All Call Logs</a>
      <div class="ng">Business</div>
      <a class="ni {{ $activePage === 'revenue' ? 'on' : '' }}" href="{{ route('admin.revenue') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><rect x="1" y="4" width="14" height="9" rx="2"/><path d="M5 4V3a1 1 0 011-1h4a1 1 0 011 1v1"/></svg>Billing & Revenue</a>
      <a class="ni {{ $activePage === 'qa' ? 'on' : '' }}" href="{{ route('admin.qa') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M8 1a7 7 0 100 14A7 7 0 008 1zm1 10H7V7h2v4zm0-6H7V4h2v1z"/></svg>QA & Scoring<span class="nbadge">2</span></a>
      <a class="ni {{ $activePage === 'reports' ? 'on' : '' }}" href="{{ route('admin.reports') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M3 3h10v2H3V3zm0 4h6v2H3V7zm0 4h8v2H3v-2z"/></svg>Reports</a>
      <div class="ng">Platform</div>
      <a class="ni {{ $activePage === 'integrations' ? 'on' : '' }}" href="{{ route('admin.integrations') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M10 3a1 1 0 011-1h3v3a1 1 0 01-1 1h-1v2h1a1 1 0 011 1v3h-3a1 1 0 01-1-1v-1H8v1a1 1 0 01-1 1H4V9a1 1 0 011-1h1V6H5a1 1 0 01-1-1V2h3a1 1 0 011 1v1h2V3z"/></svg>Integrations</a>
      <a class="ni {{ $activePage === 'settings' ? 'on' : '' }}" href="{{ route('admin.settings') }}"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><path d="M8 2a6 6 0 100 12A6 6 0 008 2zm1 9H7V7h2v4zm0-6H7V4h2v1z"/></svg>Settings</a>
    </div>
    <div class="sb-foot">
      <div class="ni"><svg class="ni-ic" viewBox="0 0 16 16" fill="currentColor"><circle cx="8" cy="8" r="6" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>Platform Status<span style="margin-left:auto;width:8px;height:8px;border-radius:50%;background:var(--grn-m);flex-shrink:0"></span></div>
    </div>
  </aside>

  <div class="mc">
    <div class="topbar">
      <div><span class="tb-title" id="ptitle">{{ $pageTitle }}</span><span class="tb-sub">{{ $pageSubtitle }}</span></div>
      <div class="tb-right">
        <button class="bout" onclick="openModal('onboardModal')">+ Onboard Client</button>
        <button class="bpri" onclick="openModal('addAgentModal')"><svg width="12" height="12" viewBox="0 0 16 16" fill="white"><path d="M8 2v12M2 8h12" stroke="white" stroke-width="2.5"/></svg>Add Agent</button>
      </div>
    </div>

    <div class="page">
      {{ $slot }}
    </div>
  </div>
</div>
