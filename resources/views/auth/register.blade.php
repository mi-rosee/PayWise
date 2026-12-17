<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account - PayWise Payroll</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts Inter -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        dark: {
                            950: '#020617',
                            900: '#0F172A',
                            800: '#1E293B',
                            700: '#334155',
                        },
                        neon: {
                            emerald: '#10B981',
                            indigo: '#6366F1',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background:
                linear-gradient(rgba(2, 6, 23, 0.7), rgba(2, 6, 23, 0.7)),
                url("{{ asset('images/auth-background.jpg') }}") center / cover no-repeat fixed;
        }
        /* Custom high-contrast dark form inputs with glowing focus states */
        .form-input-dark {
            transition: all 0.2s ease-in-out;
            background-color: #020617;
            border-color: #334155;
            color: #f8fafc;
        }
        .form-input-dark:focus {
            outline: none;
            border-color: #10B981;
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.25);
        }
        .glow-emerald {
            box-shadow: 0 0 25px rgba(16, 185, 129, 0.2);
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4 sm:p-6 md:p-8 selection:bg-emerald-500 selection:text-slate-950">

<!-- Top-Right Issued Company Code Notification -->
<div id="code-toast"
     class="fixed top-5 right-5 z-50 max-w-sm w-full bg-slate-900 border border-emerald-500/40 text-white p-4 rounded-xl shadow-2xl transform -translate-y-[180%] transition-transform duration-300 ease-out">
    <div class="flex items-start gap-3">
        <div class="w-8 h-8 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 border border-emerald-500/30">
            <i class="fa-solid fa-key text-xs"></i>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-white">Company code ready!</p>
            <p class="text-xs text-slate-300 mt-0.5">
                HR has generated your code:
                <span id="code-toast-value" class="font-mono font-bold text-emerald-400"></span>
            </p>
            <div class="flex items-center gap-2 mt-3">
                <button type="button" onclick="applyGeneratedCode()"
                        class="px-3 py-1.5 rounded-lg bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-bold transition-colors cursor-pointer">
                    Fill code
                </button>
                <button type="button" onclick="hideCodeToast()"
                        class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition-colors cursor-pointer">
                    Dismiss
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Card Container -->
<div class="w-full max-w-md bg-slate-900 rounded-2xl shadow-2xl shadow-emerald-950/20 p-8 sm:p-8 border border-slate-800 relative glow-emerald transition-all duration-300 hover:scale-[1.01] hover:border-emerald-300/50 hover:shadow-emerald-600/20">
    <!-- App Header / Logo placeholder -->
    <div class="mb-6">
        <div class="flex items-center space-x-2 mb-3">
            <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-indigo-600 to-emerald-400 p-0.5 flex items-center justify-center shadow-lg">
                <div class="w-full h-full bg-slate-950 rounded-[6px] flex items-center justify-center">
                    <i class="fa-solid fa-wallet text-xs text-emerald-400"></i>
                </div>
            </div>
            <span class="font-extrabold text-lg text-white tracking-tight">Pay<span class="text-emerald-400">Wise</span></span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Create account</h1>
        <p class="text-sm text-slate-400 mt-1 font-medium">
            Already registered?
            <a href="{{ route('login') }}" class="text-emerald-400 font-bold hover:text-emerald-300 underline underline-offset-2 transition-colors">Sign in</a>
        </p>
    </div>

    <!-- Registration Form -->
    <form id="registrationForm" action="{{ route('register') }}" method="POST" onsubmit="handleFormSubmit(event)" novalidate class="space-y-4">
        @csrf

        <!-- First Name & Last Name Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
            <div>
                <label for="firstName" class="block text-xs font-extrabold text-slate-300 uppercase tracking-wider mb-1.5">First name</label>
                <input
                    type="text"
                    id="firstName"
                    name="firstName"
                    required
                    class="form-input-dark w-full px-3.5 py-2.5 rounded-lg text-sm placeholder-slate-600 font-normal border"
                >
                <span class="text-xs text-rose-400 font-semibold hidden mt-1" id="firstNameError">First name is required</span>
            </div>
            <div>
                <label for="lastName" class="block text-xs font-extrabold text-slate-300 uppercase tracking-wider mb-1.5">Last name</label>
                <input
                    type="text"
                    id="lastName"
                    name="lastName"
                    required
                    class="form-input-dark w-full px-3.5 py-2.5 rounded-lg text-sm placeholder-slate-600 font-normal border"
                >
                <span class="text-xs text-rose-400 font-semibold hidden mt-1" id="lastNameError">Last name is required</span>
            </div>
        </div>

        <!-- Work Email -->
        <div>
            <label for="workEmail" class="block text-xs font-extrabold text-slate-300 uppercase tracking-wider mb-1.5">Work email</label>
            <input
                type="email"
                id="workEmail"
                name="workEmail"
                placeholder="name@company.com"
                required
                class="form-input-dark w-full px-3.5 py-2.5 rounded-lg text-sm placeholder-slate-600 font-normal border"
            >
            <span class="text-xs text-rose-400 font-semibold hidden mt-1" id="emailError">Please enter a valid work email</span>
        </div>

        <!-- Company Code & Role Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
            <div>
                <label for="companyCode" class="block text-xs font-extrabold text-slate-300 uppercase tracking-wider mb-1.5">Company code</label>
                <input
                    type="text"
                    id="companyCode"
                    name="companyCode"
                    placeholder="e.g. ACME-1234"
                    required
                    class="form-input-dark w-full px-3.5 py-2.5 rounded-lg text-sm placeholder-slate-600 font-normal border"
                >
                <span class="text-xs text-rose-400 font-semibold hidden mt-1" id="companyCodeError">Please enter a code. Request a code in HR</span>
            </div>
            <div>
                <label for="role" class="block text-xs font-extrabold text-slate-300 uppercase tracking-wider mb-1.5">Role</label>
                <div class="relative">
                    <select
                        id="role"
                        name="role"
                        class="form-input-dark w-full px-3.5 py-2.5 rounded-lg text-sm appearance-none font-normal cursor-pointer pr-10 border"
                    >
                        <option value="Employee" class="bg-slate-900 text-slate-100" selected>Employee</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-extrabold text-slate-300 uppercase tracking-wider mb-1.5">Password</label>
            <div class="relative">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    required
                    class="form-input-dark w-full px-3.5 py-2.5 rounded-lg text-sm placeholder-slate-600 pr-10 font-normal border"
                >
                <button
                    type="button"
                    onclick="togglePasswordVisibility('password', 'passwordToggleIcon')"
                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-500 hover:text-emerald-400 transition-colors focus:outline-none"
                    aria-label="Toggle password visibility"
                >
                    <i id="passwordToggleIcon" class="fa-regular fa-eye text-sm"></i>
                </button>
            </div>
            <p class="text-xs text-slate-400 mt-1 font-normal">At least 8 characters, with a number and a symbol.</p>
            <span class="text-xs text-rose-400 font-semibold hidden mt-1" id="passwordError">Password must be at least 8 chars with a number and symbol</span>
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="confirmPassword" class="block text-xs font-extrabold text-slate-300 uppercase tracking-wider mb-1.5">Confirm password</label>
            <div class="relative">
                <input
                    type="password"
                    id="confirmPassword"
                    name="confirmPassword"
                    placeholder="Re-enter your password"
                    required
                    class="form-input-dark w-full px-3.5 py-2.5 rounded-lg text-sm placeholder-slate-600 pr-10 font-normal border"
                >
                <button
                    type="button"
                    onclick="togglePasswordVisibility('confirmPassword', 'confirmPasswordToggleIcon')"
                    class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-500 hover:text-emerald-400 transition-colors focus:outline-none"
                    aria-label="Toggle confirm password visibility"
                >
                    <i id="confirmPasswordToggleIcon" class="fa-regular fa-eye text-sm"></i>
                </button>
            </div>
            <span class="text-xs text-rose-400 font-semibold hidden mt-1" id="confirmPasswordError">Passwords do not match</span>
        </div>

        <!-- Terms Checkbox -->
        <div class="pt-2">
            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input
                        id="terms"
                        name="terms"
                        type="checkbox"
                        required
                        class="h-4 w-4 bg-slate-950 border-slate-700 rounded text-emerald-500 focus:ring-emerald-500 focus:ring-offset-slate-900 cursor-pointer accent-emerald-500"
                    >
                </div>
                <div class="ml-2.5 text-xs">
                    <label for="terms" class="text-slate-400 leading-normal cursor-pointer select-none">
                        I agree to the <a href="#" onclick="showToast('Terms of Use opened', 'info'); return false;" class="text-emerald-400 hover:underline">Terms of Use</a> and <a href="#" onclick="showToast('Privacy Policy opened', 'info'); return false;" class="text-emerald-400 hover:underline">Privacy Policy</a>, and confirm my company has authorised me to access payroll.
                    </label>
                </div>
            </div>
            <span class="text-xs text-rose-400 font-semibold hidden mt-1 block" id="termsError">You must accept the terms to continue</span>
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button
                type="submit"
                class="w-full py-3 px-4 bg-emerald-400 hover:bg-emerald-300 active:bg-emerald-500 text-slate-950 font-black rounded-lg shadow-lg shadow-emerald-500/20 hover:shadow-emerald-500/40 transition-all duration-200 text-sm flex items-center justify-center space-x-2 focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:ring-offset-2 focus:ring-offset-slate-900"
            >
                <span>Create account</span>
            </button>
        </div>
    </form>

    <!-- Footer Helper Note -->
    <div class="mt-6 pt-4 border-t border-slate-800 text-center">
        <p class="text-xs text-slate-400 font-medium">
            Don’t have a company code? <button type="button" onclick="requestCompanyCode()" class="text-emerald-400 font-bold hover:underline">Ask your HR Representative.</button>
        </p>
    </div>
</div>

<!-- Toast Notification Container -->
<div id="toast" class="fixed bottom-5 right-5 transform translate-y-20 opacity-0 transition-all duration-300 ease-out max-w-sm bg-slate-900 border border-slate-700 text-white text-xs px-4 py-3 rounded-xl shadow-2xl flex items-center space-x-2 z-50">
    <i id="toastIcon" class="fa-solid fa-circle-info text-emerald-400 text-base"></i>
    <span id="toastMessage" class="font-medium">Notification message</span>
</div>

<!-- Pending Approval Modal -->
<div id="successModal" class="fixed inset-0 bg-slate-950/80 backdrop-blur-md flex hidden items-center justify-center p-4 z-50 opacity-0 transition-opacity duration-300">
    <div class="bg-slate-900 border border-slate-700 rounded-2xl max-w-sm w-full p-6 text-center transform scale-95 transition-transform duration-300 shadow-2xl">
        <div class="w-12 h-12 bg-amber-500/10 border border-amber-500/30 text-amber-400 rounded-full flex items-center justify-center mx-auto mb-4 text-xl">
            <i class="fa-solid fa-clock"></i>
        </div>
        <h3 class="text-xl font-black text-white mb-1">Pending HR / Admin Approval</h3>
        <p class="text-xs text-slate-400 mb-6 leading-relaxed">
            Your account for <span id="userEmailDisplay" class="font-semibold text-emerald-400"></span> has been submitted. You cannot sign in yet until HR or Admin approves your account.
        </p>
        <a
            href="{{ route('login') }}"
            class="block w-full py-2.5 px-4 bg-emerald-400 hover:bg-emerald-300 text-slate-950 text-xs font-black rounded-lg shadow-lg shadow-emerald-500/20 transition-all"
        >
            Back to Sign In
        </a>
    </div>
</div>

<script>
    const CODE_NOTIFY_DELAY_MS = 18000; // 18 seconds (15-20s window)
    let requestedEmails = new Set();
    let shownCodesForEmail = new Set();
    let pendingCodeTimers = new Map();
    let latestIssuedCode = '';

    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    function showToast(message, type = 'info') {
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toastMessage');
        if (toast && toastMessage) {
            toastMessage.innerText = message;
            toast.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        }
    }

    function showCodeToast(code) {
        latestIssuedCode = code;
        const codeEl = document.getElementById('code-toast-value');
        const toastEl = document.getElementById('code-toast');
        if (codeEl) codeEl.textContent = code;
        if (toastEl) toastEl.style.transform = 'translateY(0)';
    }

    function hideCodeToast() {
        const toastEl = document.getElementById('code-toast');
        if (toastEl) toastEl.style.transform = 'translateY(-180%)';
    }

    function applyGeneratedCode() {
        const input = document.getElementById('companyCode');
        if (input && latestIssuedCode) {
            input.value = latestIssuedCode;
            input.dispatchEvent(new Event('input', { bubbles: true }));
        }
        hideCodeToast();
    }

    function scheduleCodeToastAfterDelay(email, code, elapsedSeconds = 0) {
        const normalizedEmail = email.toLowerCase();
        const key = `${normalizedEmail}:${code}`;
        if (shownCodesForEmail.has(key) || pendingCodeTimers.has(key)) {
            return;
        }

        const remainingMs = Math.max(0, CODE_NOTIFY_DELAY_MS - (elapsedSeconds * 1000));
        const timerId = setTimeout(() => {
            pendingCodeTimers.delete(key);
            if (shownCodesForEmail.has(key)) return;
            shownCodesForEmail.add(key);
            showCodeToast(code);
        }, remainingMs);

        pendingCodeTimers.set(key, timerId);
    }

    async function pollIssuedCodeStatus() {
        const workEmailInput = document.getElementById('workEmail');
        const email = workEmailInput ? workEmailInput.value.trim().toLowerCase() : '';

        if (!email || !requestedEmails.has(email)) {
            return;
        }

        try {
            const url = `/register/code-status?email=${encodeURIComponent(email)}`;
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) return;

            const data = await response.json();
            if (data && data.status === 'Issued' && data.company_code) {
                const elapsedSeconds = Number(data.seconds_since_issued ?? 0);
                scheduleCodeToastAfterDelay(email, data.company_code, elapsedSeconds);
            }
        } catch (error) {
            // Keep polling quietly until code is generated
        }
    }

    setInterval(pollIssuedCodeStatus, 3000);

    async function requestCompanyCode() {
        const firstName = document.getElementById('firstName');
        const lastName = document.getElementById('lastName');
        const workEmail = document.getElementById('workEmail');

        for (const field of [firstName, lastName, workEmail]) {
            if (!field.reportValidity()) {
                return;
            }
        }

        try {
            const response = await fetch("{{ route('registration-code-requests.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    firstName: firstName.value,
                    lastName: lastName.value,
                    workEmail: workEmail.value
                })
            });
            const data = await response.json();

            if (!response.ok) {
                const message = data.errors
                    ? Object.values(data.errors).flat()[0]
                    : (data.message || 'Could not send your request.');
                showToast(message, 'error');
                return;
            }

            requestedEmails.add(workEmail.value.trim().toLowerCase());
            showToast(data.message, 'success');
            pollIssuedCodeStatus();
        } catch (error) {
            console.error('Registration code request failed:', error);
            showToast('Could not contact HR. Please try again.', 'error');
        }
    }

    async function handleFormSubmit(e) {
        e.preventDefault();

        const companyCodeInput = document.getElementById('companyCode');
        if (!companyCodeInput || !companyCodeInput.value.trim()) {
            showToast('Please enter a code. Request a code in HR', 'error');
            if (companyCodeInput) companyCodeInput.focus();
            return;
        }

        const form = document.getElementById('registrationForm');
        const formData = new FormData(form);

        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        if (password !== confirmPassword) {
            showToast('Passwords do not match!', 'error');
            return;
        }

        try {
            const response = await fetch("{{ route('register') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();

            if (response.ok) {
                const email = document.getElementById('workEmail').value;
                const emailDisplay = document.getElementById('userEmailDisplay');
                if (emailDisplay) {
                    emailDisplay.innerText = email || 'user@company.com';
                }

                const modal = document.getElementById('successModal');
                if (modal) {
                    modal.classList.remove('hidden');
                    setTimeout(() => {
                        modal.classList.remove('opacity-0');
                    }, 10);
                }

                form.reset();
            } else {
                const firstError = data.message || 'Please enter a code. Request a code in HR';
                showToast(firstError, 'error');
                console.error('Validation errors:', data.errors);
            }
        } catch (error) {
            console.error('Network or server error:', error);
            showToast('An unexpected error occurred.', 'error');
        }
    }
</script>
</body>
</html>