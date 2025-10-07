// calenderView.js (public)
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
      ev.onclick = () => showEventDetails(e);
      cell.appendChild(ev);
    });

    calenderEl.appendChild(cell);
  }
}

function showEventDetails(e) {
  const modalBody = document.getElementById('eventDetails');
  modalBody.innerHTML = `
    <h4>${e.title}</h4>
    <p><strong>Date:</strong> ${e.date} ${e.start_time ? ' | ' + e.start_time + ' - ' + e.end_time : ''}</p>
    <p><strong>Location:</strong> ${e.location || 'N/A'}</p>
    <p>${e.description || ''}</p>
    ${e.registration_link ? `<p><a href="${e.registration_link}" target="_blank">Register / More info</a></p>` : ''}
    ${e.contact_info ? `<p><small>Contact: ${e.contact_info}</small></p>` : ''}
  `;
  const bsModal = new bootstrap.Modal(document.getElementById('eventModal'));
  bsModal.show();
}

function fetchEvents() {
  $.getJSON("calender.php?action=fetch")
    .done(function(data){ events = data; renderCalender(currentDate); })
    .fail(function(){ console.error('Failed to load events.'); });
}

function changeMonth(offset) {
  currentDate.setMonth(currentDate.getMonth() + offset);
  renderCalender(currentDate);
}

fetchEvents();
