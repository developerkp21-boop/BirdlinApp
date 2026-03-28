<div class="topnav">
  <a class="logo" href="{{ route('admin.dashboard') }}">
    <div class="logo-m"><svg viewBox="0 0 16 16"><path d="M8 2C5.8 2 4 3.8 4 6c0 1.4.7 2.6 1.8 3.4V11h4.4V9.4C11.3 8.6 12 7.4 12 6c0-2.2-1.8-4-4-4z"/><circle cx="5.5" cy="12.5" r="1.2"/><circle cx="10.5" cy="12.5" r="1.2"/></svg></div>
    Birdlin
  </a>
  <a class="navlink" href="{{ route('agent.dashboard') }}">Agent</a>
  <a class="navlink" href="{{ route('client.dashboard') }}">Client</a>
  <a class="navlink on" href="{{ route('admin.dashboard') }}">Admin</a>
  <div class="nav-right">
    <div class="dd-wrap notif-badge">
      <div class="nav-icon" onclick="toggleDd('notifDd')" style="font-size:15px">🔔</div>
      <div class="dd-menu" id="notifDd" style="min-width:300px">
        <div class="notif-hd"><span>Notifications</span><button onclick="toast('All marked read')">Mark all read</button></div>
        <div class="notif-item"><div class="notif-title">Overage triggered — Capitol Roofing</div><div class="notif-sub">28/40 calls — 2 over plan limit</div><div class="notif-time">2 hours ago</div></div>
        <div class="notif-item"><div class="notif-title">New client onboarded — Ace Electrical</div><div class="notif-sub">Starter plan · $299/mo</div><div class="notif-time">1 hour ago</div></div>
        <div class="notif-item"><div class="notif-title">Monthly invoice generated — $3,891</div><div class="notif-sub">March 2026 · Due Mar 31</div><div class="notif-time">Today</div></div>
      </div>
    </div>
    <div class="dd-wrap">
      <div class="nav-av" onclick="toggleDd('userDd')">SA</div>
      <div class="dd-menu" id="userDd">
        <div class="dd-head"><div class="dd-name"> Admin</div><div class="dd-email">admin@birdlin.io · Platform Admin</div></div>
        <a class="dd-item" href="{{ route('agent.dashboard') }}"><svg viewBox="0 0 16 16" fill="currentColor"><circle cx="8" cy="5" r="3"/><path d="M2 13c0-3.3 2.7-6 6-6s6 2.7 6 6H2z"/></svg>Agent Dashboard</a>
        <a class="dd-item" href="{{ route('client.dashboard') }}"><svg viewBox="0 0 16 16" fill="currentColor"><rect x="2" y="2" width="5.5" height="5.5" rx="1.5"/><rect x="8.5" y="2" width="5.5" height="5.5" rx="1.5"/><rect x="2" y="8.5" width="5.5" height="5.5" rx="1.5"/><rect x="8.5" y="8.5" width="5.5" height="5.5" rx="1.5"/></svg>Client Portal</a>
        <div class="dd-sep"></div>
        <div class="dd-item danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          <svg viewBox="0 0 16 16" fill="currentColor"><path d="M6 2H3a1 1 0 00-1 1v10a1 1 0 001 1h3M10 11l3-3-3-3M13 8H6" stroke="currentColor" stroke-width="1.5" fill="none"/></svg>Sign Out
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
          </form>
        </div>
      </div>
    </div>
    <button class="ham" onclick="toggleSidebar()">☰</button>
  </div>
</div>
