<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="author" content="Aditya Tarsa" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="description" content="This is a login page template based on Bootstrap 5" />

    <title>Lupa Password</title>
    <link rel="icon" href="https://getbootstrap.com/docs/5.3/assets/img/favicons/favicon.ico" type="image/x-icon" />

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous" />

    <style>
        .bg-custom-gray {
            background-color: #201f1f3f;/
        }
    </style>
</head>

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
                            <h1 class="fs-4 card-title fw-bold mb-4">Lupa Password</h1>
                            <form>
                                <div class="mb-3">
                                    <label class="mb-2 text-muted">Email</label>
                                    <input id="email" type="email" class="form-control" name="email" required
                                        autofocus />
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        Kirim Link
                                    </button>
                                </div>
                                <div class="d-flex align-items-center my-3">
                                    <hr class="flex-grow-1" />
                                    <span class="mx-2 text-muted">atau</span>
                                    <hr class="flex-grow-1" />
                                </div>
                                <div class="text-center">
                                    <a class="form-text text-muted mb-3 text-center fw-bold"
                                        href="{{ url('buatakun') }}">
                                        Buat Akun
                                    </a>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer py-3 border-0 bg-custom-gray">
                            <div class="text-center">
                                Punya Akun?
                                <a href="{{ url('login') }}" class="text-dark">Masuk</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>
