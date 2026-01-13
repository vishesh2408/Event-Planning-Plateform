@extends('layouts.app')

@section('title', 'Settings')

@push('styles')
<style>
    /* Force dark dropdown options across browsers */
    select option {
        background-color: #1f2937 !important;
        color: #f3f4f6 !important;
    }
    
    select {
        background-color: #1f2937 !important;
        color: #f3f4f6 !important;
    }
    
    /* Remove white background on focus */
    select:focus option {
        background-color: #1f2937 !important;
        color: #f3f4f6 !important;
    }
</style>
@endpush

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    <header>
        <p class="text-sm uppercase tracking-[0.3em] text-sky-400">Preferences</p>
        <h1 class="mt-2 text-3xl font-semibold text-white">Workspace Settings</h1>
        <p class="mt-2 text-sm text-gray-400">Tweak notification rules, interface density, and privacy defaults to match how you plan events.</p>
    </header>

    <section class="grid gap-6 lg:grid-cols-2">
        <article class="rounded-2xl bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
            <h2 class="text-xl font-semibold text-white">Notifications</h2>
            <p class="mt-2 text-sm text-gray-400">Choose how you want Event Planner to reach you.</p>

            <form class="mt-6 space-y-4" data-settings-form="notifications">
                <label class="flex items-center justify-between rounded-xl border border-gray-800 bg-gray-900 px-4 py-3">
                    <div>
                        <p class="font-medium text-gray-100">Email digests</p>
                        <p class="text-sm text-gray-400">Summary every morning at 8am</p>
                    </div>
                    <input type="checkbox" name="email_digests" class="h-5 w-5 rounded border-gray-600 bg-gray-800 text-emerald-500 focus:ring-emerald-400">
                </label>

                <label class="flex items-center justify-between rounded-xl border border-gray-800 bg-gray-900 px-4 py-3">
                    <div>
                        <p class="font-medium text-gray-100">SMS alerts</p>
                        <p class="text-sm text-gray-400">Critical timeline changes only</p>
                    </div>
                    <input type="checkbox" name="sms_alerts" class="h-5 w-5 rounded border-gray-600 bg-gray-800 text-emerald-500 focus:ring-emerald-400">
                </label>

                <label class="flex items-center justify-between rounded-xl border border-gray-800 bg-gray-900 px-4 py-3">
                    <div>
                        <p class="font-medium text-gray-100">Vendor updates</p>
                        <p class="text-sm text-gray-400">New ratings, documents, and messages</p>
                    </div>
                    <input type="checkbox" name="vendor_updates" class="h-5 w-5 rounded border-gray-600 bg-gray-800 text-emerald-500 focus:ring-emerald-400">
                </label>

                <button type="button" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-emerald-500/30 transition hover:bg-emerald-400" data-settings-save>
                    Save Notification Preferences
                </button>
            </form>
        </article>

        <article class="rounded-2xl bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
            <h2 class="text-xl font-semibold text-white">Interface</h2>
            <p class="mt-2 text-sm text-gray-400">Personalize how information is displayed.</p>

            <form class="mt-6 space-y-4" data-settings-form="interface">
                <div>
                    <label class="text-sm font-medium text-gray-300" for="density">Layout density</label>
                    <select id="density" name="density" class="mt-2 w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-2.5 text-gray-100 focus:border-sky-400 focus:ring-2 focus:ring-sky-400 [&>option]:bg-gray-800 [&>option]:text-gray-100">
                        <option value="comfortable">Comfortable</option>
                        <option value="compact">Compact</option>
                        <option value="spacious">Spacious</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300" for="timezone">Timezone</label>
                    <input type="text" id="timezone" name="timezone" class="mt-2 w-full rounded-xl border border-gray-700 bg-gray-900 px-4 py-2.5 text-gray-100 focus:border-sky-400 focus:ring-2 focus:ring-sky-400" placeholder="e.g. America/New_York">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-300">Default dashboard</label>
                    <div class="mt-3 space-y-2">
                        <label class="flex items-center gap-3 rounded-xl border border-gray-800 bg-gray-900 px-4 py-3">
                            <input type="radio" name="home" value="planner" class="h-4 w-4 border-gray-600 text-sky-500 focus:ring-sky-400" checked>
                            <span class="text-sm text-gray-200">Planner overview</span>
                        </label>
                        <label class="flex items-center gap-3 rounded-xl border border-gray-800 bg-gray-900 px-4 py-3">
                            <input type="radio" name="home" value="calendar" class="h-4 w-4 border-gray-600 text-sky-500 focus:ring-sky-400">
                            <span class="text-sm text-gray-200">Calendar first</span>
                        </label>
                    </div>
                </div>

                <button type="button" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400" data-settings-save>
                    Save Interface Preferences
                </button>
            </form>
        </article>
    </section>

    <article class="rounded-2xl bg-gray-900/70 p-6 shadow-xl shadow-gray-900/40">
        <h2 class="text-xl font-semibold text-white">Privacy</h2>
        <p class="mt-2 text-sm text-gray-400">Control how collaborators interact with your projects.</p>
        <form class="mt-6 space-y-4" data-settings-form="privacy">
            <label class="flex items-center justify-between rounded-xl border border-gray-800 bg-gray-900 px-4 py-3">
                <div>
                    <p class="font-medium text-gray-100">Allow vendor comments</p>
                    <p class="text-sm text-gray-400">Vendors can leave notes on shared timelines</p>
                </div>
                <input type="checkbox" name="vendor_comments" class="h-5 w-5 rounded border-gray-600 bg-gray-800 text-purple-500 focus:ring-purple-400">
            </label>

            <label class="flex items-center justify-between rounded-xl border border-gray-800 bg-gray-900 px-4 py-3">
                <div>
                    <p class="font-medium text-gray-100">Auto-share new budgets</p>
                    <p class="text-sm text-gray-400">Share PDFs with trusted stakeholders</p>
                </div>
                <input type="checkbox" name="share_budgets" class="h-5 w-5 rounded border-gray-600 bg-gray-800 text-purple-500 focus:ring-purple-400">
            </label>

            <button type="button" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-purple-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-purple-500/30 transition hover:bg-purple-400" data-settings-save>
                Save Privacy Preferences
            </button>
        </form>
    </article>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-settings-form]').forEach(form => {
            const storeKey = `settings:${form.dataset.settingsForm}`;
            const saved = localStorage.getItem(storeKey);
            if (saved) {
                try {
                    const values = JSON.parse(saved);
                    Object.entries(values).forEach(([key, value]) => {
                        const field = form.elements.namedItem(key);
                        if (!field) return;
                        if (field.type === 'checkbox') {
                            field.checked = Boolean(value);
                        } else if (field.type === 'radio') {
                            const radio = form.querySelector(`[name="${key}"][value="${value}"]`);
                            if (radio) radio.checked = true;
                        } else {
                            field.value = value;
                        }
                    });
                } catch (error) {
                    console.warn('Unable to parse saved settings', error);
                }
            }

            form.querySelectorAll('[data-settings-save]').forEach(button => {
                button.addEventListener('click', () => {
                    const payload = {};
                    Array.from(form.elements).forEach(element => {
                        if (!element.name) return;
                        if (element.type === 'checkbox') {
                            payload[element.name] = element.checked;
                        } else if (element.type === 'radio') {
                            if (element.checked) payload[element.name] = element.value;
                        } else {
                            payload[element.name] = element.value;
                        }
                    });
                    localStorage.setItem(storeKey, JSON.stringify(payload));
                    button.textContent = 'Saved!';
                    setTimeout(() => (button.textContent = button.dataset.originalLabel || 'Save'), 1500);
                });
                if (!button.dataset.originalLabel) {
                    button.dataset.originalLabel = button.textContent;
                }
            });
        });
    });
</script>
@endpush
@endsection
