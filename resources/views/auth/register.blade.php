<x-guest-layout>

    <style>
        .register-wrapper {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
        }

        .register-title {
            font-size: 28px;
            font-weight: 700;
            color: #111;
            margin-bottom: 8px;
        }

        .register-subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 25px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 48px;
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 18px;
            color: #666;
            padding: 4px;
        }

        .password-toggle:hover {
            color: #111;
        }

        .password-note {
            margin-top: 10px;
            padding: 12px 14px;
            background: #f7f7f7;
            border-left: 3px solid #111;
            border-radius: 4px;
            font-size: 12px;
            line-height: 1.6;
            color: #555;
        }

        .password-note strong {
            color: #111;
        }

        .password-rules {
            margin: 7px 0 0 18px;
            padding: 0;
        }

        .password-rules li {
            margin-bottom: 2px;
        }

        .register-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-top: 25px;
        }

        .login-link {
            font-size: 13px;
            color: #555;
            text-decoration: underline;
        }

        .login-link:hover {
            color: #111;
        }

        @media (max-width: 640px) {
            .register-wrapper {
                max-width: 100%;
            }

            .register-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .register-footer button {
                width: 100%;
                justify-content: center;
            }

            .login-link {
                text-align: center;
            }
        }
    </style>

    <div class="register-wrapper">

        <!-- TITLE -->
        <div class="mb-6">
            <h1 class="register-title">
                Create Account
            </h1>

            <p class="register-subtitle">
                Daftar untuk menjadi member IBEX Rainwear.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- NAME -->
            <div>
                <x-input-label
                    for="name"
                    :value="__('Name')"
                />

                <x-text-input
                    id="name"
                    class="block mt-1 w-full"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Masukkan nama lengkap"
                />

                <x-input-error
                    :messages="$errors->get('name')"
                    class="mt-2"
                />
            </div>


            <!-- EMAIL -->
            <div class="mt-4">
                <x-input-label
                    for="email"
                    :value="__('Email')"
                />

                <x-text-input
                    id="email"
                    class="block mt-1 w-full"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autocomplete="username"
                    placeholder="contoh@email.com"
                />

                <x-input-error
                    :messages="$errors->get('email')"
                    class="mt-2"
                />
            </div>


            <!-- PHONE -->
            <div class="mt-4">
                <x-input-label
                    for="phone"
                    :value="__('No. HP')"
                />

                <x-text-input
                    id="phone"
                    class="block mt-1 w-full"
                    type="tel"
                    name="phone"
                    :value="old('phone')"
                    autocomplete="tel"
                    placeholder="08xxxxxxxxxx"
                />

                <x-input-error
                    :messages="$errors->get('phone')"
                    class="mt-2"
                />
            </div>


            <!-- PASSWORD -->
            <div class="mt-4">

                <x-input-label
                    for="password"
                    :value="__('Password')"
                />

                <div class="password-wrapper">

                    <x-text-input
                        id="password"
                        class="block mt-1 w-full"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Masukkan password"
                    />

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword('password', this)"
                        aria-label="Tampilkan password"
                    >
                        👁
                    </button>

                </div>

                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-2"
                />

                <!-- PASSWORD NOTE -->
                <div class="password-note">

                    <strong>Password harus memenuhi:</strong>

                    <ul class="password-rules">
                        <li>Minimal 8 karakter</li>
                        <li>Mengandung huruf besar (A-Z)</li>
                        <li>Mengandung huruf kecil (a-z)</li>
                        <li>Mengandung angka (0-9)</li>
                        <li>Mengandung tanda baca/simbol (!@#$%^&*)</li>
                    </ul>

                </div>

            </div>


            <!-- CONFIRM PASSWORD -->
            <div class="mt-4">

                <x-input-label
                    for="password_confirmation"
                    :value="__('Confirm Password')"
                />

                <div class="password-wrapper">

                    <x-text-input
                        id="password_confirmation"
                        class="block mt-1 w-full"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi password"
                    />

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword('password_confirmation', this)"
                        aria-label="Tampilkan password"
                    >
                        👁
                    </button>

                </div>

                <x-input-error
                    :messages="$errors->get('password_confirmation')"
                    class="mt-2"
                />

            </div>


            <!-- FOOTER -->
            <div class="register-footer">

                <a
                    class="login-link"
                    href="{{ route('login') }}"
                >
                    {{ __('Already registered?') }}
                </a>

                <x-primary-button>
                    {{ __('Register') }}
                </x-primary-button>

            </div>

        </form>

    </div>


    <!-- PASSWORD TOGGLE -->
    <script>
        function togglePassword(inputId, button) {

            const input = document.getElementById(inputId);

            if (!input) {
                return;
            }

            if (input.type === 'password') {

                input.type = 'text';

                button.textContent = '🙈';

                button.setAttribute(
                    'aria-label',
                    'Sembunyikan password'
                );

            } else {

                input.type = 'password';

                button.textContent = '👁';

                button.setAttribute(
                    'aria-label',
                    'Tampilkan password'
                );
            }
        }
    </script>

</x-guest-layout>