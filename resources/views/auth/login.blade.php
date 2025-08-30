<x-guest-layout>
    <style>
        body {
            background: linear-gradient(135deg, #ffffff 80%, #d4f4d4 20%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .form-box {
            background: #ffffff;
            padding: 35px 30px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            text-align: center;
        }

        h2 {
            margin-bottom: 25px;
            color: #3b8140; /* soft green heading */
            font-weight: 700;
        }

        form input[type="email"],
        form input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin-top: 10px;
            border-radius: 8px;
            border: 1px solid #cde3cd;
            background-color: #f7faf7;
            box-sizing: border-box;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background-color: #6fcf6f; /* light green */
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #3b8140; /* darker green on hover */
        }

        .text-center {
            margin-top: 15px;
            font-size: 14px;
        }

        .text-center a {
            color: #3b8140;
            text-decoration: none;
            font-weight: 500;
        }

        .text-center a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="login-container">
        <div class="form-box">
            <h2>Login</h2>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <input id="email" type="email" name="email" placeholder="Email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />

                <!-- Password -->
                <input id="password" type="password" name="password" placeholder="Password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />

                <button type="submit" class="btn-login">Login</button>
            </form>

            <p class="text-center">
                Don't have an account? <a href="{{ route('register') }}">Register</a>
            </p>
        </div>
    </div>
</x-guest-layout>
