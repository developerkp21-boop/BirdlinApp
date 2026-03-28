<script>
function appendAdminClientRow(client) {
  const table = document.querySelector('#clientsTbl tbody');

  if (!table) {
    return;
  }

  const initials = BirdlinUI.initials(client.name || 'NC');
  const monthly = client.plan.includes('Growth') ? '$549' : '$299';
  const row = document.createElement('tr');

  row.innerHTML = `<td><div class="cr"><div class="av" style="background:linear-gradient(135deg,#0891B2,#4F46E5);color:#fff;font-size:10px;border-radius:8px">${initials}</div><div><div style="font-weight:600">${client.name}</div><div style="font-size:11px;color:var(--g400)">${client.city || 'Columbus, OH'} · ${client.email || '-'}</div></div></div></td><td><span class="pill ${client.plan.includes('Growth') ? 'pi' : 'pg'}">${client.plan.includes('Growth') ? 'Growth' : 'Starter'}</span></td><td style="font-family:var(--mono);font-size:12.5px">${monthly}</td><td style="font-family:var(--mono);font-size:12px">0/${client.plan.includes('Growth') ? '100' : '40'}</td><td><span class="pill pg">Active</span></td><td><button class="bout" style="font-size:11px;padding:4px 10px" onclick="toast('Viewing client…')">View</button></td>`;
  table.prepend(row);
  syncAdminCounts();
}

function appendAdminAgentRow(agent) {
  const table = document.querySelector('#agentsTbl tbody');

  if (!table) {
    return;
  }

  const initials = BirdlinUI.initials(agent.name || 'NA');
  const row = document.createElement('tr');

  row.innerHTML = `<td><div class="cr"><div class="av avc" style="background:linear-gradient(135deg,#16A34A,#0891B2);color:#fff">${initials}</div><div><div style="font-weight:600">${agent.name}</div><div style="font-size:11px;color:var(--g400)">${agent.email || '-'} · ${agent.skills || 'General'}</div></div></div></td><td style="font-size:12px;color:var(--g500)">${agent.shift || 'Flexible'}</td><td style="font-family:var(--mono)">0</td><td><span class="pill pa">0 booked</span></td><td style="font-family:var(--mono);font-size:12px">--:--</td><td><span class="pill pa">N/A</span></td><td><span class="pill pg">On shift</span></td>`;
  table.prepend(row);
  syncAdminCounts();
}

function syncAdminCounts() {
  const clientCount = document.querySelectorAll('#clientsTbl tbody tr').length;
  const agentCount = document.querySelectorAll('#agentsTbl tbody tr').length;
  const clientBadge = document.getElementById('adminClientCountBadge');
  const agentBadge = document.getElementById('adminAgentCountBadge');

  if (clientBadge) {
    clientBadge.textContent = String(clientCount);
  }

  if (agentBadge) {
    agentBadge.textContent = String(agentCount);
  }
}

function onboardClient() {
  const name = (document.getElementById('adClientName')?.value || '').trim();
  const industry = document.getElementById('adClientIndustry')?.value || 'General';
  const email = (document.getElementById('adClientEmail')?.value || '').trim();
  const contact = (document.getElementById('adClientContact')?.value || '').trim();
  const city = (document.getElementById('adClientCity')?.value || '').trim();
  const plan = document.getElementById('adClientPlan')?.value || 'Starter';

  if (!name) {
    toast('Business name is required');
    return;
  }

  const payload = { name, industry, email, contact, city, plan };

  appendAdminClientRow(payload);
  BirdlinStore.addAdminClient(payload);
  BirdlinStore.addNotification({ title: 'New client onboarded', sub: `${name} • ${plan}`, time: 'now' });
  BirdlinUI.appendTopNotification({ title: 'New client onboarded', sub: `${name} • ${plan}`, time: 'now' });
  closeModal('onboardModal');
  toast('Client onboarded and platform list updated');
}

function addAdminAgent() {
  const name = (document.getElementById('adAgentName')?.value || '').trim();
  const email = (document.getElementById('adAgentEmail')?.value || '').trim();
  const shift = document.getElementById('adAgentShift')?.value || 'Flexible';
  const skills = document.getElementById('adAgentSkills')?.value || 'General';

  if (!name) {
    toast('Agent name is required');
    return;
  }

  const payload = { name, email, shift, skills };

  appendAdminAgentRow(payload);
  BirdlinStore.addAdminAgent(payload);
  BirdlinStore.addNotification({ title: 'Agent added', sub: `${name} • ${shift}`, time: 'now' });
  BirdlinUI.appendTopNotification({ title: 'Agent added', sub: `${name} • ${shift}`, time: 'now' });
  closeModal('addAgentModal');
  toast('Agent added to roster');
}

document.addEventListener('DOMContentLoaded', () => {
  const state = BirdlinStore.getState();
  state.custom.adminClients.forEach(appendAdminClientRow);
  state.custom.adminAgents.forEach(appendAdminAgentRow);
  syncAdminCounts();
});
</script>
