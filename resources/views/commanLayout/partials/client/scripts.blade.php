<script>
window.onNav = (id) => {
  if (id === 'analytics') {
    setTimeout(renderCharts, 80);
  }
};

function connectInt(btn, name) {
  BirdlinStore.setIntegration(name, true);
  syncIntegrationButtons();
  BirdlinStore.addNotification({ title: `${name} connected`, sub: 'Integration is now active', time: 'now' });
  BirdlinUI.appendTopNotification({ title: `${name} connected`, sub: 'Integration is now active', time: 'now' });
  toast(name + ' connected and saved');
}

function syncIntegrationButtons() {
  const state = BirdlinStore.getState();
  document.querySelectorAll('[data-int-name]').forEach((btn) => {
    const name = btn.getAttribute('data-int-name');
    const isConnected = Boolean(state.custom.integrations[name]);
    btn.textContent = isConnected ? '✓ Connected' : '+ Connect';
    btn.style.background = isConnected ? 'var(--grn-l)' : 'var(--ind-l)';
    btn.style.color = isConnected ? 'var(--grn)' : 'var(--ind)';
  });
}

function renderBillingFromUsage() {
  const state = BirdlinStore.getState();
  const used = state.usage.callsUsed || 0;
  const limit = state.usage.callLimit || 100;
  const overageCalls = Math.max(0, used - limit);
  const overageCost = overageCalls * 6.5;
  const totalDue = 563 + overageCost;
  const pct = Math.min(100, Math.round((used / limit) * 100));
  const callsUsedEl = document.getElementById('clCallsUsed');
  const callsBarEl = document.getElementById('clCallsBar');
  const overageCallsEl = document.getElementById('clOverageCalls');
  const overageCostEl = document.getElementById('clOverageCost');
  const totalDueEl = document.getElementById('clTotalDue');

  if (callsUsedEl) {
    callsUsedEl.textContent = `${used}/${limit}`;
  }

  const usageHintEl = document.getElementById('clUsageHint');

  if (usageHintEl) {
    usageHintEl.textContent = `${used} of ${limit} calls used this cycle`;
  }

  if (callsBarEl) {
    callsBarEl.style.width = `${pct}%`;
  }

  if (overageCallsEl) {
    overageCallsEl.textContent = String(overageCalls);
  }

  if (overageCostEl) {
    overageCostEl.textContent = `$${overageCost.toFixed(2)}`;
    overageCostEl.style.color = overageCalls > 0 ? 'var(--red)' : 'var(--grn)';
  }

  if (totalDueEl) {
    totalDueEl.textContent = `$${totalDue.toFixed(2)}`;
  }
}

function appendClientBookingRow(booking) {
  const table = document.querySelector('#clientBookingTbl tbody');

  if (!table) {
    return;
  }

  const initials = BirdlinUI.initials(booking.name || 'NA');
  const row = document.createElement('tr');

  row.innerHTML = `<td><div class="cr"><div class="av" style="background:#DCFCE7;color:#16A34A">${initials}</div><div><div style="font-weight:500">${booking.name}</div><div style="font-size:11px;color:var(--g400);font-family:var(--mono)">${booking.phone || 'N/A'}</div></div></div></td><td style="font-family:var(--mono);font-size:12px">${BirdlinUI.formatDateTime(booking.date, booking.time)}</td><td>${booking.service || 'General Service'}</td><td style="font-size:12px;color:var(--g500)">${booking.agent || 'Maria R.'}</td><td><span class="pill pg">${booking.status || 'Confirmed'}</span></td>`;
  table.prepend(row);
}

function addClientBooking() {
  const name = (document.getElementById('clBookName')?.value || '').trim();
  const phone = (document.getElementById('clBookPhone')?.value || '').trim();
  const service = (document.getElementById('clBookService')?.value || '').trim();
  const agent = document.getElementById('clBookAgent')?.value || 'Maria R.';
  const date = document.getElementById('clBookDate')?.value;
  const time = document.getElementById('clBookTime')?.value || '09:00';
  const notes = (document.getElementById('clBookNotes')?.value || '').trim();

  if (!name || !date) {
    toast('Customer name and date are required');
    return;
  }

  const booking = {
    name,
    phone: phone || 'N/A',
    service: service || 'General Service',
    agent,
    date,
    time,
    notes,
    status: 'Confirmed',
  };

  appendClientBookingRow(booking);
  BirdlinStore.addClientBooking(booking);
  BirdlinStore.addUsageCalls(1);
  BirdlinStore.addNotification({ title: 'Booking added', sub: `${name} • ${service || 'General Service'}`, time: 'now' });
  BirdlinUI.appendTopNotification({ title: 'Booking added', sub: `${name} • ${service || 'General Service'}`, time: 'now' });
  renderBillingFromUsage();
  closeModal('bookingModal');
  toast('Booking added and usage updated');
}

function bootstrapClientStoreUI() {
  syncIntegrationButtons();
  renderBillingFromUsage();

  const state = BirdlinStore.getState();

  state.custom.clientBookings.forEach(appendClientBookingRow);
}

let chartsRendered = false;

function renderCharts() {
  if (chartsRendered) {
    return;
  }

  if (typeof Chart === 'undefined') {
    toast('Analytics library unavailable. Please check internet/CDN.');
    return;
  }

  chartsRendered = true;

  const days = Array.from({ length: 25 }, (_, i) => 'Mar ' + (i + 1));
  const calls = [4, 6, 3, 5, 8, 7, 4, 6, 9, 5, 7, 8, 3, 6, 4, 7, 9, 6, 5, 8, 7, 4, 6, 5, 3];

  const lineCtx = document.getElementById('lineChart');

  if (lineCtx) {
    new Chart(lineCtx, {
      type: 'line',
      data: {
        labels: days,
        datasets: [{
          label: 'Calls',
          data: calls,
          borderColor: '#4F46E5',
          backgroundColor: 'rgba(79,70,229,.1)',
          borderWidth: 2.5,
          pointRadius: 3,
          tension: 0.4,
          fill: true,
        }],
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          x: { grid: { display: false }, ticks: { color: '#9CA3AF', font: { size: 10 }, maxTicksLimit: 8 } },
          y: { grid: { color: 'rgba(0,0,0,.04)' }, ticks: { color: '#9CA3AF', font: { size: 10 } } },
        },
      },
    });
  }

  const donutCtx = document.getElementById('donutChart');

  if (donutCtx) {
    new Chart(donutCtx, {
      type: 'doughnut',
      data: {
        labels: ['Booked', 'Transferred', 'Message', 'Missed'],
        datasets: [{
          data: [21, 5, 4, 2],
          backgroundColor: ['#16A34A', '#D97706', '#2563EB', '#DC2626'],
          borderWidth: 0,
          hoverOffset: 6,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { color: '#6B7280', font: { size: 11 }, padding: 12 } } },
        cutout: '68%',
      },
    });
  }
}

document.addEventListener('DOMContentLoaded', bootstrapClientStoreUI);
</script>
