/**
 * LifeLine Connect - Client Script
 * Production Ready: Interactive Toast Notifications & Dynamic Database Visualizations
 */

// Global Toast Notification Helper
window.showToast = function(type = 'info', title = 'Notification', message = '') {
    const toastEl = document.getElementById('systemToast');
    if (!toastEl) return;

    const toastIcon = document.getElementById('toastIcon');
    const toastTitle = document.getElementById('toastTitle');
    const toastMessage = document.getElementById('toastMessage');

    // Reset styles
    toastEl.classList.remove('bg-success', 'bg-danger', 'bg-warning', 'bg-primary', 'bg-info', 'text-dark');
    toastEl.classList.add('text-white');

    let iconClass = 'fa-solid fa-circle-info';
    let bgClass = 'bg-primary';

    switch (type) {
        case 'success':
            bgClass = 'bg-success';
            iconClass = 'fa-solid fa-circle-check';
            break;
        case 'danger':
        case 'error':
            bgClass = 'bg-danger';
            iconClass = 'fa-solid fa-circle-exclamation';
            break;
        case 'warning':
            bgClass = 'bg-warning';
            iconClass = 'fa-solid fa-triangle-exclamation';
            toastEl.classList.add('text-dark');
            toastEl.classList.remove('text-white');
            break;
        case 'info':
        default:
            bgClass = 'bg-primary';
            iconClass = 'fa-solid fa-circle-info';
            break;
    }

    toastEl.classList.add(bgClass);
    if (toastIcon) toastIcon.className = iconClass + ' fs-5';
    if (toastTitle) toastTitle.textContent = title;
    if (toastMessage) toastMessage.textContent = message;

    const bsToast = bootstrap.Toast.getOrCreateInstance(toastEl, { delay: 4500 });
    bsToast.show();
};

document.addEventListener('DOMContentLoaded', () => {
    // 1. Auto-show server-side flash toast if present in DOM
    const serverToastTrigger = document.getElementById('serverToastData');
    if (serverToastTrigger) {
        const type = serverToastTrigger.getAttribute('data-type') || 'info';
        const title = serverToastTrigger.getAttribute('data-title') || 'Notification';
        const msg = serverToastTrigger.getAttribute('data-message') || '';
        window.showToast(type, title, msg);
    }

    // 2. Interactive Donor Eligibility Checker (User-Friendly Healthcare Validation)
    const btnTest = document.getElementById('btnTestEligibility');
    if (btnTest) {
        btnTest.addEventListener('click', () => {
            const age = parseInt(document.getElementById('checkAge').value) || 0;
            const weight = parseFloat(document.getElementById('checkWeight').value) || 0;
            const months = parseInt(document.getElementById('checkMonths').value) || 0;
            const resultBox = document.getElementById('eligibilityResultBox');

            let eligible = true;
            let reasons = [];

            if (age < 18 || age > 65) {
                eligible = false;
                reasons.push('Donor age must be between 18 and 65 years.');
            }

            if (weight < 50) {
                eligible = false;
                reasons.push('Minimum healthy body weight required is 50 kg (Currently ' + weight + ' kg).');
            }

            if (months < 4) {
                eligible = false;
                reasons.push('Recommended interval between whole blood donations is at least 4 months (Currently ' + months + ' months).');
            }

            resultBox.classList.remove('d-none', 'alert-success', 'alert-danger');

            if (eligible) {
                resultBox.className = 'mt-3 p-3 rounded-3 alert alert-success d-flex align-items-center gap-2 shadow-sm';
                resultBox.innerHTML = '<i class="fa-solid fa-circle-check fs-4"></i> <div><strong>ELIGIBILITY CONFIRMED!</strong> You fulfill the National Blood Transfusion Service medical criteria to donate whole blood. Thank you for being a lifesaver!</div>';
                
                window.showToast('success', 'Eligibility Confirmed', 'You meet all health criteria to donate whole blood!');
            } else {
                resultBox.className = 'mt-3 p-3 rounded-3 alert alert-danger shadow-sm';
                let html = '<div class="d-flex align-items-center gap-2 mb-2"><i class="fa-solid fa-triangle-exclamation fs-4"></i> <strong>TEMPORARY HEALTH DEFERRAL:</strong></div><ul class="mb-0 small">';
                reasons.forEach(r => html += '<li>' + r + '</li>');
                html += '</ul>';
                resultBox.innerHTML = html;

                window.showToast('warning', 'Eligibility Notice', 'Please review the health guidelines before scheduling.');
            }
        });
    }

    // 3. Render Chart ONLY if REAL database data is passed via data-chart attribute
    const chartCanvas = document.getElementById('chartBloodGroups');
    if (chartCanvas && typeof Chart !== 'undefined') {
        const rawData = chartCanvas.getAttribute('data-chart');
        if (rawData) {
            try {
                const chartData = JSON.parse(rawData);
                if (Array.isArray(chartData) && chartData.length > 0) {
                    const labels = chartData.map(item => item.blood_group);
                    const counts = chartData.map(item => parseInt(item.units) || 0);

                    new Chart(chartCanvas, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Verified Available Units',
                                data: counts,
                                backgroundColor: [
                                    '#c8102e', '#e63946', '#d90429', '#ef233c',
                                    '#a8001e', '#7b0014', '#b31217', '#9b0b21'
                                ],
                                borderRadius: 6
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                }
            } catch (e) {
                // No chart rendered if data parsing fails
            }
        }
    }
});
