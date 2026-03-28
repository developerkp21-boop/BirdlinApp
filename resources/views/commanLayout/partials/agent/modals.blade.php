<div class="modal-bg" id="bookingModal">
  <div class="modal">
    <div class="modal-hd"><span class="modal-title">📅 New Booking</span><button class="modal-close" onclick="closeModal('bookingModal')">✕</button></div>
    <div class="modal-body">
      <div class="fg2">
        <div><div class="flbl">Customer Name</div><input id="agBookName" class="inp" placeholder="e.g. James Hartwell"/></div>
        <div><div class="flbl">Phone Number</div><input id="agBookPhone" class="inp" placeholder="+1 (000) 000-0000" style="font-family:var(--mono)"/></div>
      </div>
      <div class="fg2">
        <div><div class="flbl">Client / Business</div><select id="agBookClient" class="inp"><option>Mike's Plumbing Co.</option><option>Smith HVAC</option><option>Capitol Roofing</option><option>Clean &amp; Shine</option></select></div>
        <div><div class="flbl">Service Type</div><input id="agBookService" class="inp" placeholder="e.g. Drain Repair"/></div>
      </div>
      <div class="fg2">
        <div><div class="flbl">Date</div><input id="agBookDate" class="inp" type="date"/></div>
        <div><div class="flbl">Time</div><input id="agBookTime" class="inp" type="time" value="09:00"/></div>
      </div>
      <div style="margin-bottom:12px"><div class="flbl">Notes</div><textarea id="agBookNotes" class="txta" placeholder="Special instructions or service details…"></textarea></div>
    </div>
    <div class="modal-foot"><button class="bout" onclick="closeModal('bookingModal')">Cancel</button><button class="bpri" onclick="createAgentBookingFromModal()">Create Booking</button></div>
  </div>
</div>
