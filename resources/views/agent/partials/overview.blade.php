<div class="ca" id="callBanner" style="display:none">
  <div class="cri"><svg viewBox="0 0 24 24"><path d="M6.6 10.8c1.4 2.8 3.8 5.1 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1-9.4 0-17-7.6-17-17 0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1L6.6 10.8z"/></svg></div>
  <div class="cai">
    <div class="cbn">Incoming call — Mike's Plumbing Co.</div>
    <div class="ccn">+1 (614) 555-0182 · Unknown caller · Plumbing</div>
    <div class="ctimer" id="callTimer">00:00</div>
  </div>
  <div class="cact">
    <button class="bscr" onclick="openScript()">📄 View Script</button>
    <button class="bdec" onclick="dismissBanner()">Decline</button>
    <button class="bans" onclick="answerCall()">Answer Call</button>
  </div>
</div>

<div class="mg">
  <div class="mcard mi1"><div class="mic" style="background:#EEF2FF"><svg viewBox="0 0 20 20" fill="#4F46E5"><path d="M2 3a1 1 0 011-1h14a1 1 0 011 1v14a1 1 0 01-1 1H3a1 1 0 01-1-1V3z"/></svg></div><div class="ml">Calls Today</div><div class="mv">14</div><div class="mch cup">↑ 3 vs yesterday</div></div>
  <div class="mcard mi2"><div class="mic" style="background:#DCFCE7"><svg viewBox="0 0 20 20" fill="#16A34A"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg></div><div class="ml">Bookings</div><div class="mv">9</div><div class="mch cup">64% booking rate</div></div>
  <div class="mcard mi3"><div class="mic" style="background:#FEF3C7"><svg viewBox="0 0 20 20" fill="#D97706"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"/></svg></div><div class="ml">Avg Handle</div><div class="mv">2:34</div><div class="mch cne">On target</div></div>
  <div class="mcard mi4"><div class="mic" style="background:#ECFEFF"><svg viewBox="0 0 20 20" fill="#0891B2"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/></svg></div><div class="ml">Clients on Shift</div><div class="mv">6</div><div class="mch cup">All active</div></div>
</div>

<div class="g2">
  <div class="card">
    <div class="ch"><span class="ct">Recent Calls</span><a style="font-size:12px;color:var(--ind);font-weight:600;cursor:pointer" href="{{ route('agent.calls') }}">View all →</a></div>
    <table class="dt">
      <thead><tr><th>Caller</th><th>Client</th><th>Time</th><th>Dur.</th><th>Status</th></tr></thead>
      <tbody>
        <tr><td><div class="cr"><div class="av" style="background:#DCFCE7;color:#16A34A">JH</div><div><div style="font-weight:500">James Hartwell</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0391</div></div></div></td><td>Smith HVAC</td><td style="font-family:var(--mono);font-size:12px">11:42 AM</td><td style="font-family:var(--mono);font-size:12px">3:12</td><td><span class="pill pg">Booked</span></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#FFF7ED;color:#D97706">LP</div><div><div style="font-weight:500">Linda Park</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0821</div></div></div></td><td>Mike's Plumbing</td><td style="font-family:var(--mono);font-size:12px">11:29 AM</td><td style="font-family:var(--mono);font-size:12px">1:05</td><td><span class="pill pa">Transferred</span></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#EFF6FF;color:#2563EB">TB</div><div><div style="font-weight:500">Tom Briggs</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-0147</div></div></div></td><td>Capitol Roofing</td><td style="font-family:var(--mono);font-size:12px">11:14 AM</td><td style="font-family:var(--mono);font-size:12px">2:47</td><td><span class="pill pb">Message</span></td></tr>
        <tr><td><div class="cr"><div class="av" style="background:#FEF2F2;color:#DC2626">??</div><div><div style="font-weight:500">Unknown</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">+1 614-555-????</div></div></div></td><td>Clean &amp; Shine</td><td style="font-family:var(--mono);font-size:12px">10:33 AM</td><td style="font-family:var(--mono);font-size:12px">0:00</td><td><span class="pill pr">Missed</span></td></tr>
      </tbody>
    </table>
  </div>
  <div class="sp" id="scriptPanel">
    <div class="sph">
      <div class="spht">Mike's Plumbing Co.</div>
      <div class="sphs">Growth Plan · Active script</div>
      <div class="sptab">
        <button class="act" onclick="spTab(this,'tp-script')">Script</button>
        <button onclick="spTab(this,'tp-faq')">FAQs</button>
        <button onclick="spTab(this,'tp-instr')">Instructions</button>
      </div>
    </div>
    <div id="tp-script">
      <div class="ss"><div class="sn" style="background:#EEF2FF;color:#4F46E5">1</div><div class="st"><strong>Greet</strong>"Thank you for calling Mike's Plumbing, this is [your name], how can I help?"</div></div>
      <div class="ss"><div class="sn" style="background:#DCFCE7;color:#16A34A">2</div><div class="st"><strong>Capture Info</strong>Full name · Callback number · Email · Service type</div></div>
      <div class="ss"><div class="sn" style="background:#FFF7ED;color:#D97706">3</div><div class="st"><strong>Urgency Check</strong>Emergency → Transfer Mike: (614) 555-0100</div></div>
      <div class="ss"><div class="sn" style="background:#EFF6FF;color:#2563EB">4</div><div class="st"><strong>Book Appointment</strong>Check calendar · Confirm slot · Repeat time aloud</div></div>
      <div class="ss"><div class="sn" style="background:#F5F3FF;color:#7C3AED">5</div><div class="st"><strong>Close</strong>"Is there anything else I can help you with today?"</div></div>
    </div>
    <div id="tp-faq" style="display:none">
      <div class="faq-q" onclick="toggleFaq(this)">Service area? <span>▾</span></div>
      <div class="faq-a">Greater Columbus, 30mi radius. Outlying areas may have additional mileage charges.</div>
      <div class="faq-q" onclick="toggleFaq(this)">After-hours emergency? <span>▾</span></div>
      <div class="faq-a">Transfer to Mike directly: (614) 555-0100.</div>
      <div class="faq-q" onclick="toggleFaq(this)">Pricing quotes? <span>▾</span></div>
      <div class="faq-a">Do not quote — "Mike will discuss on-site." Service call starts at $85.</div>
      <div class="faq-q" onclick="toggleFaq(this)">Warranty on work? <span>▾</span></div>
      <div class="faq-a">12-month workmanship guarantee. Parts carry manufacturer warranty.</div>
    </div>
    <div id="tp-instr" style="display:none">
      <div class="ai"><div class="ad" style="background:var(--amb-m)"></div><div class="ac"><div class="at">⚠️ Never quote prices</div><div class="as">Always say "Mike will discuss on-site"</div></div></div>
      <div class="ai"><div class="ad" style="background:var(--ind)"></div><div class="ac"><div class="at">📍 Always capture address</div><div class="as">Required before creating any booking</div></div></div>
      <div class="ai"><div class="ad" style="background:var(--red-m)"></div><div class="ac"><div class="at">🚨 Gas leaks / water damage</div><div class="as">Direct to turn off main + call 911 if safety risk</div></div></div>
    </div>
  </div>
</div>

<div class="card" style="margin-top:16px"><div class="cb">
  <div class="sl">Log Current Call</div>
  <div class="fl2">
    <div><div class="flbl">Caller Name</div><input id="agCallerName" class="inp" placeholder="e.g. James Hartwell"/></div>
    <div><div class="flbl">Phone Number</div><input id="agCallerPhone" class="inp" placeholder="+1 (000) 000-0000" style="font-family:var(--mono)"/></div>
  </div>
  <div style="margin-bottom:10px"><div class="flbl">Notes</div><textarea id="agCallerNotes" class="txta" placeholder="Service needed, urgency, key details..."></textarea></div>
  <div class="sl">Disposition</div>
  <div class="dbar">
    <button class="db" style="background:#DCFCE7;color:#15803D;border-color:#BBF7D0" onclick="selDisp(this)">✓ Booked</button>
    <button class="db" style="background:#FFF7ED;color:#C2410C;border-color:#FED7AA" onclick="selDisp(this)">→ Transferred</button>
    <button class="db" style="background:#EFF6FF;color:#1D4ED8;border-color:#BFDBFE" onclick="selDisp(this)">✉ Message</button>
    <button class="db" style="background:#FEF2F2;color:#B91C1C;border-color:#FECACA" onclick="selDisp(this)">✕ Missed</button>
    <button class="db" style="background:#F5F3FF;color:#6D28D9;border-color:#DDD6FE" onclick="selDisp(this)">✓ Resolved</button>
  </div>
  <div style="margin-top:12px;display:flex;gap:8px">
    <button class="bpri" onclick="submitLog()">Save &amp; Log Call</button>
    <button class="bout">Clear</button>
  </div>
</div></div>
