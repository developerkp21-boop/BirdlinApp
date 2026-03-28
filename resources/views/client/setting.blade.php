@extends('commanLayout.masterLayout')

@section('pageTitle', 'Settings — Birdlin')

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
<x-client.portal-shell active-page="settings" page-title="Settings">
  <div class="stabs">
    <button class="stab on" onclick="stab(this,'st-scripts')">Scripts</button>
    <button class="stab" onclick="stab(this,'st-faqs')">FAQs</button>
    <button class="stab" onclick="stab(this,'st-instr')">Instructions</button>
    <button class="stab" onclick="stab(this,'st-integ')">Integrations</button>
    <button class="stab" onclick="stab(this,'st-acct')">Account</button>
  </div>
  <div class="stsec on" id="st-scripts">
    <div class="sc"><div class="sc-title">Call Script</div>
      <div class="fgrp"><label>Script Name</label><input class="inp" value="Main Greeting Script"/></div>
      <div class="fgrp"><label>Opening Statement</label><textarea class="inp txta">Thank you for calling Mike's Plumbing! This is [Agent Name], how can I help you today?</textarea></div>
      <div class="fgrp"><label>Emergency Response</label><textarea class="inp txta">I understand this is urgent. Let me get your details so we can dispatch immediately.</textarea></div>
      <button class="bpri" onclick="toast('Script saved ✓')">Save Script</button>
    </div>
  </div>
  <div class="stsec" id="st-faqs">
    <div class="sc"><div class="sc-title">FAQ Management</div>
      <div class="fgrp"><label>Question 1</label><input class="inp" value="Do you offer 24/7 emergency services?"/></div>
      <div class="fgrp"><label>Answer 1</label><textarea class="inp txta">Yes! 24/7 emergency service with a $45 after-hours call-out fee. Technicians arrive within 60–90 minutes.</textarea></div>
      <div class="fgrp"><label>Question 2</label><input class="inp" value="What areas do you cover?"/></div>
      <div class="fgrp"><label>Answer 2</label><textarea class="inp txta">Greater Columbus, 30-mile radius including Northgate, Westfield, and Riverside.</textarea></div>
      <button class="bpri" onclick="toast('FAQs saved ✓')">Save FAQs</button>
    </div>
  </div>
  <div class="stsec" id="st-instr">
    <div class="sc"><div class="sc-title">Agent Instructions</div>
      <div class="tog-row"><div><div class="tog-label">Never quote exact prices</div><div class="tog-hint">Agents will be reminded not to commit to costs</div></div><label class="tog"><input type="checkbox" checked/><span class="tog-sl"></span></label></div>
      <div class="tog-row"><div><div class="tog-label">Always capture full address</div><div class="tog-hint">Required before creating any booking</div></div><label class="tog"><input type="checkbox" checked/><span class="tog-sl"></span></label></div>
      <div class="tog-row"><div><div class="tog-label">Emergency escalation protocol</div><div class="tog-hint">Direct caller to turn off main + call 911 if safety risk</div></div><label class="tog"><input type="checkbox" checked/><span class="tog-sl"></span></label></div>
      <button class="bpri" style="margin-top:14px" onclick="toast('Instructions saved ✓')">Save Instructions</button>
    </div>
  </div>
  <div class="stsec" id="st-integ">
    <div class="sc"><div class="sc-title">Integrations</div>
      <div class="int-card"><div class="int-ic" style="background:#EEF2FF">📞</div><div><div class="int-name">Twilio</div><div class="int-desc">Call handling &amp; SMS</div></div><button class="int-status pg" onclick="toast('Twilio connected')" style="background:var(--grn-l);color:var(--grn)">✓ Connected</button></div>
      <div class="int-card"><div class="int-ic" style="background:#EEF2FF">💳</div><div><div class="int-name">Stripe</div><div class="int-desc">Billing &amp; invoicing</div></div><button class="int-status pg" onclick="toast('Stripe connected')" style="background:var(--grn-l);color:var(--grn)">✓ Connected</button></div>
      <div class="int-card"><div class="int-ic" style="background:#FEF2F2">📅</div><div><div class="int-name">Google Calendar</div><div class="int-desc">Two-way booking sync</div></div><button class="int-status" data-int-name="Google Calendar" onclick="connectInt(this,'Google Calendar')" style="background:var(--ind-l);color:var(--ind)">+ Connect</button></div>
      <div class="int-card"><div class="int-ic" style="background:#EFF6FF">📆</div><div><div class="int-name">Outlook</div><div class="int-desc">Microsoft 365 sync</div></div><button class="int-status" data-int-name="Outlook" onclick="connectInt(this,'Outlook')" style="background:var(--ind-l);color:var(--ind)">+ Connect</button></div>
      <div class="int-card"><div class="int-ic" style="background:#FFF7ED">⚡</div><div><div class="int-name">Zapier</div><div class="int-desc">Workflow automation</div></div><button class="int-status" data-int-name="Zapier" onclick="connectInt(this,'Zapier')" style="background:var(--ind-l);color:var(--ind)">+ Connect</button></div>
    </div>
  </div>
  <div class="stsec" id="st-acct">
    <div class="sc"><div class="sc-title">Business Account</div>
      <div class="fgrp"><label>Business Name</label><input class="inp" value="Mike's Plumbing Co."/></div>
      <div class="fgrp"><label>Contact Email</label><input class="inp" value="mike@mikesplumbing.com"/></div>
      <div class="fgrp"><label>Phone Number</label><input class="inp" value="+1 (614) 555-0100"/></div>
      <div class="fgrp"><label>Time Zone</label><select class="inp"><option>America/New_York (EST)</option><option>America/Chicago (CST)</option><option>America/Los_Angeles (PST)</option></select></div>
      <button class="bpri" onclick="toast('Account saved ✓')">Save Account</button>
    </div>
  </div>
</x-client.portal-shell>
@endsection
