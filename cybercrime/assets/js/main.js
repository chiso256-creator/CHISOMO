// CyberShield Malawi - Main JS

document.addEventListener('DOMContentLoaded', function () {

    // Auto-dismiss alerts
    const alerts = document.querySelectorAll('.alert[data-auto-dismiss]');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // File upload drag & drop
    const uploadZone = document.getElementById('uploadZone');
    const fileInput = document.getElementById('evidence_files');
    const fileList = document.getElementById('fileList');

    if (uploadZone && fileInput) {
        uploadZone.addEventListener('click', () => fileInput.click());

        uploadZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadZone.classList.add('dragover');
        });

        uploadZone.addEventListener('dragleave', () => uploadZone.classList.remove('dragover'));

        uploadZone.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadZone.classList.remove('dragover');
            fileInput.files = e.dataTransfer.files;
            updateFileList(fileInput.files);
        });

        fileInput.addEventListener('change', () => updateFileList(fileInput.files));
    }

    function updateFileList(files) {
        if (!fileList) return;
        fileList.innerHTML = '';
        Array.from(files).forEach(file => {
            const size = (file.size / 1024).toFixed(1) + ' KB';
            const ext = file.name.split('.').pop().toUpperCase();
            const div = document.createElement('div');
            div.className = 'file-item d-flex align-items-center gap-3 p-3 rounded-3 mb-2';
            div.style.background = 'rgba(0,212,255,0.05)';
            div.style.border = '1px solid rgba(0,212,255,0.15)';
            div.innerHTML = `
                <div style="width:36px;height:36px;background:rgba(0,212,255,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#00d4ff;">${ext}</div>
                <div class="flex-grow-1">
                    <div style="font-size:13px;color:#e8f0f8">${file.name}</div>
                    <div style="font-size:11px;color:#6e8aad">${size}</div>
                </div>
                <i class="bi bi-check-circle-fill text-success"></i>
            `;
            fileList.appendChild(div);
        });
        if (files.length > 0) {
            fileList.style.display = 'block';
        }
    }

    // Tracking ID format helper
    const trackingInput = document.getElementById('tracking_id');
    if (trackingInput) {
        trackingInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9-]/g, '');
        });
    }

    // Password strength meter
    const pwInput = document.getElementById('password');
    const pwStrength = document.getElementById('pwStrength');
    if (pwInput && pwStrength) {
        pwInput.addEventListener('input', function() {
            const val = this.value;
            let strength = 0;
            if (val.length >= 8) strength++;
            if (/[A-Z]/.test(val)) strength++;
            if (/[0-9]/.test(val)) strength++;
            if (/[^A-Za-z0-9]/.test(val)) strength++;

            const levels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
            const colors = ['', '#ff4d6d', '#f5a623', '#4dabf7', '#00d4aa'];
            const widths = ['0%', '25%', '50%', '75%', '100%'];

            pwStrength.innerHTML = `
                <div class="d-flex align-items-center gap-2 mt-2">
                    <div style="flex:1;height:4px;background:#1a3a5c;border-radius:2px;overflow:hidden;">
                        <div style="height:100%;width:${widths[strength]};background:${colors[strength]};transition:all 0.3s;border-radius:2px;"></div>
                    </div>
                    <small style="color:${colors[strength]};font-size:11px;min-width:45px">${levels[strength]}</small>
                </div>
            `;
        });
    }

    // Animate counters
    const counters = document.querySelectorAll('[data-count]');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.dataset.count);
                let current = 0;
                const step = Math.ceil(target / 40);
                const timer = setInterval(() => {
                    current = Math.min(current + step, target);
                    el.textContent = current.toLocaleString();
                    if (current >= target) clearInterval(timer);
                }, 40);
                observer.unobserve(el);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(el => observer.observe(el));

    // Form validation - mark touched fields
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Smooth scroll for anchors
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});
