<!-- Підключення Google reCAPTCHA -->
@php
    $recaptchaEnabled = filter_var($_ENV['RECAPTCHA_ENABLED'] ?? true, FILTER_VALIDATE_BOOLEAN);
@endphp

{{-- Скрипт reCAPTCHA (v3) вантажиться лише коли форму відкрили (loadRecaptchaV3): на сторінки без форми — ані байта
     від Google (швидкість, PageSpeed). Раніше — ще й v2 без ключа на кожній сторінці. --}}

<!-- Логіка Alpine.js винесена в скрипт -->
<script>
    // Тексти форми мовою сторінки (lang/*.php → order_form.js)
    const i18n = {!! t_json('order_form.js') !!};

    document.addEventListener('alpine:init', () => {
        Alpine.data('orderForm', () => ({
            showModal: false,
            orderType: 'monthly', // monthly, yearly, enterprise
            formData: {}, // Динамічні дані

            // Стани UI
            loading: false,      // Загальний спінер
            submitting: false,   // Спінер на кнопці
            viewState: 'form',   // 'form', 'success_new', 'success_exists', 'success_activated'

            successMessage: '',
            generalError: null,
            fieldErrors: {},

            siteKey: '{{ $_ENV['RECAPTCHA_SITE_KEY'] ?? '' }}',
            recaptchaEnabled: {{ $recaptchaEnabled ? 'true' : 'false' }},
            plans: [],

            // Resend Logic
            resendLoading: false,
            resendTimer: 0,
            registeredEmail: null,

            // Draft Logic
            draftKey: 'registrationDraft',
            storageKey: 'g24_registration_state',

            // Конфігурація форм (Fallback)
            forms: {
                register_park: {
                    fields: [
                        {name: "owner_name", type: "text", required: true, label: i18n.fields.name, placeholder: i18n.fields.name_placeholder},
                        {name: "owner_email", type: "email", required: true, label: i18n.fields.email_login, placeholder: "email@example.com"},
                        {name: "park_name", type: "text", required: true, label: i18n.fields.park_name, placeholder: i18n.fields.park_name_placeholder},
                        {name: "phone", type: "tel", required: true, label: i18n.fields.phone, placeholder: "+380 ..."},
                        {name: "plan", type: "hidden", required: true, default: "monthly"}
                    ]
                },
                lead: {
                    fields: [
                        {name: "name", type: "text", required: false, label: i18n.fields.name, placeholder: i18n.fields.name_placeholder},
                        {name: "email", type: "email", required: true, label: "Email", placeholder: "email@example.com"},
                        {name: "phone", type: "tel", required: false, label: i18n.fields.phone, placeholder: "+380 ..."},
                        {name: "message", type: "textarea", required: true, label: i18n.fields.message, placeholder: i18n.fields.message_placeholder},
                        {name: "type", type: "hidden", required: false, default: "general"}
                    ]
                }
            },

            activeFormKey: 'register_park',

            init() {
                if (window.landingConfig) {
                    this.applyConfig(window.landingConfig);
                } else {
                    this.fetchConfig();
                }

                // Відновлення таймера
                const state = this.getState();
                if (state.lastResend) {
                    const diff = Math.floor((Date.now() - state.lastResend) / 1000);
                    if (diff < 60) {
                        this.startResendTimer(60 - diff);
                    }
                }

                // Авто-збереження чернетки
                this.$watch('formData', (val) => {
                    if (this.activeFormKey === 'register_park' && this.viewState === 'form') {
                        if (Object.keys(val).length > 0) {
                            this.updateState({ draft: val });
                        }
                    }
                });

                // Відстеження закриття модалки (клік на хрестик або фон); відкрили — підвантажити reCAPTCHA
                this.$watch('showModal', (value) => {
                    if (value === false) {
                        this.sendAbandonedData();
                    } else if (this.recaptchaEnabled && this.siteKey && this.siteKey !== 'YOUR_V3_SITE_KEY') {
                        this.loadRecaptchaV3(this.siteKey);
                    }
                });

                // Відстеження закриття вкладки браузера
                window.addEventListener('beforeunload', () => {
                    if (this.showModal) {
                        this.sendAbandonedData();
                    }
                });

                window.addEventListener('open-order-modal', (event) => {
                    this.showModal = true;
                    this.orderType = event.detail.type || 'monthly';
                    this.updateActiveForm();

                    // Скидаємо стан
                    this.viewState = 'form';
                    this.generalError = null;
                    this.fieldErrors = {};

                    this.initFormData();
                    this.restoreDraft();

                    // Перевіряємо статус при відкритті
                    this.checkRegistrationStatus();

                    if (this.recaptchaEnabled) {
                        this.waitForRecaptcha();
                    }
                });

                this.$watch('orderType', (value) => {
                    this.updateActiveForm();
                    if (this.activeFormKey === 'register_park') {
                        this.formData.plan = value;
                    }
                });
            },

            // --- Storage Helpers ---
            getState() {
                try {
                    return JSON.parse(localStorage.getItem(this.storageKey)) || {};
                } catch (e) {
                    return {};
                }
            },

            updateState(newData) {
                const state = this.getState();
                const updated = { ...state, ...newData };
                localStorage.setItem(this.storageKey, JSON.stringify(updated));
            },
            // -----------------------

            sendAbandonedData() {
                if (this.activeFormKey === 'register_park' &&
                    this.viewState === 'form' &&
                    this.formData.owner_email &&
                    !this.submitting) { // Не відправляти, якщо йде процес сабміту

                    const data = JSON.stringify(this.formData);
                    const blob = new Blob([data], {type: 'application/json'});
                    navigator.sendBeacon('/api/abandoned', blob);
                }
            },

            restoreDraft() {
                if (this.activeFormKey !== 'register_park') return;

                const state = this.getState();
                if (state.draft) {
                    try {
                        // Копіюємо поля, зберігаючи plan актуальним
                        this.formData = { ...this.formData, ...state.draft };
                        this.formData.plan = this.orderType;
                    } catch (e) {}
                }
            },

            checkRegistrationStatus() {
                if (this.activeFormKey !== 'register_park') return;

                const state = this.getState();
                let emailToCheck = null;

                // Пріоритет 1: Успішна реєстрація в минулому
                if (state.registration && state.registration.email) {
                    emailToCheck = state.registration.email;
                }
                // Пріоритет 2: Email з чернетки
                else if (this.formData.owner_email && this.isValidEmail(this.formData.owner_email)) {
                    emailToCheck = this.formData.owner_email;
                }

                if (emailToCheck) {
                    this.checkUserStatus(emailToCheck);
                }
            },

            isValidEmail(email) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            },

            async checkUserStatus(email) {
                this.loading = true;
                try {
                    const response = await apiFetch('/api/check-status', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ email: email })
                    });

                    const data = await response.json();

                    if (data.exists) {
                        this.registeredEmail = email;
                        if (data.is_activated) {
                            this.viewState = 'success_activated';
                            this.successMessage = i18n.status.already_active;
                        } else {
                            this.viewState = 'success_exists';
                            this.successMessage = i18n.status.not_activated;
                        }
                    } else {
                        // Якщо юзера немає в базі - показуємо форму
                        this.viewState = 'form';
                        // Якщо ми думали, що він є (з localStorage), то очищаємо цей запис
                        const state = this.getState();
                        if (state.registration && state.registration.email === email) {
                            delete state.registration;
                            localStorage.setItem(this.storageKey, JSON.stringify(state));
                        }
                    }
                } catch (e) {
                    console.error('Check status error:', e);
                    this.viewState = 'form';
                } finally {
                    this.loading = false;
                }
            },

            loadRecaptchaV3(siteKey) {
                if (!this.recaptchaEnabled) return;
                if (document.getElementById('recaptcha-script-modal')) return;
                if (document.getElementById('recaptcha-script')) return;

                const script = document.createElement('script');
                script.id = 'recaptcha-script-modal';
                script.src = `https://www.google.com/recaptcha/api.js?render=${siteKey}`;
                document.head.appendChild(script);
            },

            waitForRecaptcha() {
                if (!this.recaptchaEnabled) return;
                let attempts = 0;
                const check = () => {
                    if (typeof grecaptcha !== 'undefined' && grecaptcha.ready) {
                        // Ready
                    } else if (attempts < 20) {
                        attempts++;
                        setTimeout(check, 500);
                    }
                };
                check();
            },

            updateActiveForm() {
                if (this.orderType === 'enterprise') {
                    this.activeFormKey = 'lead';
                } else {
                    this.activeFormKey = 'register_park';
                }
            },

            initFormData() {
                const fields = this.forms[this.activeFormKey].fields;
                fields.forEach(field => {
                    if (field.default !== undefined) {
                        this.formData[field.name] = field.default;
                    } else {
                        if (field.name === 'plan' && this.activeFormKey === 'register_park') {
                            this.formData[field.name] = this.orderType;
                        }
                        else if (field.name === 'type' && this.activeFormKey === 'lead' && this.orderType === 'enterprise') {
                            this.formData[field.name] = 'enterprise';
                        }
                        else {
                            this.formData[field.name] = '';
                        }
                    }
                });
                this.formData.agreement = true;
            },

            applyConfig(data) {
                if (data.plans) this.plans = data.plans;

                // Ключ — запам'ятати; скрипт reCAPTCHA вантажиться, коли форму відкрили (showModal)
                if (this.recaptchaEnabled && data.recaptcha_site_key) {
                    this.siteKey = data.recaptcha_site_key;
                }

                // Склад полів — з кабінету; підписи й підказки — мовою сторінки зі словника лендінгу
                // (кабінет віддає їх українською, а кеш конфігу один на всі мови)
                if (data.forms) {
                    for (const [key, form] of Object.entries(data.forms)) {
                        const own = Object.fromEntries((this.forms[key]?.fields ?? []).map((f) => [f.name, f]));
                        form.fields = (form.fields ?? []).map((f) => own[f.name] ? { ...f, label: own[f.name].label, placeholder: own[f.name].placeholder } : f);
                    }
                    this.forms = data.forms;
                }
            },

            fetchConfig() {
                apiFetch('/api/config')
                    .then(response => {
                        if (!response.ok) throw new Error('Network response was not ok');
                        return response.json();
                    })
                    .then(data => {
                        this.applyConfig(data);
                    })
                    .catch(err => console.error('Failed to load config:', err));
            },

            async getRecaptchaToken(action = 'register_park') {
                if (!this.recaptchaEnabled) return '';
                if (!this.siteKey || this.siteKey === 'YOUR_V3_SITE_KEY') return '';

                // Скрипт міг ще не завантажитись (форму щойно відкрили) — підвантажити й дочекатися (до 10 с)
                this.loadRecaptchaV3(this.siteKey);
                for (let i = 0; i < 50 && !(typeof grecaptcha !== 'undefined' && grecaptcha.ready); i++) {
                    await new Promise((r) => setTimeout(r, 200));
                }
                if (typeof grecaptcha === 'undefined') return '';

                return new Promise((resolve) => {
                    grecaptcha.ready(() => {
                        grecaptcha.execute(this.siteKey, {action: action}).then((token) => {
                            resolve(token);
                        });
                    });
                });
            },

            get modalTitle() {
                if (this.orderType === 'enterprise') return i18n.title.enterprise;
                return i18n.title.register;
            },

            get buttonText() {
                if (this.submitting) return i18n.button.processing;
                if (this.orderType === 'enterprise') return i18n.button.consultation;
                return i18n.button.create;
            },

            get activeFields() {
                return this.forms[this.activeFormKey].fields;
            },

            async submitForm() {
                this.generalError = null;
                this.fieldErrors = {};

                if (!this.formData.agreement) {
                    this.generalError = i18n.errors.consent;
                    return;
                }

                let hasEmptyRequired = false;
                this.activeFields.forEach(field => {
                    if (field.required && !this.formData[field.name] && field.type !== 'hidden') {
                        this.fieldErrors[field.name] = i18n.errors.required;
                        hasEmptyRequired = true;
                    }
                });

                if (hasEmptyRequired) return;

                this.submitting = true;

                let action = this.activeFormKey === 'lead' ? 'lead_form' : 'register_park';
                let captchaToken = '';
                if (this.recaptchaEnabled) {
                    try {
                        captchaToken = await this.getRecaptchaToken(action);
                    } catch (e) {
                        console.error('Recaptcha error:', e);
                    }
                } else {
                    captchaToken = '';
                }

                let url = this.activeFormKey === 'lead' ? '/api/lead' : '/api/register';

                let payload = { ...this.formData };
                if (captchaToken) {
                    payload['g-recaptcha-response'] = captchaToken;
                }

                apiFetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                })
                .then(async response => {
                    const data = await response.json();
                    this.submitting = false;

                    if (response.ok || response.status === 409) {
                        if (this.activeFormKey === 'register_park') {
                            this.successMessage = i18n.status.registered;
                        } else {
                            this.successMessage = data.message || i18n.status.lead_accepted;
                        }

                        // Analytics (partials/analytics): нова реєстрація парку — sign_up, заявка на консультацію — generate_lead.
                        // 409 — такий email уже зареєстровано: не нова заявка.
                        if (response.ok && window.g24Track) {
                            const plan = this.formData.plan || undefined;
                            if (this.activeFormKey === 'register_park') {
                                window.g24Track('sign_up', { method: 'landing_form', plan });
                            } else {
                                window.g24Track('generate_lead', { lead_type: this.activeFormKey, plan });
                            }
                        }

                        if (this.activeFormKey === 'register_park') {
                            this.registeredEmail = this.formData.owner_email;

                            // Очищаємо чернетку
                            const state = this.getState();
                            delete state.draft;

                            // Зберігаємо факт реєстрації
                            state.registration = {
                                email: this.registeredEmail,
                                timestamp: Date.now()
                            };
                            localStorage.setItem(this.storageKey, JSON.stringify(state));

                            if (data.is_activated) {
                                this.viewState = 'success_activated';
                            } else if (response.status === 409) {
                                this.viewState = 'success_exists';
                            } else {
                                this.viewState = 'success_new';
                            }
                        } else {
                            this.viewState = 'success_new';
                            this.formData = { agreement: true };
                        }
                    } else {
                        if (response.status === 422 && data.errors) {
                            const apiErrors = data.errors;
                            Object.keys(apiErrors).forEach(key => {
                                this.fieldErrors[key] = apiErrors[key][0];
                            });

                            const knownKeys = this.activeFields.map(f => f.name);
                            const unknownErrors = Object.keys(apiErrors).filter(key => !knownKeys.includes(key));

                            if (unknownErrors.length > 0) {
                                this.generalError = apiErrors[unknownErrors[0]][0];
                            }
                        } else {
                            this.generalError = data.message || i18n.errors.server;
                        }
                    }
                })
                .catch(() => {
                    this.submitting = false;
                    this.generalError = i18n.errors.network;
                });
            },

            async resendEmail() {
                if (this.resendTimer > 0 || !this.registeredEmail) return;
                this.resendLoading = true;

                let captchaToken = '';
                if (this.recaptchaEnabled) {
                    try {
                        captchaToken = await this.getRecaptchaToken('resend_activation');
                    } catch (e) {}
                } else {
                    captchaToken = '';
                }

                apiFetch('/api/resend', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        email: this.registeredEmail,
                        'g-recaptcha-response': captchaToken
                    })
                })
                .then(async response => {
                    const data = await response.json();
                    this.resendLoading = false;

                    if (response.ok || response.status === 409) {
                        if (data.is_activated) {
                            this.viewState = 'success_activated';
                            this.successMessage = data.message || i18n.status.account_active;
                        } else {
                            this.successMessage = data.message || i18n.status.resent;
                            this.startResendTimer(60);
                        }
                    } else {
                        this.successMessage = data.message || i18n.errors.send;
                        if (response.status === 429) {
                            this.startResendTimer(60);
                        }
                    }
                })
                .catch(() => {
                    this.resendLoading = false;
                    this.successMessage = i18n.errors.network_short;
                });
            },

            startResendTimer(seconds) {
                this.resendTimer = seconds;
                this.updateState({ lastResend: Date.now() });
                const timer = setInterval(() => {
                    this.resendTimer--;
                    if (this.resendTimer <= 0) {
                        clearInterval(timer);
                    }
                }, 1000);
            }
        }));
    });
</script>

<!-- Модальне вікно -->
<div x-data="orderForm"
     x-show="showModal"
     style="display: none;"
     class="modal-overlay">

    <div class="modal-backdrop" @click="showModal = false"></div>

    <div class="modal-content">
        <button class="modal-close" @click="showModal = false">&times;</button>

        <h2 class="modal-title" x-text="modalTitle"></h2>

        <!-- Спінер завантаження -->
        <div x-show="loading" class="flex justify-center items-center h-64">
            <svg class="animate-spin h-10 w-10 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>

        <!-- Екран успіху -->
        <div x-show="!loading && viewState.startsWith('success')" x-cloak class="success-message">
            <div style="font-size: 3rem; margin-bottom: 1rem;">✅</div>
            <p x-text="successMessage"></p>

            <!-- Якщо новий або існує, але не активований -->
            <div x-show="viewState === 'success_new' || viewState === 'success_exists'">
                <p class="text-sm text-gray-500 mt-2">{{ t('order_form.success.check_email') }}</p>

                <div x-show="activeFormKey === 'register_park'" class="mt-6">
                    <button @click="resendEmail"
                            class="text-sm text-primary hover:underline disabled:opacity-50 disabled:cursor-not-allowed"
                            :disabled="resendLoading || resendTimer > 0">
                        <span x-show="!resendLoading && resendTimer === 0">{{ t('order_form.resend.button') }}</span>
                        <span x-show="resendLoading">{{ t('order_form.resend.sending') }}</span>
                        <span x-show="resendTimer > 0" x-text="{{ t_js('order_form.resend.wait_prefix') }} + resendTimer + {{ t_js('order_form.resend.wait_suffix') }}"></span>
                    </button>
                </div>
            </div>

            <!-- Якщо активований -->
            <div x-show="viewState === 'success_activated'" class="mt-6">
                <a href="https://app.g24.com.ua/login" target="_blank" class="inline-block bg-primary text-white font-bold py-2 px-6 rounded-lg hover:bg-blue-700 transition no-underline">
                    {{ t('order_form.success.login') }}
                </a>
                <div class="mt-4 text-xs text-gray-400">
                    {{ t('order_form.success.forgot') }} <a href="https://app.g24.com.ua/password/reset" target="_blank" class="text-primary hover:underline">{{ t('order_form.success.restore') }}</a>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100 text-xs text-gray-400">
                {{ t('order_form.help.text') }}
                <a href="{{ lurl('/contacts') }}" target="_blank" class="text-primary hover:underline inline-flex items-center gap-1">
                    {{ t('order_form.help.link') }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                </a>.
            </div>
        </div>

        <!-- Форма -->
        <form x-show="!loading && viewState === 'form'" @submit.prevent="submitForm" novalidate x-cloak>
            <div x-show="generalError" class="error-message" x-text="generalError"></div>

            <div x-show="orderType !== 'enterprise'" class="payment-type-selector">
                <label class="radio-label" :class="{ 'checked': orderType === 'monthly' }">
                    <input type="radio" name="orderType" value="monthly" x-model="orderType">
                    <div class="radio-content">
                        <span class="radio-title">{{ t('order_form.plans.monthly.title') }}</span>
                        <span class="radio-desc">{{ t('order_form.plans.monthly.text') }}</span>
                    </div>
                </label>
                <label class="radio-label" :class="{ 'checked': orderType === 'yearly' }">
                    <input type="radio" name="orderType" value="yearly" x-model="orderType">
                    <div class="radio-content">
                        <span class="radio-title">{{ t('order_form.plans.yearly.title') }}</span>
                        <span class="radio-desc badge-green">{{ t('order_form.plans.yearly.text') }}</span>
                    </div>
                </label>
            </div>

            <div x-show="orderType !== 'enterprise'" class="text-xs text-gray-400 mb-4 text-center">
                {{ t('order_form.plans.note') }}
            </div>

            <template x-for="field in activeFields" :key="field.name">
                <div class="form-group" x-show="field.type !== 'hidden'">
                    <label :for="'order-' + field.name">
                        <span x-text="field.label"></span>
                        <span x-show="field.required" class="text-red-500">*</span>
                    </label>

                    <template x-if="['text', 'email', 'tel'].includes(field.type)">
                        <input :type="field.type"
                               :id="'order-' + field.name"
                               :name="field.name"
                               x-model="formData[field.name]"
                               :placeholder="field.placeholder"
                               :class="{'border-red-500': fieldErrors[field.name]}">
                    </template>

                    <template x-if="field.type === 'textarea'">
                        <textarea :id="'order-' + field.name"
                                  :name="field.name"
                                  x-model="formData[field.name]"
                                  rows="3"
                                  :placeholder="field.placeholder"
                                  class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                                  :class="{'border-red-500': fieldErrors[field.name]}"></textarea>
                    </template>

                    <div x-show="fieldErrors[field.name]" x-text="fieldErrors[field.name]" class="text-red-500 text-xs mt-1"></div>
                </div>
            </template>

            <div class="form-group checkbox-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="agreement" x-model="formData.agreement" required>
                    <span>
                        {!! t('order_form.consent', [
                            'privacy' => '<a href="' . e(lurl('/privacy')) . '" target="_blank">' . e(t('order_form.consent_privacy')) . '</a>',
                            'offer' => '<a href="' . e(lurl('/offer')) . '" target="_blank">' . e(t('order_form.consent_offer')) . '</a>',
                        ]) !!}
                    </span>
                </label>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%" :disabled="submitting || !formData.agreement" x-text="buttonText"></button>

            @if($recaptchaEnabled)
            <div class="text-center text-xs text-gray-400 mt-2">
                This site is protected by reCAPTCHA and the Google
                <a href="https://policies.google.com/privacy" class="underline">Privacy Policy</a> and
                <a href="https://policies.google.com/terms" class="underline">Terms of Service</a> apply.
            </div>
            @endif
        </form>
    </div>
</div>

<style>
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow-y: auto;
        padding: 1rem;
    }

    .modal-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
    }

    .modal-content {
        background: white;
        padding: 2.5rem;
        border-radius: 1rem;
        width: 90%;
        max-width: 500px;
        position: relative;
        z-index: 1001;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        animation: modalSlideIn 0.3s ease-out;
        margin: auto;
    }

    @keyframes modalSlideIn {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .modal-close {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: none;
        border: none;
        font-size: 2rem;
        line-height: 1;
        cursor: pointer;
        color: #9ca3af;
    }

    .modal-title {
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        text-align: center;
        color: var(--secondary-color);
        font-weight: 700;
    }

    /* Payment Type Selector */
    .payment-type-selector {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .radio-label {
        display: flex;
        align-items: center;
        padding: 1rem;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .radio-label:hover {
        border-color: var(--primary-color);
        background-color: #f9fafb;
    }

    .radio-label.checked {
        border-color: var(--primary-color);
        background-color: #eff6ff;
        box-shadow: 0 0 0 1px var(--primary-color);
    }

    .radio-label input {
        margin-right: 1rem;
        accent-color: var(--primary-color);
        width: 1.2rem;
        height: 1.2rem;
    }

    .radio-content {
        display: flex;
        flex-direction: column;
    }

    .radio-title {
        font-weight: 600;
        color: var(--secondary-color);
        font-size: 0.95rem;
    }

    .radio-desc {
        font-size: 0.85rem;
        color: #6b7280;
    }

    .badge-green {
        color: #059669;
        font-weight: 500;
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.4rem;
        font-size: 0.9rem;
        font-weight: 500;
        color: #374151;
    }

    .form-group input {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        font-size: 1rem;
        transition: border-color 0.2s;
    }

    .form-group input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .success-message {
        text-align: center;
        padding: 2rem 0;
        color: #065f46;
    }

    .error-message {
        background: #fee2e2;
        color: #991b1b;
        padding: 0.75rem;
        border-radius: 0.5rem;
        margin-bottom: 1rem;
        text-align: center;
        font-size: 0.9rem;
    }

    .checkbox-group {
        margin-top: 1rem;
        margin-bottom: 1.5rem;
    }

    .checkbox-label {
        display: flex !important;
        align-items: flex-start;
        font-weight: 400 !important;
        font-size: 0.85rem;
        color: #4b5563;
        cursor: pointer;
    }

    .checkbox-label input {
        width: auto !important;
        margin-right: 0.75rem;
        margin-top: 0.2rem;
    }

    .checkbox-label a {
        color: var(--primary-color);
        text-decoration: underline;
    }

    button:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    /* Приховуємо бейдж рекапчі */
    .grecaptcha-badge { visibility: hidden; }

    /* Темна тема (views/layout ставить .dark на <html>) */
    .dark .modal-content { background: #0f172a; color: #cbd5e1; box-shadow: 0 25px 50px rgba(0, 0, 0, 0.6); }
    .dark .modal-title { color: #fff; }
    .dark .modal-close:hover { color: #fff; }
    .dark .radio-label { border-color: #334155; }
    .dark .radio-label:hover { background-color: #1e293b; }
    .dark .radio-label.checked { background-color: rgba(37, 99, 235, 0.12); }
    .dark .radio-title, .dark .form-group label { color: #e2e8f0; }
    .dark .radio-desc, .dark .checkbox-label { color: #94a3b8; }
    .dark .badge-green { color: #34d399; }
    .dark .form-group input { background: #020617; border-color: #334155; color: #fff; }
    .dark .success-message { color: #6ee7b7; }
    .dark .error-message { background: rgba(239, 68, 68, 0.12); color: #fca5a5; }
    .dark .checkbox-label a { color: #60a5fa; }
    [x-cloak] { display: none !important; }
</style>