<div class="modal-bg" id="onboardModal">
  <div class="modal">
    <div class="modal-hd"><span class="modal-title">🏢 Onboard New Client</span><button class="modal-close" onclick="closeModal('onboardModal')">✕</button></div>
    <div class="modal-body">
      <div class="fg2">
        <div><div class="flbl">Business Name</div><input id="adClientName" class="inp" placeholder="e.g. Smith HVAC Services"/></div>
        <div><div class="flbl">Industry</div><select id="adClientIndustry" class="inp"><option>Plumbing</option><option>HVAC</option><option>Roofing</option><option>Electrical</option><option>Cleaning</option><option>Property Mgmt</option><option>Other</option></select></div>
      </div>
      <div class="fg2">
        <div><div class="flbl">Contact Name</div><input id="adClientContact" class="inp" placeholder="e.g. John Smith"/></div>
        <div><div class="flbl">Phone Number</div><input id="adClientPhone" class="inp" placeholder="+1 (000) 000-0000" style="font-family:var(--mono)"/></div>
      </div>
      <div class="fg2">
        <div><div class="flbl">Email Address</div><input id="adClientEmail" class="inp" type="email" placeholder="john@business.com"/></div>
        <div><div class="flbl">Plan</div><select id="adClientPlan" class="inp"><option>Starter — $299/mo (40 calls)</option><option>Growth — $549/mo (100 calls)</option><option>Enterprise — Custom</option></select></div>
      </div>
      <div><div class="flbl">City / State</div><input id="adClientCity" class="inp" placeholder="e.g. Columbus, OH"/></div>
    </div>
    <div class="modal-foot">
      <button class="bout" onclick="closeModal('onboardModal')">Cancel</button>
      <button class="bpri" onclick="onboardClient()">Onboard Client</button>
    </div>
  </div>
</div>

<div class="modal-bg" id="addAgentModal">
  <div class="modal">
    <div class="modal-hd"><span class="modal-title">👤 Add New Agent</span><button class="modal-close" onclick="closeModal('addAgentModal')">✕</button></div>
    <div class="modal-body">
      <div class="fg2">
        <div><div class="flbl">Full Name</div><input id="adAgentName" class="inp" placeholder="e.g. Maria Rodriguez"/></div>
        <div><div class="flbl">Email</div><input id="adAgentEmail" class="inp" type="email" placeholder="maria@birdlin.io"/></div>
      </div>
      <div class="fg2">
        <div><div class="flbl">Shift</div><select id="adAgentShift" class="inp"><option>6am – 2pm</option><option>2pm – 10pm</option><option>10pm – 6am</option><option>Flexible</option></select></div>
        <div><div class="flbl">Skills</div><select id="adAgentSkills" class="inp"><option>General</option><option>Plumbing</option><option>HVAC</option><option>Property</option></select></div>
      </div>
    </div>
    <div class="modal-foot">
      <button class="bout" onclick="closeModal('addAgentModal')">Cancel</button>
      <button class="bpri" onclick="addAdminAgent()">Add Agent</button>
    </div>
  </div>
</div>
