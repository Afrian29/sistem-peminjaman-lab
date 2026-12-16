@extends('layout.auth')
@section('title', 'Login')

@section('content')
    <div class="login-card">
        <h1>Masuk</h1>
        <p class="card-sub">Pakai email dan password akun Anda</p>
        <!-- password anda berhasil diubah -->
        @if(session('success'))
            <div class="alert alert-success" role="status">
                <span>{{ session('success') }}</span>
            </div>
        @endif
        <!-- email atau pasword salah -->
        @if ($errors->has('credentials'))
            <div class="alert alert-danger" role="alert">
                <span>{{ $errors->first('credentials') }}</span>
            </div>
        @endif

        <!-- form login -->
        <form id="login-form" method="POST" action="{{ url('/login') }}">
            @csrf

            <!-- email -->
            <div class="field">
                <label for="email">Email</label>
                <input class="input" type="email" id="email" name="email" value="{{ old('email') }}"
                    placeholder="email@gmail.com" autocomplete="username" required autofocus>
                @error('email')
                    <p class="field-error" id="email-error">{{ $message }}</p>
                @enderror
            </div>

            <!-- password -->
            <div class="field">
                <label for="password">Password</label>
                <div class="field-control">
                    <input class="input" type="password" id="password" name="password" placeholder="Masukkan password"
                        autocomplete="current-password" required>
                    <button class="field-toggle" type="button" id="toggle-password">
                        <i class="bi bi-eye icon-show"></i>
                        <i class="bi bi-eye-slash icon-hide"></i>
                    </button>
                </div>
                @error('password')
                    <p class="field-error" id="password-error">{{ $message }}</p>
                @enderror
            </div>

            <button class="btn-primary red-bg" type="submit" id="login-submit">Masuk</button>

        </form>
        <p class="forgot"><a class="link red-tx" href="{{ url('/lupa-password') }}">Lupa password?</a></p>
    </div>

    <div class="register-row">
        <span>Belum punya akun?</span>
        <a class="link red-tx" href="{{ url('/register') }}">Daftar di sini</a>
    </div>
    </div>
@endsection

@section('script')

    <script>
        const toggleBtn = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'text';
                passwordInput.type = isPassword ? 'password' : 'text';
                this.classList.toggle('is-revealed', isPassword);
            });
        }

    </script>

@endsection

</body>

</html>