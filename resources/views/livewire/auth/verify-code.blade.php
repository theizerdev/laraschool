<div class="position-relative">
  <div class="authentication-wrapper authentication-cover">
    <div class="authentication-inner row m-0 min-vh-100 w-100">

      <!-- Left Hero Column -->
      <div class="d-none d-lg-flex col-lg-7 col-xl-7 p-0 position-relative auth-cover-left-section">
        <div class="auth-hero-backdrop"></div>
        <div class="auth-hero-content d-flex flex-column justify-content-between p-8 p-xl-12 w-100 h-100 position-relative">

          <!-- Top Institutional Header -->
          <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
              <div class="auth-hero-emblem d-flex align-items-center justify-content-center">
                <i class="icon-base ri ri-building-line text-white fs-4"></i>
              </div>
              <div>
                <h5 class="text-white mb-0 fw-bold">{{ config('app.name') }}</h5>
                <span class="badge bg-primary-subtle text-white border border-white-subtle px-2 py-1 rounded-pill small">
                  <i class="icon-base ri ri-map-pin-2-line me-1"></i>Sede El Paraíso
                </span>
              </div>
            </div>
            <div class="auth-hero-status-pill d-flex align-items-center gap-2">
              <span class="status-indicator-dot"></span>
              <span class="text-white small fw-semibold">Verificando Correo</span>
            </div>
          </div>

          <!-- Middle Content -->
          <div class="my-auto py-5">
            <div class="mb-4">
              <span class="auth-pill-tag mb-3 d-inline-flex align-items-center gap-2">
                <i class="icon-base ri ri-mail-check-line text-warning"></i> Verificación de Identidad
              </span>
              <h1 class="display-6 text-white fw-bolder mb-3 auth-hero-title">
                Confirma tu <span class="auth-text-gradient">Correo</span> Electrónico
              </h1>
              <p class="text-white-75 fs-6 mb-4 max-w-600">
                Para mantener la integridad de tu cuenta y la seguridad del sistema, necesitamos verificar que eres el propietario del correo registrado.
              </p>
            </div>
            <!-- Feature Cards -->
            <div class="row g-3 max-w-650">
              <div class="col-sm-4">
                <div class="auth-glass-feature-card">
                  <div class="feature-icon-wrapper bg-primary-subtle text-primary">
                    <i class="icon-base ri ri-mail-send-line"></i>
                  </div>
                  <h6 class="text-white mb-1 fw-semibold">Código en tu Correo</h6>
                  <p class="text-white-50 small mb-0">Revisa tu bandeja de entrada o spam</p>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="auth-glass-feature-card">
                  <div class="feature-icon-wrapper bg-success-subtle text-success">
                    <i class="icon-base ri ri-time-line"></i>
                  </div>
                  <h6 class="text-white mb-1 fw-semibold">Código Temporal</h6>
                  <p class="text-white-50 small mb-0">Válido por un tiempo limitado después del envío</p>
                </div>
              </div>
              <div class="col-sm-4">
                <div class="auth-glass-feature-card">
                  <div class="feature-icon-wrapper bg-warning-subtle text-warning">
                    <i class="icon-base ri ri-refresh-line"></i>
                  </div>
                  <h6 class="text-white mb-1 fw-semibold">Reenvío Disponible</h6>
                  <p class="text-white-50 small mb-0">Si no llegó el código, puedes solicitarlo de nuevo</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Bottom Footer -->
          <div class="d-flex align-items-center justify-content-between pt-4 border-top border-white-15">
            <span class="text-white-50 small">
              <i class="icon-base ri ri-secure-payment-line me-1"></i> Proceso seguro
            </span>
            <span class="text-white-50 small">{{ config('app.name') }} • Todos los derechos reservados</span>
          </div>
        </div>
      </div>
      <!-- /Left Hero Column -->

      <!-- Right Form Column -->
      <div class="col-12 col-lg-5 col-xl-5 d-flex align-items-center justify-content-center authentication-bg p-6 p-sm-10 p-md-12 min-vh-100">
        <div class="w-100 auth-form-container">

          <!-- Brand -->
          <div class="d-flex align-items-center gap-3 mb-6">
            <div class="auth-form-brand-icon">
              <svg width="34" height="22" viewBox="0 0 38 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M30.0944 2.22569C29.0511 0.444187 26.7508 -0.172113 24.9566 0.849138C23.1623 1.87039 22.5536 4.14247 23.5969 5.92397L30.5368 17.7743C31.5801 19.5558 33.8804 20.1721 35.6746 19.1509C37.4689 18.1296 38.0776 15.8575 37.0343 14.076L30.0944 2.22569Z" fill="var(--bs-primary, #696cff)" />
                <path d="M22.9676 2.22569C24.0109 0.444187 26.3112 -0.172113 28.1054 0.849138C29.8996 1.87039 30.5084 4.14247 29.4651 5.92397L22.5251 17.7743C21.4818 19.5558 19.1816 20.1721 17.3873 19.1509C15.5931 18.1296 14.9843 15.8575 16.0276 14.076L22.9676 2.22569Z" fill="var(--bs-primary, #696cff)" opacity="0.75" />
                <path d="M14.9558 2.22569C13.9125 0.444187 11.6122 -0.172113 9.818 0.849138C8.02377 1.87039 7.41502 4.14247 8.45833 5.92397L15.3983 17.7743C16.4416 19.5558 18.7418 20.1721 20.5361 19.1509C22.3303 18.1296 22.9391 15.8575 21.8958 14.076L14.9558 2.22569Z" fill="var(--bs-primary, #696cff)" opacity="0.5" />
                <path d="M7.82901 2.22569C8.87231 0.444187 11.1726 -0.172113 12.9668 0.849138C14.7611 1.87039 15.3698 4.14247 14.3265 5.92397L7.38656 17.7743C6.34325 19.5558 4.04298 20.1721 2.24875 19.1509C0.454514 18.1296 -0.154233 15.8575 0.88907 14.076L7.82901 2.22569Z" fill="var(--bs-primary, #696cff)" opacity="0.25" />
              </svg>
            </div>
            <div>
              <span class="d-block fw-bold text-heading fs-5 lh-1">{{ config('app.name') }}</span>
              <span class="text-muted small">Sede El Paraíso • Verificación de Correo</span>
            </div>
          </div>

          <!-- Header -->
          <div class="mb-5">
            <h3 class="mb-1 fw-bold text-heading">{{ __('auth_ui.verify_email_title') }} ✉️</h3>
            <p class="mb-0 text-muted">
              {{ __('auth_ui.verify_email_subtitle') }}
              <span class="fw-semibold text-primary">{{ Auth::user()->email }}</span>
            </p>
          </div>

          <!-- Alerts -->
          @if (session('resent'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
              <div class="d-flex align-items-center">
                <i class="icon-base ri ri-checkbox-circle-line me-2 fs-5"></i>
                <div>{{ session('resent') }}</div>
              </div>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          <!-- 6-digit OTP Form -->
          <form wire:submit="verifyCode" id="verifyCodeForm">

            <p class="mb-2 fw-semibold text-heading small">
              <i class="icon-base ri ri-keyboard-line me-1 text-muted"></i>
              {{ __('auth_ui.verification_code') }}
            </p>

            <!-- 6 OTP digit inputs -->
            <div class="mb-2">
              <div class="auth-input-wrapper d-flex align-items-center justify-content-between numeral-mask-wrapper gap-2" id="otpWrapperVerify">
                @for ($i = 0; $i < 6; $i++)
                  <input
                    type="tel"
                    class="form-control auth-input h-px-50 text-center numeral-mask otp-digit-input fs-4 fw-bold @if($hasError('code')) border-danger @endif"
                    maxlength="1"
                    data-index="{{ $i }}"
                    inputmode="numeric"
                    pattern="[0-9]"
                    autocomplete="off"
                    id="verify_otp_{{ $i }}"
                    {{ $i === 0 ? 'autofocus' : '' }}
                  />
                @endfor
              </div>
            </div>

            @if($hasError('code'))
              <div class="text-danger small mb-3 d-flex align-items-center gap-1">
                <i class="icon-base ri ri-alert-line"></i> {{ $getError('code') }}
              </div>
            @endif

            <div class="form-text mb-4 text-muted small">
              <i class="icon-base ri ri-information-line me-1"></i>
              Revisa tu bandeja de entrada y carpeta de spam si no ves el correo.
            </div>

            <!-- Verify Button -->
            <div class="mb-3">
              <button class="btn btn-primary btn-lg d-grid w-100 shadow-sm auth-submit-btn" type="submit" wire:loading.attr="disabled" wire:target="verifyCode" id="verifySubmitBtn">
                <span wire:loading.remove wire:target="verifyCode">
                  {{ __('auth_ui.verify_button') }} <i class="icon-base ri ri-arrow-right-line ms-1"></i>
                </span>
                <span wire:loading wire:target="verifyCode">
                  <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Verificando...
                </span>
              </button>
            </div>
          </form>

          <!-- Resend Code Form -->
          <form wire:submit="sendCode" class="mb-4">
            @if($canResend)
              <button class="btn btn-outline-primary d-grid w-100" type="submit" wire:loading.attr="disabled" wire:target="sendCode">
                <span wire:loading.remove wire:target="sendCode">
                  <i class="icon-base ri ri-mail-send-line me-1"></i>{{ __('auth_ui.resend_code') }}
                </span>
                <span wire:loading wire:target="sendCode">
                  <span class="spinner-border spinner-border-sm me-2" role="status"></span>Enviando...
                </span>
              </button>
            @else
              <button class="btn btn-outline-secondary d-grid w-100" type="button" disabled>
                <span class="d-flex align-items-center justify-content-center gap-2">
                  <i class="icon-base ri ri-timer-line"></i>
                  {{ __('auth_ui.resend_code') }} ({{ floor($resendCountdown/60) }}:{{ str_pad($resendCountdown%60, 2, '0', STR_PAD_LEFT) }})
                </span>
              </button>
            @endif
          </form>

          <!-- Logout Link -->
          <div class="text-center mt-2">
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('verify-logout-form').submit();"
               class="d-inline-flex align-items-center text-danger text-decoration-none fw-medium small hover-underline">
              <i class="icon-base ri ri-logout-box-line me-1"></i>
              Cerrar Sesión
            </a>
            <form id="verify-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </div>

          <!-- Copyright -->
          <div class="text-center mt-6">
            <p class="text-muted small mb-0">
              © {{ date('Y') }} {{ config('app.name') }} • El Paraíso. Todos los derechos reservados.
            </p>
          </div>

        </div>
      </div>
      <!-- /Right Form Column -->

    </div>
  </div>
</div>

@push('styles')
<style>
  .auth-cover-left-section {
    background-color: #0f172a;
    background-image: url('/assets/img/auth/login-campus.jpg');
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    min-height: 100vh;
  }
  .auth-hero-backdrop {
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(15, 23, 42, 0.82) 0%, rgba(30, 27, 75, 0.90) 100%);
    backdrop-filter: blur(1.5px);
    z-index: 1;
  }
  .auth-hero-content { z-index: 2; }
  .auth-hero-emblem {
    width: 44px; height: 44px;
    background: linear-gradient(135deg, #696cff 0%, #3b3dbf 100%);
    border-radius: 12px;
    box-shadow: 0 4px 14px rgba(105, 108, 255, 0.45);
  }
  .auth-hero-status-pill {
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    padding: 0.35rem 0.85rem;
    border-radius: 50rem;
  }
  .status-indicator-dot {
    width: 8px; height: 8px;
    background-color: #71dd37;
    border-radius: 50%;
    box-shadow: 0 0 10px #71dd37;
    animation: pulseDot 2s infinite ease-in-out;
  }
  @keyframes pulseDot {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.3); opacity: 0.6; }
  }
  .auth-pill-tag {
    background: rgba(255,255,255,0.14);
    border: 1px solid rgba(255,255,255,0.22);
    backdrop-filter: blur(8px);
    color: #ffffff;
    padding: 0.4rem 1rem;
    border-radius: 50rem;
    font-size: 0.825rem; font-weight: 500;
  }
  .auth-hero-title { letter-spacing: -0.02em; line-height: 1.2; text-shadow: 0 2px 10px rgba(0,0,0,0.3); }
  .auth-text-gradient {
    background: linear-gradient(135deg, #a5b4fc 0%, #c4b5fd 50%, #fbcfe8 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .text-white-75 { color: rgba(255,255,255,0.85); }
  .text-white-50 { color: rgba(255,255,255,0.65); }
  .border-white-15 { border-color: rgba(255,255,255,0.15) !important; }
  .auth-glass-feature-card {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 14px;
    padding: 1.1rem; height: 100%;
    transition: all 0.3s ease;
  }
  .auth-glass-feature-card:hover {
    background: rgba(255,255,255,0.14);
    border-color: rgba(255,255,255,0.3);
    transform: translateY(-3px);
  }
  .feature-icon-wrapper {
    width: 36px; height: 36px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.25rem; margin-bottom: 0.75rem;
  }
  .max-w-600 { max-width: 600px; }
  .max-w-650 { max-width: 650px; }
  .auth-form-container { max-width: 440px; }
  .auth-form-brand-icon {
    width: 46px; height: 46px;
    background: rgba(105,108,255,0.12);
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
  }
  /* OTP Digit Inputs */
  .otp-digit-input {
    flex: 1;
    max-width: 54px;
    min-width: 40px;
    height: 54px !important;
    border-radius: 10px !important;
    font-size: 1.6rem !important;
    font-weight: 700 !important;
    letter-spacing: 0 !important;
    text-align: center;
    padding: 0 !important;
    border: 2px solid var(--bs-border-color);
    transition: all 0.2s ease;
    caret-color: var(--bs-primary);
  }
  .otp-digit-input:focus {
    border-color: var(--bs-primary) !important;
    box-shadow: 0 0 0 0.2rem rgba(105,108,255,0.2) !important;
    outline: none;
  }
  .otp-digit-input.otp-filled {
    border-color: var(--bs-primary);
    background: rgba(105,108,255,0.05);
  }
  .otp-digit-input.border-danger {
    border-color: var(--bs-danger) !important;
    box-shadow: 0 0 0 0.2rem rgba(255,77,73,0.15) !important;
  }
  .auth-submit-btn {
    border-radius: 10px; font-weight: 600;
    letter-spacing: 0.3px; padding: 0.75rem 1.25rem;
    transition: all 0.25s ease;
  }
  .auth-submit-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(105,108,255,0.35) !important;
  }
  .hover-underline:hover { text-decoration: underline !important; }
</style>
@endpush

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const otpWrapper = document.getElementById('otpWrapperVerify');
    const submitBtn = document.getElementById('verifySubmitBtn');
    const inputs = otpWrapper ? Array.from(otpWrapper.querySelectorAll('.otp-digit-input')) : [];

    function syncLivewire() {
      const value = inputs.map(i => i.value).join('');
      // Sync to Livewire model via dispatch
      if (window.Livewire) {
        const wireId = document.querySelector('[wire\\:id]')?.getAttribute('wire:id');
        if (wireId) {
          const component = Livewire.find(wireId);
          if (component) component.set('codeInputs', inputs.reduce((acc, inp, idx) => { acc[idx] = inp.value; return acc; }, {}));
        }
      }
      // Visual feedback
      inputs.forEach(inp => inp.classList.toggle('otp-filled', inp.value.length > 0));
      return value;
    }

    inputs.forEach((input, idx) => {
      input.addEventListener('keydown', function (e) {
        if (e.key === 'Backspace') {
          if (this.value === '' && idx > 0) {
            inputs[idx - 1].value = '';
            inputs[idx - 1].focus();
          } else {
            this.value = '';
          }
          syncLivewire();
          e.preventDefault();
        } else if (e.key === 'ArrowLeft' && idx > 0) {
          inputs[idx - 1].focus(); e.preventDefault();
        } else if (e.key === 'ArrowRight' && idx < inputs.length - 1) {
          inputs[idx + 1].focus(); e.preventDefault();
        } else if (e.key === 'Enter') {
          e.preventDefault();
          const val = syncLivewire();
          if (val.length === 6) submitBtn.click();
        }
      });

      input.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '').slice(-1);
        const val = syncLivewire();
        if (this.value && idx < inputs.length - 1) inputs[idx + 1].focus();
        if (val.length === 6) setTimeout(() => submitBtn.click(), 300);
      });

      input.addEventListener('paste', function (e) {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '').slice(0, 6);
        pasted.split('').forEach((char, i) => { if (inputs[i]) inputs[i].value = char; });
        syncLivewire();
        const nextEmpty = inputs.findIndex(inp => !inp.value);
        if (nextEmpty !== -1) inputs[nextEmpty].focus(); else inputs[5].focus();
      });
    });
  });
</script>
@endpush