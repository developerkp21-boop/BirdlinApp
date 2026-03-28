<script>
function setStatus(status) {
  ['ok', 'busy', 'off'].forEach((key) => {
    const element = document.getElementById('sp-' + key);

    if (element) {
      element.classList.remove('active', 'ok', 'busy', 'off');

      if (key === status) {
        element.classList.add('active', status);
      }
    }
  });

  toast(status === 'ok' ? 'Status: Online' : status === 'busy' ? 'Status: Busy' : 'Status: Offline');
}

let callInt = null;
let callSec = 0;

function showBanner() {
  const banner = document.getElementById('callBanner');

  if (banner) {
    banner.style.display = 'flex';
  }

  callSec = 0;
  clearInterval(callInt);
  callInt = setInterval(() => {
    callSec++;
    const minutes = String(Math.floor(callSec / 60)).padStart(2, '0');
    const seconds = String(callSec % 60).padStart(2, '0');
    const timer = document.getElementById('callTimer');

    if (timer) {
      timer.textContent = minutes + ':' + seconds;
    }
  }, 1000);
}

function dismissBanner() {
  const banner = document.getElementById('callBanner');

  if (banner) {
    banner.style.display = 'none';
  }

  clearInterval(callInt);
  toast('Call declined');
}

function openScript() {
  const scriptPanel = document.getElementById('scriptPanel');

  if (scriptPanel) {
    scriptPanel.scrollIntoView({ behavior: 'smooth' });
  }
}

function spTab(btn, id) {
  btn.closest('.sptab').querySelectorAll('button').forEach((button) => button.classList.remove('act'));
  btn.classList.add('act');
  ['tp-script', 'tp-faq', 'tp-instr', 'ws-script', 'ws-faq', 'ws-instr'].forEach((tabId) => {
    const element = document.getElementById(tabId);

    if (element) {
      element.style.display = tabId === id ? 'block' : 'none';
    }
  });
}

function toggleFaq(el) {
  const answer = el.nextElementSibling;

  if (answer) {
    answer.classList.toggle('open');
  }
}

function selDisp(btn) {
  document.querySelectorAll('.dbar .db').forEach((button) => button.classList.remove('sel'));
  btn.classList.add('sel');
}

function selectedDisposition() {
  const selected = document.querySelector('.dbar .db.sel');

  if (!selected) {
    return 'New';
  }

  const text = selected.textContent.toLowerCase();

  if (text.includes('book')) {
    return 'Booked';
  }

  if (text.includes('transfer')) {
    return 'Contacted';
  }

  if (text.includes('message')) {
    return 'Contacted';
  }

  if (text.includes('missed')) {
    return 'Lost';
  }

  return 'New';
}

function addAgentLeadAndCall(payload) {
  const initials = BirdlinUI.initials(payload.name || 'NA');
  const leadTable = document.querySelector('#agLeadTbl tbody');
  const callTable = document.querySelector('#callTable tbody');

  if (leadTable) {
    const leadRow = document.createElement('tr');
    const leadPill = payload.status === 'Booked' ? 'pg' : payload.status === 'Contacted' ? 'pa' : payload.status === 'Lost' ? 'pr' : 'pi';

    leadRow.innerHTML = `<td><div class="cr"><div class="av" style="background:#EEF2FF;color:#4F46E5">${initials}</div><div><div style="font-weight:500">${payload.name}</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">${payload.phone}</div></div></div></td><td>${payload.client}</td><td>${payload.service}</td><td style="font-size:12px;font-family:var(--mono)">${BirdlinUI.formatDateShort(payload.date)}</td><td><span class="pill ${leadPill}">${payload.status}</span></td><td style="font-size:12px;color:var(--g500)">${payload.notes || 'Saved from live call'}</td>`;
    leadTable.prepend(leadRow);
  }

  if (callTable) {
    const callRow = document.createElement('tr');
    const callPill = payload.status === 'Booked' ? 'pg' : payload.status === 'Contacted' ? 'pa' : payload.status === 'Lost' ? 'pr' : 'pb';

    callRow.innerHTML = `<td><div class="cr"><div class="av" style="background:#EEF2FF;color:#4F46E5">${initials}</div><div><div style="font-weight:500">${payload.name}</div><div style="font-size:11px;color:var(--g400)">${payload.phone}</div></div></div></td><td>${payload.client}</td><td style="font-family:var(--mono);font-size:12px">${new Date().toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' })}</td><td style="font-family:var(--mono);font-size:12px">${payload.duration || '2:10'}</td><td><span class="pill ${callPill}">${payload.status}</span></td><td style="font-size:12px;color:var(--g500)">${payload.notes || 'Live call logged'}</td>`;
    callTable.prepend(callRow);
  }
}

function submitLog() {
  const name = (document.getElementById('wsCallerName')?.value || document.getElementById('agCallerName')?.value || '').trim() || 'Unknown Caller';
  const phone = (document.getElementById('wsCallerPhone')?.value || document.getElementById('agCallerPhone')?.value || '').trim() || 'N/A';
  const service = (document.getElementById('wsCallerService')?.value || '').trim() || 'General Inquiry';
  const notes = (document.getElementById('wsCallerNotes')?.value || document.getElementById('agCallerNotes')?.value || '').trim();
  const status = selectedDisposition();
  const payload = { name, phone, service, notes, status, client: "Mike's Plumbing", date: new Date().toISOString().slice(0, 10) };

  addAgentLeadAndCall(payload);
  BirdlinStore.addAgentLead(payload);
  BirdlinStore.addAgentCall(payload);
  BirdlinStore.addUsageCalls(1);

  if (status === 'Booked') {
    const bookingPayload = { name, phone, service, client: "Mike's Plumbing", date: new Date(Date.now() + 86400000).toISOString().slice(0, 10), time: '14:00', status: 'Confirmed' };

    BirdlinStore.addAgentBooking(bookingPayload);
    addAgentBookingRow(bookingPayload);
  }

  BirdlinStore.addNotification({ title: `${status} call logged`, sub: `${name} • ${service}`, time: 'now' });
  BirdlinUI.appendTopNotification({ title: `${status} call logged`, sub: `${name} • ${service}`, time: 'now' });
  toast('Call logged, lead captured, and client feed updated');
}

function addAgentBookingRow(payload) {
  const bookingTable = document.querySelector('#agBookingTbl tbody');

  if (!bookingTable) {
    return;
  }

  const row = document.createElement('tr');

  row.innerHTML = `<td>${payload.client}</td><td><div style="font-weight:500">${payload.name}</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">${payload.phone}</div></td><td style="font-family:var(--mono);font-size:12px">${BirdlinUI.formatDateTime(payload.date, payload.time)}</td><td>${payload.service}</td><td><span class="pill pg">${payload.status || 'Confirmed'}</span></td>`;
  bookingTable.prepend(row);
}

function createAgentBookingFromModal() {
  const name = (document.getElementById('agBookName')?.value || '').trim();
  const phone = (document.getElementById('agBookPhone')?.value || '').trim();
  const client = document.getElementById('agBookClient')?.value || "Mike's Plumbing Co.";
  const service = (document.getElementById('agBookService')?.value || '').trim();
  const date = document.getElementById('agBookDate')?.value;
  const time = document.getElementById('agBookTime')?.value || '09:00';

  if (!name || !date) {
    toast('Customer name and date are required');
    return;
  }

  const bookingPayload = { name, phone: phone || 'N/A', client, service: service || 'General Service', date, time, status: 'Confirmed' };

  addAgentBookingRow(bookingPayload);
  BirdlinStore.addAgentBooking(bookingPayload);
  BirdlinStore.addNotification({ title: 'Booking created', sub: `${name} • ${client} • ${BirdlinUI.formatDateTime(date, time)}`, time: 'now' });
  BirdlinUI.appendTopNotification({ title: 'Booking created', sub: `${name} • ${client}`, time: 'now' });
  closeModal('bookingModal');
  toast('Booking created and synced to client view');
}

let wsInt = null;
let wsSec = 0;
let wsMuted = false;
let wsHeld = false;

function startWsTimer() {
  if (wsInt) {
    return;
  }

  wsInt = setInterval(() => {
    wsSec++;
    const minutes = String(Math.floor(wsSec / 60)).padStart(2, '0');
    const seconds = String(wsSec % 60).padStart(2, '0');
    const timer = document.getElementById('wsTimer');

    if (timer) {
      timer.textContent = minutes + ':' + seconds;
    }
  }, 1000);

  const liveTag = document.getElementById('wsLive');

  if (liveTag) {
    liveTag.style.display = 'inline-flex';
  }
}

function toggleMute() {
  wsMuted = !wsMuted;
  const button = document.getElementById('muteBtn');

  if (button) {
    button.querySelector('span').textContent = wsMuted ? '🔇' : '🎙';
    button.children[1].textContent = wsMuted ? 'Unmute' : 'Mute';
    button.style.background = wsMuted ? 'var(--red-l)' : '';
    button.style.borderColor = wsMuted ? '#FECACA' : '';
  }

  toast(wsMuted ? 'Microphone muted' : 'Microphone active');
}

function toggleHold() {
  wsHeld = !wsHeld;
  const button = document.getElementById('holdBtn');

  if (button) {
    button.querySelector('span').textContent = wsHeld ? '▶' : '⏸';
    button.children[1].textContent = wsHeld ? 'Resume' : 'Hold';
    button.style.background = wsHeld ? 'var(--amb-l)' : '';
    button.style.borderColor = wsHeld ? '#FDE68A' : '';
  }

  toast(wsHeld ? 'Call on hold — caller hears hold music' : 'Resumed call');
}

function endCall() {
  clearInterval(wsInt);
  wsInt = null;
  wsSec = 0;
  const timer = document.getElementById('wsTimer');

  if (timer) {
    timer.textContent = '00:00';
  }

  const liveTag = document.getElementById('wsLive');

  if (liveTag) {
    liveTag.style.display = 'none';
  }

  toast('Call ended — please log disposition ✓');
  window.location.href = '{{ route('agent.dashboard') }}';
}

function answerCall() {
  dismissBanner();
  startWsTimer();
  window.location.href = '{{ route('agent.workspace') }}';
}

document.addEventListener('DOMContentLoaded', () => {
  const state = BirdlinStore.getState();
  state.custom.agentLeads.forEach(addAgentLeadAndCall);
  state.custom.agentBookings.forEach(addAgentBookingRow);
});
</script>
