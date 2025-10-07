// admin/calender.js
let events = [];
const calenderEl = document.getElementById("calender");
const monthYearEl = document.getElementById("monthYear");
let currentDate = new Date();

function renderCalender(date = new Date()) {
  calenderEl.innerHTML = "";
  const year = date.getFullYear();
  const month = date.getMonth();
  const today = new Date();

  const totalDays = new Date(year, month + 1, 0).getDate();
  const firstDay = new Date(year, month, 1).getDay();

  monthYearEl.textContent = date.toLocaleDateString("en-US", { month: "long", year: "numeric" });

  const weekDays = ["Sun","Mon","Tue","Wed","Thu","Fri","Sat"];
  weekDays.forEach(day => {
    const el = document.createElement("div");
    el.className = "day-name";
    el.textContent = day;
    calenderEl.appendChild(el);
  });

  for (let i = 0; i < firstDay; i++) calenderEl.appendChild(document.createElement("div"));

  for (let d = 1; d <= totalDays; d++) {
    const dateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
    const cell = document.createElement("div");
    cell.className = "day";
    if (d === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
      cell.classList.add("today");
    }
    cell.innerHTML = `<div class="date-number">${d}</div>`;

    const dayEvents = events.filter(e => e.date === dateStr);
    dayEvents.forEach(e => {
      const ev = document.createElement("div");
      ev.className = "event";
      ev.textContent = `${e.title} (${e.start_time || ''}${e.start_time ? ' - ' : ''}${e.end_time || ''})`;
      ev.onclick = () => openModalForEdit(e);
      cell.appendChild(ev);
    });

    const addBtn = document.createElement("button");
    addBtn.textContent = "+";
    addBtn.className = "btn btn-sm btn-primary mt-2";
    addBtn.onclick = () => openModalForAdd(dateStr);
    cell.appendChild(addBtn);

    calenderEl.appendChild(cell);
  }
}

function openModalForAdd(dateStr) {
  $("#formAction").val("add");
  $("#eventId").val("");
  $("#eventName, #organiserName, #category, #eventType, #location, #description, #registrationLink").val("");
  $("#startDate, #endDate").val(dateStr);
  $("#startTime,#endTime").val("");
  $("#deleteEventBtn").hide();
  $("#eventModal").modal("show");
}

function openModalForEdit(e) {
  $("#formAction").val("edit");
  $("#eventId").val(e.id);
  const parts = e.title.split(" - ");
  $("#eventName").val(parts[0] || "");
  $("#organiserName").val(parts[1] || "");
  $("#category").val(e.category || "");
  $("#eventType").val(e.event_type || "");
  $("#location").val(e.location || "");
  $("#description").val(e.description || "");
  $("#registrationLink").val(e.registration_link || "");
  $("#startDate").val(e.start);
  $("#endDate").val(e.end);
  $("#startTime").val(e.start_time);
  $("#endTime").val(e.end_time);
  $("#deleteEventBtn").show();
  $("#eventModal").modal("show");
}

$("#eventForm").on("submit", function (ev) {
  ev.preventDefault();
  $.ajax({
    url: "calender.php",
    type: "POST",
    data: $(this).serialize(),
    success: function (res) {
      if (res && res.success) {
        showToast("✅ Event saved");
        $("#eventModal").modal("hide");
        fetchEvents();
      } else {
        showToast("⚠️ " + (res.error || "Unknown error"));
      }
    },
    error: function() { showToast("❌ Error saving event"); }
  });
});

$("#deleteEventBtn").on("click", function () {
  const id = $("#eventId").val();
  if (!id) return;
  if (!confirm('Delete event?')) return;
  $.post("calender.php", { action: "delete", event_id: id })
    .done(function(res){ showToast("🗑️ Deleted"); $("#eventModal").modal("hide"); fetchEvents(); })
    .fail(function(){ showToast("❌ Delete failed"); });
});

function fetchEvents() {
  $.getJSON("calender.php?action=fetch")
    .done(function(data){ events = data; renderCalender(currentDate); })
    .fail(function(){ showToast("Failed to load events."); });
}

function changeMonth(offset) {
  currentDate.setMonth(currentDate.getMonth() + offset);
  renderCalender(currentDate);
}

function showToast(msg) {
  const toast = $(`
    <div class="toast align-items-center text-bg-primary border-0" role="alert">
      <div class="d-flex">
        <div class="toast-body">${msg}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
  `);
  $("#toastContainer").append(toast);
  const bsToast = new bootstrap.Toast(toast[0]);
  bsToast.show();
}

setInterval(function(){ $("#clock").text(new Date().toLocaleTimeString()); }, 1000);
fetchEvents();
