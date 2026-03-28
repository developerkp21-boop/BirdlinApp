@extends('commanLayout.masterLayout')

@section('pageTitle', 'Call Workspace — Birdlin')

@section('topnav')
  @include('commanLayout.partials.agent.topnav')
@endsection

@section('modals')
  @include('commanLayout.partials.agent.modals')
@endsection

@push('scripts')
  @include('commanLayout.partials.agent.scripts')
<script>
document.addEventListener('DOMContentLoaded', startWsTimer);
</script>
@endpush

@section('content')
<x-agent.portal-shell active-page="workspace" page-title="Call Workspace">
  <div class="card" style="margin-bottom:16px;border:2px solid var(--grn-m)">
    <div style="background:linear-gradient(135deg,var(--grn),#0891B2);padding:18px 22px;display:flex;align-items:center;gap:14px">
      <div style="width:48px;height:48px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-size:22px">📞</div>
      <div style="flex:1">
        <div style="font-size:16px;font-weight:800;color:#fff">Active Call — Mike's Plumbing</div>
        <div style="font-size:13px;color:rgba(255,255,255,.8);font-family:var(--mono);margin-top:2px">+1 (614) 555-0182 · James Hartwell</div>
      </div>
      <div id="wsTimer" style="font-size:22px;font-weight:800;color:#fff;font-family:var(--mono);background:rgba(0,0,0,.2);border-radius:8px;padding:6px 14px">00:00</div>
    </div>
    <div style="padding:18px 22px;display:flex;gap:10px;flex-wrap:wrap">
      <button id="muteBtn" onclick="toggleMute()" style="flex:1;min-width:100px;padding:12px;border-radius:10px;border:1.5px solid var(--g200);background:#fff;font-family:var(--font);font-size:13px;font-weight:600;cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:4px;transition:.15s"><span style="font-size:20px">🎙</span>Mute</button>
      <button id="holdBtn" onclick="toggleHold()" style="flex:1;min-width:100px;padding:12px;border-radius:10px;border:1.5px solid var(--g200);background:#fff;font-family:var(--font);font-size:13px;font-weight:600;cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:4px;transition:.15s"><span style="font-size:20px">⏸</span>Hold</button>
      <button onclick="toast('Transfer options…')" style="flex:1;min-width:100px;padding:12px;border-radius:10px;border:1.5px solid var(--g200);background:#fff;font-family:var(--font);font-size:13px;font-weight:600;cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:4px"><span style="font-size:20px">↗</span>Transfer</button>
      <button onclick="toast('Adding caller to hold...')" style="flex:1;min-width:100px;padding:12px;border-radius:10px;border:1.5px solid var(--ind-l);background:var(--ind-l);color:var(--ind);border-color:var(--ind-m);font-family:var(--font);font-size:13px;font-weight:600;cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:4px"><span style="font-size:20px">📝</span>Note</button>
      <button onclick="endCall()" style="flex:1;min-width:100px;padding:12px;border-radius:10px;border:none;background:var(--red);color:#fff;font-family:var(--font);font-size:13px;font-weight:700;cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:4px"><span style="font-size:20px">📵</span>End Call</button>
    </div>
  </div>

  <div class="g2l">
    <div class="sp">
      <div class="sph"><div class="spht">Mike's Plumbing Co.</div><div class="sphs">Growth Plan · Live script</div>
        <div class="sptab"><button class="act" onclick="spTab(this,'ws-script')">Script</button><button onclick="spTab(this,'ws-faq')">FAQs</button><button onclick="spTab(this,'ws-instr')">Instructions</button></div>
      </div>
      <div id="ws-script">
        <div class="ss"><div class="sn" style="background:#EEF2FF;color:#4F46E5">1</div><div class="st"><strong>Greet</strong>"Thank you for calling Mike's Plumbing, this is [your name], how can I help?"</div></div>
        <div class="ss"><div class="sn" style="background:#DCFCE7;color:#16A34A">2</div><div class="st"><strong>Capture Info</strong>Full name · Callback number · Email · Service type</div></div>
        <div class="ss"><div class="sn" style="background:#FFF7ED;color:#D97706">3</div><div class="st"><strong>Urgency Check</strong>Emergency → Transfer Mike: (614) 555-0100</div></div>
        <div class="ss"><div class="sn" style="background:#EFF6FF;color:#2563EB">4</div><div class="st"><strong>Book</strong>Check calendar · Confirm slot · Repeat aloud</div></div>
        <div class="ss"><div class="sn" style="background:#F5F3FF;color:#7C3AED">5</div><div class="st"><strong>Close</strong>"Is there anything else I can help you with today?"</div></div>
      </div>
      <div id="ws-faq" style="display:none">
        <div class="faq-q" onclick="toggleFaq(this)">Service area? <span>▾</span></div><div class="faq-a">Greater Columbus, 30mi radius.</div>
        <div class="faq-q" onclick="toggleFaq(this)">After-hours emergency? <span>▾</span></div><div class="faq-a">Transfer Mike directly: (614) 555-0100.</div>
        <div class="faq-q" onclick="toggleFaq(this)">Pricing? <span>▾</span></div><div class="faq-a">Do not quote — "Mike will discuss on-site."</div>
      </div>
      <div id="ws-instr" style="display:none">
        <div class="ai"><div class="ad" style="background:var(--amb-m)"></div><div class="ac"><div class="at">⚠️ Never quote prices</div><div class="as">Always say "Mike will discuss on-site"</div></div></div>
        <div class="ai"><div class="ad" style="background:var(--ind)"></div><div class="ac"><div class="at">📍 Always capture address</div><div class="as">Required before creating any booking</div></div></div>
      </div>
    </div>
    <div class="card">
      <div class="ch"><span class="ct">Live Lead Capture</span></div>
      <div class="cb">
        <div class="fgrp"><label class="flbl">Caller Name</label><input id="wsCallerName" class="inp" placeholder="e.g. James Hartwell" value="James Hartwell"/></div>
        <div class="fgrp"><label class="flbl">Phone</label><input id="wsCallerPhone" class="inp" placeholder="+1 (000) 000-0000" value="+1 614-555-0391" style="font-family:var(--mono)"/></div>
        <div class="fgrp"><label class="flbl">Service Needed</label><input id="wsCallerService" class="inp" placeholder="e.g. Drain Repair"/></div>
        <div class="fgrp"><label class="flbl">Email</label><input id="wsCallerEmail" class="inp" type="email" placeholder="caller@email.com"/></div>
        <div class="fgrp"><label class="flbl">Notes</label><textarea id="wsCallerNotes" class="txta" placeholder="Key details, urgency..."></textarea></div>
        <div class="sl">Disposition</div>
        <div class="dbar">
          <button class="db" style="background:#DCFCE7;color:#15803D;border-color:#BBF7D0" onclick="selDisp(this)">✓ Booked</button>
          <button class="db" style="background:#FFF7ED;color:#C2410C;border-color:#FED7AA" onclick="selDisp(this)">→ Transferred</button>
          <button class="db" style="background:#EFF6FF;color:#1D4ED8;border-color:#BFDBFE" onclick="selDisp(this)">✉ Message</button>
          <button class="db" style="background:#FEF2F2;color:#B91C1C;border-color:#FECACA" onclick="selDisp(this)">✕ Missed</button>
        </div>
        <button class="bpri" style="margin-top:12px;width:100%;justify-content:center" onclick="submitLog()">Save Lead &amp; Log Call</button>
      </div>
    </div>
  </div>
</x-agent.portal-shell>
@endsection
