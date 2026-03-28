<div class="modal-bg" id="bookingModal">
  <div class="modal">
    <div class="modal-hd"><span class="modal-title">📅 Add Booking</span><button class="modal-close" onclick="closeModal('bookingModal')">✕</button></div>
    <div class="modal-body">
      <div class="fg2"><div><div class="flbl">Customer Name</div><input id="clBookName" class="inp" placeholder="e.g. James Hartwell"/></div><div><div class="flbl">Phone Number</div><input id="clBookPhone" class="inp" placeholder="+1 (000) 000-0000" style="font-family:var(--mono)"/></div></div>
      <div class="fg2"><div><div class="flbl">Service Type</div><input id="clBookService" class="inp" placeholder="e.g. Drain Repair"/></div><div><div class="flbl">Assigned Agent</div><select id="clBookAgent" class="inp"><option>Maria R.</option><option>Jay C.</option><option>Rica A.</option></select></div></div>
      <div class="fg2"><div><div class="flbl">Date</div><input id="clBookDate" class="inp" type="date"/></div><div><div class="flbl">Time</div><input id="clBookTime" class="inp" type="time" value="09:00"/></div></div>
      <div><div class="flbl">Notes</div><textarea id="clBookNotes" class="inp" style="resize:vertical;min-height:64px" placeholder="Service details…"></textarea></div>
    </div>
    <div class="modal-foot"><button class="bout" onclick="closeModal('bookingModal')">Cancel</button><button class="bpri" onclick="addClientBooking()">Add Booking</button></div>
  </div>
</div>
