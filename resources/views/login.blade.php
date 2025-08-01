@include('content.style')

<body>
    <section class="h-100">
        <div class="container h-100">
            <div class="row justify-content-sm-center h-100">
                <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-7 col-sm-9">
                    <div class="text-center my-5">
                        <img src="https://getbootstrap.com/docs/5.3/assets/brand/bootstrap-logo.svg" alt="logo"
                            width="100" />
                    </div>
                    <div class="card shadow-lg">
                        <div class="card-body p-5">
                            <h1 class="fs-4 card-title fw-bold mb-4">Login</h1>
                            <form>
                                <div class="mb-3">
                                    <label class="mb-2 text-muted">Email</label>
                                    <input id="email" type="email" class="form-control" name="email"
                                        placeholder="Example@gmail.com" required autofocus />
                                </div>

                                <div class="mb-3">
                                    <label class="mb-2 text-muted">Password</label>
                                    <input id="password" type="password" class="form-control" name="password"
                                        required />
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" name="remember" id="remember"
                                            class="form-check-input" />
                                        <label class="form-check-label">Remember Me</label>
                                    </div>
                                    <a href="{{ url('lupapassword') }}" class="text-decoration-none">Lupa Kata
                                        Sandi?</a>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Login</button>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer py-3 border-0 bg-custom-gray">
                            <div class="text-center">
                                Belum Punya Akun?
                                <a href="{{ url('buatakun') }}" class="text-dark">Buat Akun</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>
