@extends('commanLayout.masterLayout')

@section('pageTitle', 'Notifications — Birdlin')

@section('topnav')
  @include('commanLayout.partials.client.topnav')
@endsection

@section('modals')
  @include('commanLayout.partials.client.modals')
@endsection

@push('scripts')
  @include('commanLayout.partials.client.scripts')
@endpush

@section('content')
<x-client.portal-shell active-page="notifications" page-title="Notifications">
  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
    <div style="font-size:15px;font-weight:700;color:var(--g900)">Notifications</div>
    <button class="bout" style="font-size:12px;padding:5px 12px" onclick="markAllRead()">Mark all read</button>
  </div>
  <div class="card" style="margin-bottom:12px">
    <div class="ch"><span class="ct" style="color:var(--g400);font-size:11px;text-transform:uppercase;letter-spacing:.7px">Today</span></div>
    <div id="nlist">
      <div class="notif-row unread" style="display:flex;align-items:flex-start;gap:12px;padding:14px 18px;border-bottom:1px solid var(--g100);cursor:pointer" onclick="readN(this)">
        <div style="width:8px;height:8px;border-radius:50%;background:var(--ind);margin-top:5px;flex-shrink:0"></div>
        <div style="flex:1">
          <div style="font-size:13px;font-weight:600;color:var(--g800)">📅 Booking confirmed — James Hartwell</div>
          <div style="font-size:12px;color:var(--g500);margin-top:2px">Mar 28 @ 2:00 PM · Drain Repair · Maria R.</div>
        </div>
        <div style="font-size:11px;color:var(--g400);font-family:var(--mono);white-space:nowrap">14 min ago</div>
      </div>
      <div class="notif-row unread" style="display:flex;align-items:flex-start;gap:12px;padding:14px 18px;border-bottom:1px solid var(--g100);cursor:pointer" onclick="readN(this)">
        <div style="width:8px;height:8px;border-radius:50%;background:var(--amb-m);margin-top:5px;flex-shrink:0"></div>
        <div style="flex:1">
          <div style="font-size:13px;font-weight:600;color:var(--g800)">⚠️ Usage alert — 70% of calls used</div>
          <div style="font-size:12px;color:var(--g500);margin-top:2px">32 of 100 calls consumed · 6 days until reset</div>
        </div>
        <div style="font-size:11px;color:var(--g400);font-family:var(--mono);white-space:nowrap">2 hrs ago</div>
      </div>
      <div class="notif-row unread" style="display:flex;align-items:flex-start;gap:12px;padding:14px 18px;cursor:pointer" onclick="readN(this)">
        <div style="width:8px;height:8px;border-radius:50%;background:var(--red-m);margin-top:5px;flex-shrink:0"></div>
        <div style="flex:1">
          <div style="font-size:13px;font-weight:600;color:var(--g800)">📞 Missed call — Unknown (+1 614-555-????)</div>
          <div style="font-size:12px;color:var(--g500);margin-top:2px">Clean &amp; Shine · No answer · Suggest callback</div>
        </div>
        <div style="font-size:11px;color:var(--g400);font-family:var(--mono);white-space:nowrap">3 hrs ago</div>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="ch"><span class="ct" style="color:var(--g400);font-size:11px;text-transform:uppercase;letter-spacing:.7px">This Week</span></div>
    <div style="display:flex;align-items:flex-start;gap:12px;padding:14px 18px;border-bottom:1px solid var(--g100)">
      <div style="width:8px;height:8px;border-radius:50%;background:var(--g300);margin-top:5px;flex-shrink:0"></div>
      <div style="flex:1"><div style="font-size:13px;color:var(--g700)">📅 Robert Kim appointment confirmed</div><div style="font-size:12px;color:var(--g400);margin-top:2px">Mar 29 @ 10 AM · Water Heater Install</div></div>
      <div style="font-size:11px;color:var(--g400);font-family:var(--mono)">Mar 24</div>
    </div>
    <div style="display:flex;align-items:flex-start;gap:12px;padding:14px 18px;border-bottom:1px solid var(--g100)">
      <div style="width:8px;height:8px;border-radius:50%;background:var(--g300);margin-top:5px;flex-shrink:0"></div>
      <div style="flex:1"><div style="font-size:13px;color:var(--g700)">💳 Invoice generated — $563.00</div><div style="font-size:12px;color:var(--g400);margin-top:2px">March 2026 · Due Mar 31</div></div>
      <div style="font-size:11px;color:var(--g400);font-family:var(--mono)">Mar 24</div>
    </div>
    <div style="display:flex;align-items:flex-start;gap:12px;padding:14px 18px">
      <div style="width:8px;height:8px;border-radius:50%;background:var(--g300);margin-top:5px;flex-shrink:0"></div>
      <div style="flex:1"><div style="font-size:13px;color:var(--g700)">🔗 Google Calendar synced successfully</div><div style="font-size:12px;color:var(--g400);margin-top:2px">All upcoming bookings pushed to calendar</div></div>
      <div style="font-size:11px;color:var(--g400);font-family:var(--mono)">Mar 23</div>
    </div>
  </div>
</x-client.portal-shell>
@endsection
