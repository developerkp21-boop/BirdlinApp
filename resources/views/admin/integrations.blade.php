@extends('commanLayout.masterLayout')

@section('pageTitle', 'Admin Integrations — Birdlin')

@section('topnav')
  @include('commanLayout.partials.admin.topnav')
@endsection

@section('modals')
  @include('commanLayout.partials.admin.modals')
@endsection

@push('scripts')
  @include('commanLayout.partials.admin.scripts')
@endpush

@section('content')
<x-admin.portal-shell active-page="integrations" page-title="Integrations">
  <div class="grid-2-tight">
    <div class="card cb"><div style="display:flex;align-items:center;gap:12px;margin-bottom:10px"><div style="font-size:24px">📞</div><div><div style="font-weight:700;font-size:14px">Twilio</div><div style="font-size:12px;color:var(--g400)">Call routing & recording</div></div><span class="pill pg" style="margin-left:auto">Connected</span></div><div style="font-size:12px;color:var(--g500)">Account: AC3f4e8b · Region: us-east-1 · 8 numbers active</div></div>
    <div class="card cb"><div style="display:flex;align-items:center;gap:12px;margin-bottom:10px"><div style="font-size:24px">💳</div><div><div style="font-weight:700;font-size:14px">Stripe</div><div style="font-size:12px;color:var(--g400)">Billing & subscriptions</div></div><span class="pill pg" style="margin-left:auto">Connected</span></div><div style="font-size:12px;color:var(--g500)">Live mode · Auto-billing enabled · Webhooks active</div></div>
    <div class="card cb"><div style="display:flex;align-items:center;gap:12px;margin-bottom:10px"><div style="font-size:24px">📅</div><div><div style="font-weight:700;font-size:14px">Google Calendar</div><div style="font-size:12px;color:var(--g400)">Booking sync</div></div><span class="pill pg" style="margin-left:auto">Connected</span></div><div style="font-size:12px;color:var(--g500)">6 client calendars synced · Last sync: 2 min ago</div></div>
    <div class="card cb"><div style="display:flex;align-items:center;gap:12px;margin-bottom:10px"><div style="font-size:24px">📆</div><div><div style="font-weight:700;font-size:14px">Outlook Calendar</div><div style="font-size:12px;color:var(--g400)">Microsoft booking sync</div></div><span class="pill pa" style="margin-left:auto">2 pending</span></div><div style="font-size:12px;color:var(--g500)">2 clients using Outlook · Auth renewal needed</div><button class="bout" style="margin-top:10px;font-size:12px" onclick="toast('Reconnecting Outlook…')">Reconnect</button></div>
    <div class="card cb"><div style="display:flex;align-items:center;gap:12px;margin-bottom:10px"><div style="font-size:24px">⚡</div><div><div style="font-weight:700;font-size:14px">Zapier / Make</div><div style="font-size:12px;color:var(--g400)">Automation workflows</div></div><span class="pill pg" style="margin-left:auto">Active</span></div><div style="font-size:12px;color:var(--g500)">3 active zaps · HubSpot, Slack, Google Sheets</div></div>
    <div class="card cb"><div style="display:flex;align-items:center;gap:12px;margin-bottom:10px"><div style="font-size:24px">🔗</div><div><div style="font-weight:700;font-size:14px">Webhooks</div><div style="font-size:12px;color:var(--g400)">Custom event delivery</div></div><span class="pill pi" style="margin-left:auto">5 endpoints</span></div><div style="font-size:12px;color:var(--g500)">booking.created · call.ended · lead.captured events</div></div>
  </div>
</x-admin.portal-shell>
@endsection
