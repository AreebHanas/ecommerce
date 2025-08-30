<section class="card shadow-lg border-0 mb-4 rounded-4">
    <div class="card-body">
        <p class="text-muted small mb-3">
            Update your account's profile information and email address.
        </p>

        <!-- Verification form -->
        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <!-- Profile update form -->
        <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('patch')

            <!-- Name -->
            <div class="mb-3">
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input 
                    id="name" 
                    name="name" 
                    type="text" 
                    class="form-control mt-1 rounded-3 shadow-sm border"
                    :value="old('name', $user->name)" 
                    required 
                    autofocus 
                    autocomplete="name" />
                <x-input-error class="text-danger small mt-2" :messages="$errors->get('name')" />
            </div>

            <!-- Email -->
            <div class="mb-3">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input 
                    id="email" 
                    name="email" 
                    type="email" 
                    class="form-control mt-1 rounded-3 shadow-sm border"
                    :value="old('email', $user->email)" 
                    required 
                    autocomplete="username" />
                <x-input-error class="text-danger small mt-2" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="alert alert-warning mt-3 small rounded-3">
                        <span class="fw-semibold">Your email address is unverified.</span>
                        <button form="send-verification" 
                            class="btn btn-sm btn-outline-primary ms-2 rounded-pill">
                            Resend Verification
                        </button>
                    </div>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 small text-success fw-semibold">
                            ✔ A new verification link has been sent to your email address.
                        </p>
                    @endif
                @endif
            </div>

            <!-- Save Button -->
            <div class="d-flex align-items-center gap-3 mt-4">
                <x-primary-button class="btn px-4 py-2 fw-bold rounded-pill" 
                    style="background: linear-gradient(90deg,#28a745,#218838); border: none;">
                    Save Changes
                </x-primary-button>

                @if (session('status') === 'profile-updated')
                    <span class="text-success small fw-semibold">✔ Profile Updated</span>
                @endif
            </div>
        </form>
    </div>
</section>

<!-- Extra Styling -->
<style>
    .form-control {
        transition: all 0.3s ease-in-out;
    }
    .form-control:focus {
        border-color: #28a745;
        box-shadow: 0 0 6px rgba(40, 167, 69, 0.4);
    }
    .btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        transition: all 0.2s ease-in-out;
    }
</style>
