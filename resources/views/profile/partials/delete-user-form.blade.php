<section class="card shadow-lg border-0 mb-4 rounded-4">
    <div class="card-header bg-white border-0 d-flex align-items-center">
        <i class="fa fa-id-card me-2 text-success"></i>
        <h5 class="mb-0 fw-bold">Profile Information</h5>
    </div>

    <div class="card-body">
        <p class="text-muted small mb-3">
            Update your account's profile information and email address.
        </p>

        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('patch')

            <!-- Name Field -->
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

            <!-- Email Field -->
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
                    <div class="alert alert-warning small mt-3 d-flex align-items-center justify-content-between rounded-3 shadow-sm">
                        <span>⚠ Your email address is unverified.</span>
                        <button form="send-verification" class="btn btn-sm btn-outline-primary ms-2 rounded-pill px-3">
                            Resend
                        </button>
                    </div>
                @endif
            </div>

            <!-- Save Button -->
            <div class="d-flex align-items-center gap-3 mt-4">
                <x-primary-button class="btn px-4 py-2 fw-bold rounded-pill" style="background: linear-gradient(90deg,#59ab6e,#3d8b54); border: none;">
                    Save Changes
                </x-primary-button>

                @if (session('status') === 'profile-updated')
                    <span class="text-success small fw-semibold">✔ Profile Updated!</span>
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
        border-color: #59ab6e;
        box-shadow: 0 0 6px rgba(89, 171, 110, 0.4);
    }
    .btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        transition: all 0.2s ease-in-out;
    }
</style>
