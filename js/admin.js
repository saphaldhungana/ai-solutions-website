/** File: js/admin.js | Admin panel interactions */
'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const sidebarToggle = document.getElementById('adminSidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    }

    ['toggleArticleForm', 'toggleEventForm', 'toggleGalleryForm', 'toggleCaseForm', 'toggleSolutionForm'].forEach(id => {
        const btn = document.getElementById(id);
        const card = document.getElementById(id.replace('toggle', '').replace('Form', 'FormCard') || id.replace('toggle', ''));
        const map = {
            toggleArticleForm: 'articleFormCard',
            toggleEventForm: 'eventFormCard',
            toggleGalleryForm: 'galleryFormCard',
            toggleCaseForm: 'caseFormCard',
            toggleSolutionForm: 'solutionFormCard'
        };
        const target = document.getElementById(map[id]);
        if (btn && target) {
            btn.addEventListener('click', () => {
                const currentDisplay = window.getComputedStyle(target).display;
                target.style.display = currentDisplay === 'none' ? 'block' : 'none';
                
                // Change button text/icon if needed
                if (id === 'toggleGalleryForm') {
                    btn.innerHTML = target.style.display === 'block' 
                        ? '<i class="fa-solid fa-xmark"></i> Cancel' 
                        : '<i class="fa-solid fa-plus"></i> Add Image';
                    btn.classList.toggle('btn-secondary', target.style.display === 'block');
                    btn.classList.toggle('btn-primary', target.style.display !== 'block');
                }
            });
        }
    });

    document.querySelectorAll('.view-btn[data-detail]').forEach(btn => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById('detailModal');
            if (!modal) return;
            document.getElementById('modalPhone').textContent = 'Phone: ' + btn.dataset.phone;
            document.getElementById('modalDetail').textContent = btn.dataset.detail;
            modal.style.display = 'flex';
        });
    });

    const modal = document.getElementById('detailModal');
    if (modal) {
        modal.querySelector('.admin-modal-close')?.addEventListener('click', () => modal.style.display = 'none');
        modal.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });
    }

    const exportBtn = document.getElementById('exportCsvBtn');
    if (exportBtn) {
        exportBtn.addEventListener('click', () => {
            const table = document.getElementById('inquiriesTable');
            if (!table) return;
            const rows = [];
            table.querySelectorAll('thead th').forEach((th, i) => { if (i < 6) rows.push('"' + th.textContent.trim() + '"'); });
            let csv = rows.join(',') + '\r\n';
            table.querySelectorAll('tbody tr').forEach(tr => {
                const cells = tr.querySelectorAll('td');
                if (cells.length < 6) return;
                const row = [];
                for (let i = 0; i < 6; i++) row.push('"' + cells[i].textContent.trim().replace(/"/g, '""') + '"');
                csv += row.join(',') + '\r\n';
            });
            const blob = new Blob([csv], { type: 'text/csv' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = 'inquiries-' + new Date().toISOString().slice(0, 10) + '.csv';
            a.click();
        });
    }
});
