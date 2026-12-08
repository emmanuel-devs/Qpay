@extends('layouts.auth')

@section('content')
    <h2 style="font-size: 2rem; margin-bottom: 2rem; text-align: center;">
        <i class="fa-solid fa-user-gear" style="margin-right: 15px; color: var(--primary);"></i> CREATE ACCOUNT
    </h2>

    @php
        $initialStep = 1;
        if ($errors->has('password') || $errors->has('password_confirmation')) {
            $initialStep = 2;
        } elseif ($errors->has('referral_code')) {
            $initialStep = 3;
        } elseif ($errors->has('name') || $errors->has('email')) {
            $initialStep = 1;
        }
    @endphp

    <!-- Stepper indicator -->
    <div class="stepper" style="margin-bottom: 3rem;">
        <div style="display: flex; justify-content: space-between; position: relative;">
            <div style="position: absolute; top: 16px; left: 10%; right: 10%; height: 2px; background: var(--border); z-index: 1;"></div>
            <div id="step-progress" style="position: absolute; top: 16px; left: 10%; width: 0%; height: 2px; background: var(--primary); z-index: 2; transition: 0.3s ease;"></div>

            <div class="step-node" data-step="1" style="text-align: center; z-index: 3; flex: 1; display: flex; flex-direction: column; align-items: center; cursor: pointer;">
                <div class="step-circle" style="width: 34px; height: 34px; border-radius: 50%; background: var(--bg-surface); border: 2px solid var(--border); display: flex; align-items: center; justify-content: center; font-family: 'JetBrains Mono', monospace; font-size: 0.85rem; font-weight: 600; color: var(--text-dim); transition: 0.3s;">1</div>
                <div class="step-label mono" style="font-size: 0.65rem; margin-top: 0.5rem; color: var(--text-dim); text-transform: uppercase;">Account</div>
            </div>

            <div class="step-node" data-step="2" style="text-align: center; z-index: 3; flex: 1; display: flex; flex-direction: column; align-items: center; cursor: pointer;">
                <div class="step-circle" style="width: 34px; height: 34px; border-radius: 50%; background: var(--bg-surface); border: 2px solid var(--border); display: flex; align-items: center; justify-content: center; font-family: 'JetBrains Mono', monospace; font-size: 0.85rem; font-weight: 600; color: var(--text-dim); transition: 0.3s;">2</div>
                <div class="step-label mono" style="font-size: 0.65rem; margin-top: 0.5rem; color: var(--text-dim); text-transform: uppercase;">Security</div>
            </div>

            <div class="step-node" data-step="3" style="text-align: center; z-index: 3; flex: 1; display: flex; flex-direction: column; align-items: center; cursor: pointer;">
                <div class="step-circle" style="width: 34px; height: 34px; border-radius: 50%; background: var(--bg-surface); border: 2px solid var(--border); display: flex; align-items: center; justify-content: center; font-family: 'JetBrains Mono', monospace; font-size: 0.85rem; font-weight: 600; color: var(--text-dim); transition: 0.3s;">3</div>
                <div class="step-label mono" style="font-size: 0.65rem; margin-top: 0.5rem; color: var(--text-dim); text-transform: uppercase;">Bonus</div>
            </div>
        </div>
    </div>

    <form id="reg-form" action="{{ route('register') }}" method="POST">
        @csrf
        
        <!-- Step 1: Account -->
        <div class="form-step" data-step="1">
            <div class="input-group">
                <label for="name"><i class="fa-solid fa-id-card" style="margin-right: 8px;"></i> FULL NAME</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Enter your full name">
                <div class="error-msg" id="err-name" style="display: none;"></div>
                @error('name')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-group">
                <label for="email"><i class="fa-solid fa-envelope" style="margin-right: 8px;"></i> EMAIL ADDRESS</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Enter your email address">
                <div class="error-msg" id="err-email" style="display: none;"></div>
                @error('email')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Step 2: Security -->
        <div class="form-step" data-step="2" style="display: none;">
            <div class="input-group">
                <label for="password"><i class="fa-solid fa-lock" style="margin-right: 8px;"></i> PASSWORD</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="password" placeholder="Create a strong password">
                    <i class="fa-solid fa-eye toggle-password" id="eye-icon-1" onclick="togglePassword('password', 'eye-icon-1')"></i>
                </div>
                <div class="error-msg" id="err-password" style="display: none;"></div>
                @error('password')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>

            <div class="input-group">
                <label for="password_confirmation"><i class="fa-solid fa-shield-check" style="margin-right: 8px;"></i> CONFIRM PASSWORD</label>
                <div class="password-wrapper">
                    <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm your password">
                    <i class="fa-solid fa-eye toggle-password" id="eye-icon-2" onclick="togglePassword('password_confirmation', 'eye-icon-2')"></i>
                </div>
                <div class="error-msg" id="err-password_confirmation" style="display: none;"></div>
            </div>
        </div>

        <!-- Step 3: Referral -->
        <div class="form-step" data-step="3" style="display: none;">
            <div class="input-group">
                <label for="referral_code"><i class="fa-solid fa-gift" style="margin-right: 8px;"></i> REFERRAL CODE (OPTIONAL)</label>
                <input type="text" name="referral_code" id="referral_code" value="{{ request('ref') ?? old('referral_code') }}" placeholder="Enter code for $10 bonus">
                <div class="error-msg" id="err-referral_code" style="display: none;"></div>
                @error('referral_code')
                    <div class="error-msg">{{ $message }}</div>
                @enderror
            </div>
            
            <div style="background: rgba(0, 255, 157, 0.05); border: 1px dashed var(--primary); padding: 1.5rem; margin-bottom: 1.5rem; border-radius: 4px; text-align: center;">
                <p class="mono" style="font-size: 0.8rem; color: var(--primary); margin: 0;">
                    <i class="fa-solid fa-circle-info" style="margin-right: 5px;"></i> Double check your details before finishing!
                </p>
            </div>
        </div>

        <div class="auth-buttons" style="display: flex; gap: 1rem; margin-top: 2.5rem;">
            <button type="button" id="prev-btn" class="cyber-btn" style="flex: 1; justify-content: center; display: none;">
                <i class="fa-solid fa-arrow-left" style="margin-right: 8px;"></i> BACK
            </button>
            <button type="button" id="next-btn" class="cyber-btn" style="flex: 1; justify-content: center; background: var(--primary); color: black;">
                NEXT <i class="fa-solid fa-arrow-right" style="margin-left: 8px;"></i>
            </button>
            <button type="button" id="submit-btn" class="cyber-btn" style="flex: 1; justify-content: center; background: var(--primary); color: black; display: none;">
                <i class="fa-solid fa-user-plus" style="margin-right: 8px;"></i> SUBMIT
            </button>
        </div>
    </form>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let currentStep = {{ $initialStep }};
            const form = document.getElementById('reg-form');
            const steps = document.querySelectorAll('.form-step');
            const nodes = document.querySelectorAll('.step-node');
            const progress = document.getElementById('step-progress');
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            const submitBtn = document.getElementById('submit-btn');

            // Set up input references
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');

            // Error display helpers
            function showError(id, message) {
                const el = document.getElementById('err-' + id);
                if (el) {
                    el.textContent = message;
                    el.style.display = 'block';
                }
            }

            function clearErrors() {
                document.querySelectorAll('.error-msg').forEach(el => {
                    if (el.id && el.id.startsWith('err-')) {
                        el.style.display = 'none';
                        el.textContent = '';
                    }
                });
            }

            function updateUI() {
                // Show/hide form steps
                steps.forEach(step => {
                    if (parseInt(step.dataset.step) === currentStep) {
                        step.style.display = 'block';
                    } else {
                        step.style.display = 'none';
                    }
                });

                // Update Stepper Nodes and progress bar
                nodes.forEach(node => {
                    const stepNum = parseInt(node.dataset.step);
                    const circle = node.querySelector('.step-circle');
                    const label = node.querySelector('.step-label');

                    if (stepNum < currentStep) {
                        // Completed
                        circle.style.borderColor = 'var(--primary)';
                        circle.style.color = 'var(--bg-black)';
                        circle.style.background = 'var(--primary)';
                        circle.style.boxShadow = '0 0 10px var(--primary-dim)';
                        label.style.color = 'var(--primary)';
                    } else if (stepNum === currentStep) {
                        // Current
                        circle.style.borderColor = 'var(--primary)';
                        circle.style.color = 'var(--primary)';
                        circle.style.background = 'var(--bg-surface)';
                        circle.style.boxShadow = '0 0 10px var(--primary-dim)';
                        label.style.color = 'var(--primary)';
                    } else {
                        // Future
                        circle.style.borderColor = 'var(--border)';
                        circle.style.color = 'var(--text-dim)';
                        circle.style.background = 'var(--bg-surface)';
                        circle.style.boxShadow = 'none';
                        label.style.color = 'var(--text-dim)';
                    }
                });

                // Progress line width
                const percentage = ((currentStep - 1) / (nodes.length - 1)) * 80; // 80% is the distance between step centers
                progress.style.width = percentage + '%';

                // Buttons visibility
                if (currentStep === 1) {
                    prevBtn.style.display = 'none';
                    nextBtn.style.display = 'inline-flex';
                    submitBtn.style.display = 'none';
                } else if (currentStep === 2) {
                    prevBtn.style.display = 'inline-flex';
                    nextBtn.style.display = 'inline-flex';
                    submitBtn.style.display = 'none';
                } else if (currentStep === 3) {
                    prevBtn.style.display = 'inline-flex';
                    nextBtn.style.display = 'none';
                    submitBtn.style.display = 'inline-flex';
                }

                // Focus first input in active step (exclude initial load to prevent keyboard popups on mobile, but ok on action)
                const activeStepEl = document.querySelector(`.form-step[data-step="${currentStep}"]`);
                if (activeStepEl) {
                    const firstInput = activeStepEl.querySelector('input');
                    if (firstInput && document.activeElement !== document.body) {
                        firstInput.focus();
                    }
                }
            }

            function validateStep(step) {
                clearErrors();
                let valid = true;

                if (step === 1) {
                    if (!nameInput.value.trim()) {
                        showError('name', 'Full name is required.');
                        valid = false;
                    }
                    
                    const emailValue = emailInput.value.trim();
                    if (!emailValue) {
                        showError('email', 'Email address is required.');
                        valid = false;
                    } else {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(emailValue)) {
                            showError('email', 'Please enter a valid email address.');
                            valid = false;
                        }
                    }
                } else if (step === 2) {
                    const passwordVal = passwordInput.value;
                    const confirmVal = confirmInput.value;

                    if (!passwordVal) {
                        showError('password', 'Password is required.');
                        valid = false;
                    } else if (passwordVal.length < 8) {
                        showError('password', 'Password must be at least 8 characters long.');
                        valid = false;
                    }

                    if (passwordVal !== confirmVal) {
                        showError('password_confirmation', 'Passwords do not match.');
                        valid = false;
                    }
                }

                return valid;
            }

            nextBtn.addEventListener('click', function() {
                if (validateStep(currentStep)) {
                    currentStep++;
                    updateUI();
                }
            });

            prevBtn.addEventListener('click', function() {
                currentStep--;
                updateUI();
            });

            // Prevent enter key from submitting form early, route it to "next" instead
            form.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    if (currentStep < 3) {
                        nextBtn.click();
                    } else {
                        submitBtn.click();
                    }
                }
            });

            // Handle step click navigation (only to already validated or previous steps)
            nodes.forEach(node => {
                node.addEventListener('click', function() {
                    const targetStep = parseInt(node.dataset.step);
                    if (targetStep < currentStep) {
                        // Allow going back freely
                        currentStep = targetStep;
                        updateUI();
                    } else if (targetStep > currentStep) {
                        // Validate intermediate steps before allowing forward jump
                        let canJump = true;
                        for (let s = currentStep; s < targetStep; s++) {
                            if (!validateStep(s)) {
                                canJump = false;
                                break;
                            }
                        }
                        if (canJump) {
                            currentStep = targetStep;
                            updateUI();
                        }
                    }
                });
            });

            // Handle final submission click
            submitBtn.addEventListener('click', function() {
                if (validateStep(currentStep)) {
                    form.submit();
                }
            });

            // Initialize UI
            updateUI();
        });
    </script>
@endsection

@section('footer')
    <span style="color: var(--text-dim);">Already have an account?</span> 
    <a href="{{ route('login') }}" style="color: var(--primary); text-decoration: none;"><i class="fa-solid fa-right-to-bracket"></i> Sign In</a>
@endsection
