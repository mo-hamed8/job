import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

Alpine.store('theme', {
    dark: localStorage.getItem('theme') === 'dark'
        || (! ('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),

    toggle() {
        this.dark = ! this.dark;
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        document.documentElement.classList.toggle('dark', this.dark);
    },
});

Alpine.data('organizationImport', (exampleJson, typeOptions, importUrl) => ({
    jsonInput: '',
    exampleJson,
    typeOptions,
    importUrl,
    validation: null,
    report: null,
    importing: false,

    toast(type, message) {
        window.dispatchEvent(new CustomEvent('toast', { detail: { type, message } }));
    },

    isValidUrl(value) {
        try {
            new URL(value);

            return true;
        } catch {
            return false;
        }
    },

    isValidEmail(value) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
    },

    parseInput() {
        return JSON.parse(this.jsonInput);
    },

    useExample() {
        this.jsonInput = this.exampleJson;
        this.validation = null;
        this.report = null;
    },

    copyExample() {
        navigator.clipboard.writeText(this.exampleJson).then(() => {
            this.toast('success', 'تم نسخ المثال إلى الحافظة.');
        }).catch(() => {
            this.toast('error', 'تعذر نسخ المثال.');
        });
    },

    formatJson() {
        try {
            const parsed = this.parseInput();
            this.jsonInput = JSON.stringify(parsed, null, 2);
            this.toast('success', 'تم تنسيق JSON بنجاح.');
        } catch (error) {
            this.toast('error', 'تعذر تنسيق البيانات: صيغة JSON غير صحيحة.');
        }
    },

    clearAll() {
        this.jsonInput = '';
        this.validation = null;
        this.report = null;
    },

    validateJson() {
        this.report = null;

        let parsed;

        try {
            parsed = this.parseInput();
        } catch (error) {
            this.validation = { ok: false, message: 'صيغة JSON غير صحيحة: ' + error.message, items: [] };
            this.toast('error', 'صيغة JSON غير صحيحة.');
            return;
        }

        if (! Array.isArray(parsed)) {
            this.validation = { ok: false, message: 'يجب أن تكون البيانات مصفوفة (Array) من الجهات.', items: [] };
            this.toast('error', 'يجب أن تكون البيانات مصفوفة (Array) من الجهات.');
            return;
        }

        if (parsed.length === 0) {
            this.validation = { ok: false, message: 'القائمة فارغة، أضف جهة واحدة على الأقل.', items: [] };
            this.toast('error', 'القائمة فارغة.');
            return;
        }

        const typeLabels = this.typeOptions.map((type) => type.label);
        const typeValues = this.typeOptions.map((type) => type.value);
        const issues = [];

        parsed.forEach((item, index) => {
            const num = index + 1;
            const name = (item?.name ?? '').toString().trim();
            const type = (item?.type ?? '').toString().trim();

            if (! name) issues.push(`العنصر ${num}: اسم الجهة مطلوب.`);
            if (! type) {
                issues.push(`العنصر ${num}: نوع الجهة مطلوب.`);
            } else if (! typeLabels.includes(type) && ! typeValues.includes(type)) {
                issues.push(`العنصر ${num}: نوع الجهة غير معروف (${type}).`);
            }

            ['website', 'careers_url', 'linkedin'].forEach((field) => {
                const value = (item?.[field] ?? '').toString().trim();

                if (value && ! this.isValidUrl(value)) {
                    issues.push(`العنصر ${num}: رابط غير صالح في "${field}" (${value}).`);
                }
            });

            (item?.emails ?? []).forEach((email) => {
                const value = (email ?? '').toString().trim();

                if (value && ! this.isValidEmail(value)) {
                    issues.push(`العنصر ${num}: بريد إلكتروني غير صالح (${value}).`);
                }
            });
        });

        this.validation = {
            ok: issues.length === 0,
            message: issues.length === 0
                ? `تم التحقق بنجاح: ${parsed.length} جهة جاهزة للاستيراد.`
                : `تم العثور على ${issues.length} مشكلة.`,
            items: issues,
        };

        this.toast(issues.length === 0 ? 'success' : 'error', this.validation.message);
    },

    async importOrganizations() {
        let parsed;

        try {
            parsed = this.parseInput();
        } catch (error) {
            this.toast('error', 'لا يمكن الاستيراد: صيغة JSON غير صحيحة.');
            return;
        }

        if (! Array.isArray(parsed) || parsed.length === 0) {
            this.toast('error', 'يجب أن تكون البيانات مصفوفة غير فارغة من الجهات.');
            return;
        }

        this.importing = true;
        this.report = null;

        try {
            const response = await fetch(this.importUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ organizations: parsed }),
            });

            const data = await response.json().catch(() => null);

            if (! response.ok || ! data?.created) {
                const message = data?.message || 'حدث خطأ أثناء الاستيراد.';
                this.toast('error', message);
                return;
            }

            this.report = data;

            const summary = `تم استيراد ${data.created.count} جهة`
                + (data.skipped.count ? `، تم تجاهل ${data.skipped.count}` : '')
                + (data.errors.count ? `، فشل ${data.errors.count}` : '')
                + '.';

            this.toast(data.errors.count > 0 ? 'error' : 'success', summary);
        } catch (error) {
            this.toast('error', 'تعذر الاتصال بالخادم.');
        } finally {
            this.importing = false;
        }
    },
}));

Alpine.start();

/**
 * Slim top-of-page progress bar shown while navigating between pages
 * or submitting forms, since this app renders full pages server-side.
 */
const pageLoader = document.getElementById('page-loader');

function startPageLoader() {
    if (! pageLoader) return;
    pageLoader.style.opacity = '1';
    pageLoader.style.width = '70%';
}

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');

    if (! link || link.target === '_blank' || event.metaKey || event.ctrlKey) return;
    if (link.hasAttribute('download') || link.getAttribute('href')?.startsWith('#')) return;
    if (link.origin !== window.location.origin) return;

    startPageLoader();
});

document.addEventListener('submit', () => startPageLoader());

window.addEventListener('pageshow', () => {
    if (! pageLoader) return;
    pageLoader.style.width = '100%';
    setTimeout(() => {
        pageLoader.style.opacity = '0';
        pageLoader.style.width = '0%';
    }, 200);
});
