<div class="topnav">
  <a class="logo" href="{{ route('agent.dashboard') }}">
    <div class="logo-m"><svg viewBox="0 0 16 16"><path d="M8 2C5.8 2 4 3.8 4 6c0 1.4.7 2.6 1.8 3.4V11h4.4V9.4C11.3 8.6 12 7.4 12 6c0-2.2-1.8-4-4-4z"/><circle cx="5.5" cy="12.5" r="1.2"/><circle cx="10.5" cy="12.5" r="1.2"/></svg></div>
    Birdlin
  </a>
  <a class="navlink on" href="{{ route('agent.dashboard') }}">Agent</a>
  <a class="navlink" href="{{ route('client.dashboard') }}">Client</a>
  <a class="navlink" href="{{ route('admin.dashboard') }}">Admin</a>
  <div class="nav-right">
    <button class="bpri" style="background:var(--g100);color:var(--g700);border:1px solid var(--g200)" onclick="showBanner()"><svg viewBox="0 0 24 24" style="width:14px;height:14px;fill:currentColor"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1-9.4 0-17-7.6-17-17 0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8z"/></svg>Simulate Call</button>
    <div class="dd-wrap notif-badge">
      <div class="nav-icon" onclick="toggleDd('notifDd')" style="font-size:16px">🔔</div>
      <div class="dd-menu" id="notifDd" style="min-width:300px">
        <div class="notif-hd"><span>Notifications</span><button onclick="toast('All marked read');">Mark all read</button></div>
        <div class="notif-item"><div style="display:flex;gap:10px"><div class="notif-dot" style="background:var(--amb-m)"></div><div><div class="notif-title">Incoming call missed</div><div class="notif-sub">Clean &amp; Shine — +1 614-555-????</div><div class="notif-time">2 min ago</div></div></div></div>
        <div class="notif-item"><div style="display:flex;gap:10px"><div class="notif-dot" style="background:var(--grn-m)"></div><div><div class="notif-title">Booking confirmed</div><div class="notif-sub">James Hartwell → Mike's Plumbing, Mar 28</div><div class="notif-time">14 min ago</div></div></div></div>
        <div class="notif-item"><div style="display:flex;gap:10px"><div class="notif-dot" style="background:var(--ind)"></div><div><div class="notif-title">New client onboarded</div><div class="notif-sub">Ace Electrical — Starter plan activated</div><div class="notif-time">1 hour ago</div></div></div></div>
      </div>
    </div>
    <div class="dd-wrap">
      <div class="nav-av" onclick="toggleDd('userDd')">MR</div>
      <div class="dd-menu" id="userDd">
        <div class="dd-head"><div class="dd-name">Maria Rodriguez</div><div class="dd-email">maria@birdlin.io · Ext. 104</div></div>
        <a class="dd-item" href="{{ route('agent.dashboard') }}"><svg viewBox="0 0 16 16" fill="currentColor"><rect x="2" y="2" width="5.5" height="5.5" rx="1.5"/><rect x="8.5" y="2" width="5.5" height="5.5" rx="1.5"/><rect x="2" y="8.5" width="5.5" height="5.5" rx="1.5"/><rect x="8.5" y="8.5" width="5.5" height="5.5" rx="1.5"/></svg>Agent Dashboard</a>
        <a class="dd-item" href="{{ route('client.dashboard') }}"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="8" cy="5" r="3"/><path d="M2 13c0-3.3 2.7-6 6-6s6 2.7 6 6H2z"/></svg>Client Portal</a>
        <a class="dd-item" href="{{ route('admin.dashboard') }}"><svg viewBox="0 0 16 16" fill="currentColor"><path d="M8 2C5.8 2 4 3.8 4 6c0 1.4.7 2.6 1.8 3.4V11h4.4V9.4C11.3 8.6 12 7.4 12 6c0-2.2-1.8-4-4-4z"/></svg>Admin Panel</a>
        <div class="dd-sep"></div>
        <a class="dd-item" href="{{ route('agent.settings') }}"><svg viewBox="0 0 16 16" fill="currentColor"><path d="M8 2a6 6 0 100 12A6 6 0 008 2zm1 9H7V7h2v4zm0-6H7V4h2v1z"/></svg>Settings</a>
        <div class="dd-sep"></div>
        <div class="dd-item danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <svg viewBox="0 0 16 16" fill="currentColor"><path d="M6 2H3a1 1 0 00-1 1v10a1 1 0 001 1h3M10 11l3-3-3-3M13 8H6"/></svg>Sign Out
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
          </form>
        </div>
      </div>
    </div>
    <button class="ham" onclick="toggleSidebar()">☰</button>
  </div>
</div>
