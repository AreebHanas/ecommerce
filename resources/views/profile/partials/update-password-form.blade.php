<section class="card shadow-lg border-0 mb-4 rounded-4">

    <div class="card-body">

        <form method="post" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            @method('put')

            <!-- Current Password -->
            <div class="mb-3">
                <x-input-label for="update_password_current_password" :value="__('Current Password')" />
                <x-text-input 
                    id="update_password_current_password" 
                    name="current_password" 
                    type="password" 
                    class="form-control mt-1 rounded-3 shadow-sm border"
                    autocomplete="current-password" />
                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="text-danger small mt-2" />
            </div>

            <!-- New Password -->
            <div class="mb-3">
                <x-input-label for="update_password_password" :value="__('New Password')" />
                <x-text-input 
                    id="update_password_password" 
                    name="password" 
                    type="password" 
                    class="form-control mt-1 rounded-3 shadow-sm border"
                    autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password')" class="text-danger small mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
                <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
                <x-text-input 
                    id="update_password_password_confirmation" 
                    name="password_confirmation" 
                    type="password" 
                    class="form-control mt-1 rounded-3 shadow-sm border"
                    autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="text-danger small mt-2" />
            </div>

            <!-- Save Button -->
            <div class="d-flex align-items-center gap-3 mt-4">
                <x-primary-button class="btn px-4 py-2 fw-bold rounded-pill" style="background: linear-gradient(90deg,#007bff,#0056b3); border: none;">
                    Save Password
                </x-primary-button>

                @if (session('status') === 'password-updated')
                    <span class="text-success small fw-semibold">✔ Password Updated</span>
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
        border-color: #007bff;
        box-shadow: 0 0 6px rgba(0, 123, 255, 0.4);
    }
    .btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        transition: all 0.2s ease-in-out;
    }
</style>
