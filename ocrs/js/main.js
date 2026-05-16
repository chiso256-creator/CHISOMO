// OCRS - Main JavaScript

document.addEventListener('DOMContentLoaded', () => {

    // ── Sidebar toggle (mobile) ──
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.ocrs-sidebar');
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('show');
        });
        document.addEventListener('click', (e) => {
            if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    }

    // ── Auto-dismiss alerts ──
    document.querySelectorAll('.auto-dismiss').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity .5s';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // ── Upload zone drag-drop ──
    const uploadZone = document.querySelector('.upload-zone');
    const fileInput  = document.getElementById('evidenceFile');
    if (uploadZone && fileInput) {
        uploadZone.addEventListener('click', () => fileInput.click());
        uploadZone.addEventListener('dragover', (e) => { e.preventDefault(); uploadZone.classList.add('drag-over'); });
        uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('drag-over'));
        uploadZone.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadZone.classList.remove('drag-over');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                uploadZone.querySelector('.upload-label').textContent = e.dataTransfer.files[0].name;
            }
        });
        fileInput.addEventListener('change', () => {
            if (fileInput.files.length) {
                uploadZone.querySelector('.upload-label').textContent = fileInput.files[0].name;
            }
        });
    }

    // ── Report form multi-step ──
    const steps = document.querySelectorAll('.form-step');
    const stepBars = document.querySelectorAll('.step');
    let currentStep = 0;

    function showStep(n) {
        steps.forEach((s, i) => s.classList.toggle('d-none', i !== n));
        stepBars.forEach((b, i) => {
            b.classList.toggle('active', i === n);
            b.classList.toggle('done', i < n);
        });
    }

    document.querySelectorAll('.btn-next').forEach(btn => {
        btn.addEventListener('click', () => {
            if (currentStep < steps.length - 1) {
                currentStep++;
                showStep(currentStep);
                window.scrollTo({top: 0, behavior: 'smooth'});
            }
        });
    });

    document.querySelectorAll('.btn-prev').forEach(btn => {
        btn.addEventListener('click', () => {
            if (currentStep > 0) {
                currentStep--;
                showStep(currentStep);
                window.scrollTo({top: 0, behavior: 'smooth'});
            }
        });
    });

    if (steps.length) showStep(0);

    // ── Confirm delete ──
    document.querySelectorAll('.btn-confirm-delete').forEach(btn => {
        btn.addEventListener('click', (e) => {
            if (!confirm('Are you sure you want to delete this record? This cannot be undone.')) {
                e.preventDefault();
            }
        });
    });

    // ── Tooltips ──
    const tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipEls.forEach(el => new bootstrap.Tooltip(el));

    // ── Print report ──
    const printBtn = document.getElementById('printReport');
    if (printBtn) {
        printBtn.addEventListener('click', () => window.print());
    }

});
