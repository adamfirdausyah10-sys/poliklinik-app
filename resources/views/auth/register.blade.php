<x-layouts.guest :title="'Register'">
    <div class="card card-outline card-success">
        <div class="card-header text-center">
            <b>Register Pasien</b>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf

                <div class="input-group mb-3">
                    <input type="text" name="nama" class="form-control"
                           placeholder="Nama lengkap" value="{{ old('nama') }}" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="role" value="pasien">

                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control"
                           placeholder="Email" value="{{ old('email') }}" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control"
                           placeholder="Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="password" name="password_confirmation" class="form-control"
                           placeholder="Konfirmasi Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success btn-block">
                    Daftar
                </button>
            </form>

            <p class="mt-3 mb-0">
                <a href="{{ route('login') }}">Sudah punya akun? Login</a>
            </p>
        </div>
    </div>
</x-layouts.guest>
