import {
    Archive,
    ArrowRight,
    ArrowUpRight,
    Boxes,
    Building2,
    CalendarClock,
    CircleCheck,
    ClipboardClock,
    ClipboardList,
    Eye,
    EyeOff,
    LayoutDashboard,
    ListChecks,
    LogOut,
    LockKeyhole,
    Mail,
    MapPin,
    Menu,
    Package,
    Pencil,
    Plus,
    ShieldCheck,
    UsersRound,
    Wrench,
    Workflow,
    createIcons,
} from 'lucide';

createIcons({
    icons: {
        Archive,
        ArrowRight,
        ArrowUpRight,
        Boxes,
        Building2,
        CalendarClock,
        CircleCheck,
        ClipboardClock,
        ClipboardList,
        Eye,
        EyeOff,
        LayoutDashboard,
        ListChecks,
        LogOut,
        LockKeyhole,
        Mail,
        MapPin,
        Menu,
        Package,
        Pencil,
        Plus,
        ShieldCheck,
        UsersRound,
        Wrench,
        Workflow,
    },
});

const sidebar = document.querySelector('#app-sidebar');
const sidebarToggle = document.querySelector('#sidebar-toggle');
const sidebarOverlay = document.querySelector('#sidebar-overlay');

function setSidebarOpen(open) {
    sidebar?.classList.toggle('-translate-x-full', !open);
    sidebarOverlay?.classList.toggle('hidden', !open);
    sidebarToggle?.setAttribute('aria-expanded', String(open));
}

sidebarToggle?.addEventListener('click', () => {
    setSidebarOpen(sidebar?.classList.contains('-translate-x-full') ?? false);
});
sidebarOverlay?.addEventListener('click', () => setSidebarOpen(false));

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.getAttribute('aria-controls') ?? '');
    const showIcon = button.querySelector('[data-password-show]');
    const hideIcon = button.querySelector('[data-password-hide]');

    if (!(input instanceof HTMLInputElement)) {
        return;
    }

    button.addEventListener('click', () => {
        const showPassword = input.type === 'password';

        input.type = showPassword ? 'text' : 'password';
        button.setAttribute('aria-label', showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        button.setAttribute('aria-pressed', String(showPassword));
        showIcon?.classList.toggle('hidden', showPassword);
        hideIcon?.classList.toggle('hidden', !showPassword);
    });
});

if (document.querySelector('#login-form')) {
    localStorage.removeItem('fixora.saved-login-email');
}

const maintenanceCharts = document.querySelectorAll('[data-maintenance-chart]');
const conditionCharts = document.querySelectorAll('[data-condition-chart]');

if (maintenanceCharts.length || conditionCharts.length) {
    import('chart.js/auto').then(({ default: Chart }) => {
        const styles = getComputedStyle(document.documentElement);
        const color = (token) => styles.getPropertyValue(token).trim();
        const fontFamily = color('--font-data');

        maintenanceCharts.forEach((canvas) => {
            const labels = JSON.parse(canvas.dataset.labels ?? '[]');
            const values = JSON.parse(canvas.dataset.values ?? '[]');
            const compact = canvas.hasAttribute('data-compact-chart');
            const chartMax = Math.max(...values, 0);
            const compactTickIndexes = new Set([
                0,
                Math.floor((labels.length - 1) / 2),
                labels.length - 1,
            ]);

            new Chart(canvas, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Permintaan',
                        data: values,
                        borderColor: color('--activity-line'),
                        backgroundColor: color('--activity-area'),
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.3,
                        pointRadius: (context) => context.raw > 0 ? (compact ? 2.5 : 3) : 0,
                        pointHoverRadius: 5,
                        pointBackgroundColor: color('--surface'),
                        pointBorderColor: color('--activity-line'),
                        pointBorderWidth: 2,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: color('--text'),
                            titleFont: { family: fontFamily },
                            bodyFont: { family: fontFamily },
                            callbacks: {
                                label: (context) => `${context.parsed.y} permintaan`,
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: {
                                color: color('--text-3'),
                                font: { family: fontFamily, size: 12 },
                                autoSkip: !compact,
                                maxTicksLimit: compact ? 4 : 7,
                                maxRotation: 0,
                                minRotation: 0,
                                callback: (value, index) => {
                                    if (compact && !compactTickIndexes.has(index)) {
                                        return '';
                                    }

                                    return labels[index] ?? value;
                                },
                            },
                        },
                        y: {
                            display: !compact,
                            beginAtZero: true,
                            suggestedMax: chartMax + 1,
                            ticks: { precision: 0, color: color('--text-3'), font: { family: fontFamily, size: 12 } },
                            grid: { color: color('--border') },
                            border: { display: false },
                        },
                    },
                },
            });
        });

        conditionCharts.forEach((canvas) => {
            const labels = JSON.parse(canvas.dataset.labels ?? '[]');
            const values = JSON.parse(canvas.dataset.values ?? '[]');

            new Chart(canvas, {
                type: 'doughnut',
                data: {
                    labels,
                    datasets: [{
                        data: values,
                        backgroundColor: [
                            color('--success'),
                            color('--warning'),
                            color('--danger'),
                            color('--neutral-status'),
                        ],
                        borderColor: color('--surface'),
                        borderWidth: 2,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: color('--text-2'),
                                font: { family: fontFamily, size: 12 },
                                usePointStyle: true,
                                boxWidth: 8,
                                padding: 16,
                            },
                        },
                        tooltip: {
                            backgroundColor: color('--text'),
                            titleFont: { family: fontFamily },
                            bodyFont: { family: fontFamily },
                        },
                    },
                },
            });
        });
    });
}
