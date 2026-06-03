// assets/js/queue.js
async function refreshQueue() {
    const res  = await fetch('/triage/api/get_queue.php');
    const rows = await res.json();
    const tbody = document.getElementById('queueBody');
    tbody.innerHTML = '';

    const colour = { Emergency: 'table-danger', Priority: 'table-warning', Queue: 'table-success' };

    rows.forEach(r => {
        const tr = document.createElement('tr');
        tr.className = colour[r.priority_level] || '';
        tr.innerHTML = `
          <td><strong>${r.token_number}</strong></td>
          <td>${r.full_name}</td>
          <td>${r.patient_no}</td>
          <td><span class="badge bg-${r.priority_level==='Emergency'?'danger':r.priority_level==='Priority'?'warning text-dark':'success'}">
              ${r.priority_level}</span></td>
          <td>${parseFloat(r.fuzzy_score).toFixed(1)}</td>
          <td>${new Date(r.visit_date).toLocaleTimeString()}</td>
        `;
        tbody.appendChild(tr);
    });
}

refreshQueue();
setInterval(refreshQueue, 10000);  // Auto-refresh every 10 seconds

