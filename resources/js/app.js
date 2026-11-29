import './bootstrap';
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function initializeRichTextEditors() {
    if (!window.tinymce) return;

    const darkMode = document.documentElement.classList.contains('dark');
    window.tinymce.init({
        selector: 'textarea',
        license_key: 'gpl',
        menubar: false,
        plugins: 'lists wordcount',
        toolbar: 'undo redo | bold italic underline | bullist numlist | removeformat',
        skin: darkMode ? 'oxide-dark' : 'oxide',
        skin_url: `/vendor/tinymce/skins/ui/${darkMode ? 'oxide-dark' : 'oxide'}`,
        content_css: `/vendor/tinymce/skins/content/${darkMode ? 'dark' : 'default'}/content.min.css`,
        height: 240,
        resize: true,
        statusbar: true,
        branding: false,
        promotion: false,
        content_style: 'body { font-family: Inter, ui-sans-serif, system-ui, sans-serif; font-size: 14px; }',
        convert_urls: false,
        invalid_elements: 'script,style,iframe,object,embed,form,input,button,svg,math',
    });
}

document.addEventListener('DOMContentLoaded', initializeRichTextEditors);

const charts = document.querySelectorAll('[data-chart]');
if (charts.length) {
    import('apexcharts').then(({ default: ApexCharts }) => {
        charts.forEach((element) => {
            const series = JSON.parse(element.dataset.series || '[]');
            const language = localStorage.getItem('collab_lang') || 'id';
            const now = new Date();
            const labels = Array.from({ length: 7 }, (_, index) => {
                const day = new Date(now);
                day.setDate(now.getDate() - 6 + index);
                return new Intl.DateTimeFormat(language === 'en' ? 'en-US' : 'id-ID', { weekday: 'short' }).format(day);
            });
            new ApexCharts(element, {
                chart: { type: 'area', height: 250, toolbar: { show: false }, fontFamily: 'Inter, ui-sans-serif, system-ui' },
                series: [{ name: 'Aktivitas', data: series }],
                colors: ['#6C63FF'],
                stroke: { curve: 'smooth', width: 3 },
                fill: { type: 'gradient', gradient: { opacityFrom: 0.24, opacityTo: 0.02 } },
                dataLabels: { enabled: false },
                grid: { borderColor: '#eef2f7', strokeDashArray: 4 },
                xaxis: { categories: labels, labels: { style: { colors: '#94a3b8' } }, axisBorder: { show: false }, axisTicks: { show: false } },
                yaxis: { labels: { style: { colors: '#94a3b8' } } },
                tooltip: { theme: 'light' },
            }).render();
        });
    });
}

if (!reducedMotion && document.querySelector('[data-animate]')) {
    import('gsap').then(({ gsap }) => {
        gsap.from('[data-animate]', { opacity: 0, y: 14, duration: 0.55, stagger: 0.08, ease: 'power2.out' });
    });
}

if (!reducedMotion && document.body.classList.contains('public-smooth-scroll')) {
    import('lenis').then(({ default: Lenis }) => {
        const lenis = new Lenis({ smoothWheel: true });
        const raf = (time) => { lenis.raf(time); requestAnimationFrame(raf); };
        requestAnimationFrame(raf);
    });
}

document.querySelectorAll('[data-modal-open]').forEach((button) => {
    button.addEventListener('click', () => document.getElementById(button.dataset.modalOpen)?.showModal());
});
document.querySelectorAll('[data-modal-close]').forEach((button) => {
    button.addEventListener('click', () => document.getElementById(button.dataset.modalClose)?.close());
});

document.querySelectorAll('[data-demo-email]').forEach((button) => {
    button.addEventListener('click', () => {
        const email = document.querySelector('input[name="email"]');
        const password = document.querySelector('input[name="password"]');
        if (email && password) {
            email.value = button.dataset.demoEmail;
            password.value = 'password';
            email.dispatchEvent(new Event('input', { bubbles: true }));
            password.dispatchEvent(new Event('input', { bubbles: true }));
        }
    });
});
