<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
        <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
        @vite(['resources/css/auth.css', 'resources/js/auth.js', 'resources/css/app.css', 'resources/js/app.js'])
        <title>Lapak Baca | Halaman Authentikasi</title>
    </head>

    <body>

        <div class="container  {{session()->has('halaman_register') ? 'active' : ''}}">
            {{-- login --}}
            <div class="form-box login">
                <form action="{{route('login.post')}}" method="POST">
                    @csrf
                    <h1>Login</h1>
                    @if(session()->has('error'))
                        <div class="alert-auth error">
                            {{session('error')}}
                        </div>
                    @endif
                    @if(session()->has('sukses'))
                        <div class="alert-auth error">
                            {{session('sukses')}}
                        </div>
                    @endif
                    <div class="input-container">
                        <div class="input-box">
                            <input type="text" name="username_login" placeholder="Username...">
                            <i class='bx bxs-user'></i>
                        </div>
                        @error('username_login')
                            <p class="text-red-500 my-1">{{$message}} </p>
                        @enderror
                    </div>

                    <div class="input-container">
                        <div class="input-box">
                            <input type="password" name="password_login" class="show-password-input" placeholder="Password...">
                            <i class='bx bxs-show show-password-btn'></i>
                        </div>
                        @error('password_login')
                            <p class="text-red-500 my-1">{{$message}} </p>
                        @enderror
                    </div>

                    <button type="submit" class="btn">Login</button>
                </form>
            </div>

            {{-- regis --}}
            <div class="form-box register">
                <form action="{{route('register.post')}}" method="POST">
                    @csrf
                    <h1>Daftar Akun</h1>
                    @if(session()->has('error'))
                    <div class="alert-auth error">
                        {{session('error')}}
                    </div>
                    @endif
                    
                    <div class="input-container">
                        <div class="input-box">
                            <input type="text" name="nama" placeholder="Nama...">
                            <i class='bx bxs-user'></i>
                        </div>
                        @error('nama')
                            <p class="text-red-500 my-1">{{$message}} </p>
                        @enderror
                    </div>
                    <div class="input-container">
                        <div class="input-box">
                            <input type="text" name="username" placeholder="Username...">
                            <i class='bx bxs-user'></i>
                        </div>
                        @error('judul_buku')
                            <p class="text-red-500 my-1">{{$message}} </p>
                        @enderror
                    </div>
                    <div class="input-container">
                        <div class="input-box">
                            <input type="password" name="password" class="show-password-input" placeholder="Password...">
                            <i class='bx bxs-show show-password-btn'></i>
                        </div>
                        @error('password')
                            <p class="text-red-500 my-1">{{$message}} </p>
                        @enderror
                    </div>
                    <div class="input-container">
                        <div class="input-box">
                            <input type="password" name="password_confirmation" class="show-password-input" placeholder="Konfirmasi Password...">
                            <i class='bx bxs-show show-password-btn'></i>
                        </div>
                        @error('password_confirmation')
                            <p class="text-red-500 my-1">{{$message}} </p>
                        @enderror
                    </div>

                    <button type="submit" class="btn">Daftar</button>
                </form>
            </div>

            <div class="toggle-box">
                <div class="toggle-panel toggle-left">
                    <h1>Selamat Datang</h1>
                    <p>Kamu tidak punya akun ?</p>
                    <button class="btn register-move-btn">Daftar</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Kembali Membaca</h1>
                    <p>kamu sudah punya akun ?</p>
                    <button class="btn login-move-btn">Masuk</button>
                </div>
            </div>
        </div>

    </body>

</html>