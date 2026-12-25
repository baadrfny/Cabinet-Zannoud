import Chart from 'chart.js/auto';

const ready = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback);
    } else {
        callback();
    }
};

function initMobileNav() {
    const toggle = document.querySelector('[data-nav-toggle]');
    const menu = document.querySelector('[data-nav-menu]');

    if (!toggle || !menu) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isOpen = !menu.classList.toggle('hidden');
        toggle.setAttribute('aria-expanded', String(isOpen));
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menu.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
        });
    });
}

function initFlashMessages() {
    document.querySelectorAll('[data-flash]').forEach((element) => {
        const delay = Number(element.dataset.flashDelay ?? 6000);

        window.setTimeout(() => {
            element.classList.add('opacity-0', 'translate-y-2');
            window.setTimeout(() => element.remove(), 300);
        }, delay);
    });
}

function initBookingForm() {
    const form = document.querySelector('[data-booking-form]');

    if (!form) {
        return;
    }

    const dateInput = form.querySelector('input[name="preferred_date"]');

    if (dateInput && !dateInput.min) {
        const now = new Date();
        dateInput.min = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    }

    if (document.querySelector('[data-booking-errors]')) {
        document.getElementById('rendez-vous')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

function initConfirmPrompts() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
}

function initAdminSidebar() {
    const sidebar = document.querySelector('[data-admin-sidebar]');
    const overlay = document.querySelector('[data-sidebar-overlay]');

    if (!sidebar) {
        return;
    }

    const open = () => {
        sidebar.classList.add('is-open');
        overlay?.classList.remove('hidden');
    };

    const close = () => {
        sidebar.classList.remove('is-open');
        overlay?.classList.add('hidden');
    };

    document.querySelectorAll('[data-sidebar-open]').forEach((button) => button.addEventListener('click', open));
    document.querySelectorAll('[data-sidebar-close]').forEach((button) => button.addEventListener('click', close));
    overlay?.addEventListener('click', close);
}

function initCharts() {
    const data = window.__dashboardCharts;

    if (!data) {
        return;
    }

    Chart.defaults.font.family = window.getComputedStyle(document.body).fontFamily;
    Chart.defaults.color = '#64748b';
    Chart.defaults.font.size = 12;

    const trendCanvas = document.getElementById('trendChart');

    if (trendCanvas) {
        const context = trendCanvas.getContext('2d');
        const gradient = context.createLinearGradient(0, 0, 0, trendCanvas.parentElement?.clientHeight || 280);
        gradient.addColorStop(0, 'rgba(29, 78, 216, 0.28)');
        gradient.addColorStop(1, 'rgba(29, 78, 216, 0.02)');

        const initial = data.trends.week;
        const trendChart = new Chart(context, {
            type: 'line',
            data: {
                labels: initial.labels,
                datasets: [
                    {
                        label: 'Demandes',
                        data: initial.values,
                        borderColor: '#1D4ED8',
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.35,
                        borderWidth: 2.5,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#1D4ED8',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 10,
                        cornerRadius: 8,
                        displayColors: false,
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 8 },
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        ticks: { precision: 0, stepSize: 1 },
                        grid: { color: 'rgba(148, 163, 184, 0.18)' },
                    },
                },
            },
        });

        document.querySelectorAll('[data-trend-range]').forEach((button) => {
            button.addEventListener('click', () => {
                const series = data.trends[button.dataset.trendRange];

                if (!series) {
                    return;
                }

                trendChart.data.labels = series.labels;
                trendChart.data.datasets[0].data = series.values;
                trendChart.update();

                document.querySelectorAll('[data-trend-range]').forEach((other) => {
                    const isActive = other === button;
                    other.classList.toggle('bg-medical-700', isActive);
                    other.classList.toggle('text-white', isActive);
                    other.classList.toggle('shadow-sm', isActive);
                    other.classList.toggle('text-slate-600', !isActive);
                });
            });
        });
    }

    const statusCanvas = document.getElementById('statusChart');

    if (statusCanvas) {
        new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: data.status.labels,
                datasets: [
                    {
                        data: data.status.values,
                        backgroundColor: ['#F59E0B', '#10B981', '#EF4444'],
                        borderWidth: 0,
                        hoverOffset: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 16 },
                    },
                },
            },
        });
    }

    const visitCanvas = document.getElementById('visitChart');

    if (visitCanvas) {
        new Chart(visitCanvas, {
            type: 'bar',
            data: {
                labels: data.visitTypes.labels,
                datasets: [
                    {
                        label: 'Demandes',
                        data: data.visitTypes.values,
                        backgroundColor: ['#1D4ED8', '#0F4C45', '#F59E0B'],
                        borderRadius: 8,
                        maxBarThickness: 40,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: {
                    x: {
                        beginAtZero: true,
                        border: { display: false },
                        ticks: { precision: 0, stepSize: 1 },
                        grid: { color: 'rgba(148, 163, 184, 0.18)' },
                    },
                    y: { grid: { display: false }, border: { display: false } },
                },
            },
        });
    }
}

function initAppointmentDrawer() {
    const drawer = document.querySelector('[data-appointment-drawer]');
    const overlay = document.querySelector('[data-drawer-overlay]');

    if (!drawer || !overlay) {
        return;
    }

    const modal = document.querySelector('[data-status-modal]');
    const modalForm = modal?.querySelector('[data-status-form]');
    const modalTitle = modal?.querySelector('[data-modal-title]');
    const modalPatient = modal?.querySelector('[data-modal-patient]');
    const modalSubmit = modal?.querySelector('[data-modal-submit]');
    const statusBadges = {
        pending: 'badge badge-pending',
        accepted: 'badge badge-accepted',
        refused: 'badge badge-refused',
    };

    let current = null;

    const setField = (key, value) => {
        drawer.querySelectorAll(`[data-field="${key}"]`).forEach((element) => {
            element.textContent = value !== null && value !== undefined && String(value).trim() !== '' ? String(value) : '—';
        });
    };

    const openDrawer = (row) => {
        current = JSON.parse(row.dataset.appointment);

        ['name', 'date', 'period', 'visit_type', 'insurance', 'reason', 'created_at', 'locale', 'id'].forEach((key) => {
            setField(key, current[key]);
        });

        setField('phone', current.phone);
        setField('email', current.email);

        const phoneLink = drawer.querySelector('a[data-field="phone"]');
        if (phoneLink) {
            phoneLink.href = `tel:${current.phone}`;
        }

        const emailLink = drawer.querySelector('a[data-field="email"]');
        if (emailLink) {
            if (current.email) {
                emailLink.href = `mailto:${current.email}`;
                emailLink.classList.remove('pointer-events-none');
            } else {
                emailLink.removeAttribute('href');
                emailLink.classList.add('pointer-events-none');
            }
        }

        const statusBadge = drawer.querySelector('[data-drawer-status]');
        if (statusBadge) {
            statusBadge.className = statusBadges[current.status] ?? 'badge';
            statusBadge.textContent = current.status_label;
        }

        const noteWrapper = drawer.querySelector('[data-drawer-note-wrapper]');
        const noteValue = drawer.querySelector('[data-field="doctor_note"]');
        if (noteWrapper && noteValue) {
            noteValue.textContent = current.doctor_note || '';
            noteWrapper.classList.toggle('hidden', !current.doctor_note);
        }

        const whatsapp = drawer.querySelector('[data-drawer-whatsapp]');
        if (whatsapp) {
            whatsapp.href = current.whatsapp_url;
            const label = whatsapp.querySelector('[data-whatsapp-label]');
            if (label) {
                label.textContent = current.whatsapp_label;
            }
        }

        const deleteForm = drawer.querySelector('[data-drawer-delete]');
        if (deleteForm) {
            deleteForm.action = current.delete_url;
        }

        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        overlay.classList.remove('opacity-0', 'pointer-events-none');
        document.body.classList.add('overflow-hidden');
    };

    const closeDrawer = () => {
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        overlay.classList.add('opacity-0', 'pointer-events-none');
        document.body.classList.remove('overflow-hidden');
    };

    document.querySelectorAll('tr[data-appointment]').forEach((row) => {
        row.addEventListener('click', (event) => {
            if (event.target.closest('a, button, form')) {
                return;
            }
            openDrawer(row);
        });

        row.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openDrawer(row);
            }
        });
    });

    drawer.querySelectorAll('[data-drawer-close]').forEach((button) => button.addEventListener('click', closeDrawer));
    overlay.addEventListener('click', closeDrawer);

    const openModal = (status) => {
        if (!modal || !modalForm || !current) {
            return;
        }

        modalForm.action = current.update_url;
        modalForm.querySelector('input[name="status"]').value = status;

        const note = modalForm.querySelector('textarea[name="doctor_note"]');
        if (note) {
            note.value = current.doctor_note ?? '';
        }

        if (modalTitle) {
            modalTitle.textContent = status === 'accepted' ? 'Accepter le rendez-vous' : 'Refuser le rendez-vous';
        }

        if (modalPatient) {
            modalPatient.textContent = `${current.name} — ${current.date} (${current.period})`;
        }

        if (modalSubmit) {
            modalSubmit.textContent = status === 'accepted' ? 'Accepter' : 'Refuser';
            modalSubmit.classList.toggle('bg-emerald-600', status === 'accepted');
            modalSubmit.classList.toggle('hover:bg-emerald-500', status === 'accepted');
            modalSubmit.classList.toggle('bg-rose-600', status === 'refused');
            modalSubmit.classList.toggle('hover:bg-rose-500', status === 'refused');
        }

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        note?.focus();
    };

    const closeModal = () => {
        modal?.classList.add('hidden');
        if (!drawer.classList.contains('is-open')) {
            document.body.classList.remove('overflow-hidden');
        }
    };

    drawer.querySelector('[data-drawer-accept]')?.addEventListener('click', () => openModal('accepted'));
    drawer.querySelector('[data-drawer-refuse]')?.addEventListener('click', () => openModal('refused'));
    modal?.querySelectorAll('[data-modal-close]').forEach((button) => button.addEventListener('click', closeModal));

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        if (modal && !modal.classList.contains('hidden')) {
            closeModal();
        } else {
            closeDrawer();
        }
    });
}

function initSettingsForm() {
    const list = document.querySelector('[data-closed-dates]');
    const template = document.querySelector('[data-closed-date-template]');
    const addButton = document.querySelector('[data-add-closed-date]');

    if (!list || !template || !addButton) {
        return;
    }

    addButton.addEventListener('click', () => {
        list.appendChild(template.content.cloneNode(true));
        const inputs = list.querySelectorAll('input[type="date"]');
        inputs[inputs.length - 1]?.focus();
    });

    list.addEventListener('click', (event) => {
        const button = event.target.closest('[data-remove-closed-date]');

        if (!button) {
            return;
        }

        button.closest('[data-closed-date-row]')?.remove();
    });
}

ready(() => {
    initMobileNav();
    initFlashMessages();
    initBookingForm();
    initConfirmPrompts();
    initAdminSidebar();
    initCharts();
    initAppointmentDrawer();
    initSettingsForm();
});
