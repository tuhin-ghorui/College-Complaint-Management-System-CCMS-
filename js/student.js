document.addEventListener('DOMContentLoaded', function () {
    // --- Tab Switching ---
    const tabs = document.querySelectorAll('.tabs .tab');
    const submitTab = document.getElementById('submitTab');
    const complaintsTab = document.getElementById('complaintsTab');

    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const tabTarget = this.getAttribute('data-tab');
            if (tabTarget === 'submit') {
                if (submitTab) submitTab.classList.add('active');
                if (complaintsTab) complaintsTab.classList.remove('active');
            } else if (tabTarget === 'mycomplaints') {
                if (complaintsTab) complaintsTab.classList.add('active');
                if (submitTab) submitTab.classList.remove('active');
                loadComplaints();
            }
        });
    });

    // --- Complaint Submission ---
    const complaintForm = document.getElementById('complaintForm');
    if (complaintForm) {
        complaintForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(complaintForm);
            formData.append('action', 'submit_complaint');

            fetch('server.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert('Complaint submitted successfully!');
                    complaintForm.reset();
                    // Switch to complaints tab and reload
                    const myComplaintsTabBtn = document.querySelector('.tab[data-tab="mycomplaints"]');
                    if (myComplaintsTabBtn) myComplaintsTabBtn.click();
                } else {
                    alert(data.message || 'Failed to submit complaint.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while submitting complaint.');
            });
        });
    }

    // --- Fetch and Render Complaints ---
    let cachedComplaints = [];

    function loadComplaints() {
        fetch('server.php?action=fetch_complaints')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    cachedComplaints = data.complaints;
                    renderComplaints(cachedComplaints);
                } else {
                    console.error(data.message);
                }
            })
            .catch(err => console.error('Error fetching complaints:', err));
    }

    function renderComplaints(complaints) {
        const listContainer = document.getElementById('complaintsList');
        if (!listContainer) return;

        const searchVal = document.getElementById('searchComplaints')?.value.toLowerCase() || '';
        const statusVal = document.getElementById('filterStatus')?.value.toLowerCase() || '';
        const categoryVal = document.getElementById('filterCategory')?.value.toLowerCase() || '';

        const filtered = complaints.filter(c => {
            const matchesSearch = c.title.toLowerCase().includes(searchVal) || c.description.toLowerCase().includes(searchVal);
            const matchesStatus = statusVal === '' || c.status.toLowerCase() === statusVal;
            const matchesCategory = categoryVal === '' || c.category.toLowerCase() === categoryVal;
            return matchesSearch && matchesStatus && matchesCategory;
        });

        if (filtered.length === 0) {
            listContainer.innerHTML = '<p class="no-complaints">No complaints found matching your criteria.</p>';
            return;
        }

        listContainer.innerHTML = filtered.map(c => `
            <div class="complaint-card-item" style="background:#fff; border:1px solid #E5E7EB; border-radius:8px; padding:20px; margin-bottom:15px;">
                <div style="display:flex; justify-between; align-items:center; margin-bottom:10px;">
                    <h4 style="margin:0; font-size:18px; color:#1F2937;">${escapeHtml(c.title)}</h4>
                    <span class="badge badge-${c.status.toLowerCase()}" style="padding:4px 12px; border-radius:12px; font-size:12px; font-weight:600; text-transform:capitalize; background:${getStatusBg(c.status)}; color:${getStatusColor(c.status)};">${escapeHtml(c.status)}</span>
                </div>
                <p style="color:#4B5563; font-size:14px; margin-bottom:12px; line-height:1.5;">${escapeHtml(c.description)}</p>
                <div style="display:flex; gap:15px; font-size:12px; color:#6B7280;">
                    <span><strong>Category:</strong> ${escapeHtml(c.category)}</span>
                    <span><strong>Priority:</strong> ${escapeHtml(c.priority)}</span>
                    <span><strong>Date:</strong> ${escapeHtml(c.created_at)}</span>
                    ${c.is_anonymous == 1 ? '<span style="color:#EF4444;">(Submitted Anonymously)</span>' : ''}
                </div>
            </div>
        `).join('');
    }

    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>"']/g, function (m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
        });
    }

    function getStatusBg(status) {
        switch (status.toLowerCase()) {
            case 'pending': return '#FEF3C7';
            case 'in_progress':
            case 'in-progress': return '#DBEAFE';
            case 'resolved': return '#D1FAE5';
            default: return '#F3F4F6';
        }
    }

    function getStatusColor(status) {
        switch (status.toLowerCase()) {
            case 'pending': return '#D97706';
            case 'in_progress':
            case 'in-progress': return '#2563EB';
            case 'resolved': return '#059669';
            default: return '#374151';
        }
    }

    // Filters event listeners
    ['searchComplaints', 'filterStatus', 'filterCategory'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', () => renderComplaints(cachedComplaints));
            el.addEventListener('change', () => renderComplaints(cachedComplaints));
        }
    });

    // Initial load if complaints tab is initially open or on script load
    if (complaintsTab && complaintsTab.classList.contains('active')) {
        loadComplaints();
    }
});
