<?php
$style = <<<CSS
<style>
    :root{
        --lg-bg-1:#0f172a;
        --lg-bg-2:#1d4ed8;
        --lg-bg-3:#84cc16;
        --lg-card:#ffffff;
        --lg-text:#111827;
        --lg-muted:#6b7280;
        --lg-line:#e5e7eb;
        --lg-accent:#84cc16;
        --lg-accent-dark:#65a30d;
        --lg-shadow:0 24px 60px rgba(15,23,42,.22);
    }

    *{
        box-sizing:border-box;
    }

    body{
        min-height:100vh;
        margin:0;
        font-family:Arial, sans-serif;
        color:var(--lg-text);
        background:
            radial-gradient(circle at top left, rgba(132,204,22,.18), transparent 22%),
            radial-gradient(circle at bottom right, rgba(255,255,255,.08), transparent 20%),
            linear-gradient(135deg, var(--lg-bg-1) 0%, #172554 35%, var(--lg-bg-2) 75%, #60a5fa 100%);
    }

    .login-wrapper{
        min-height:100vh;
        padding:28px 0;
    }

    .login-shell{
        max-width:1080px;
        margin:0 auto;
    }

    .login-card{
        border:none;
        border-radius:30px;
        overflow:hidden;
        background:rgba(255,255,255,.96);
        box-shadow:var(--lg-shadow);
        backdrop-filter:blur(10px);
    }

    .left-side{
        position:relative;
        padding:52px 42px;
        color:#fff;
        background:
            radial-gradient(circle at top left, rgba(132,204,22,.22), transparent 24%),
            linear-gradient(180deg, #0b1220 0%, #111827 55%, #16261a 100%);
        min-height:100%;
    }

    .left-side::after{
        content:"";
        position:absolute;
        right:-70px;
        bottom:-70px;
        width:220px;
        height:220px;
        border-radius:50%;
        background:rgba(132,204,22,.08);
    }

    .system-badge{
        width:78px;
        height:78px;
        border-radius:22px;
        background:linear-gradient(135deg, rgba(132,204,22,.95), rgba(190,242,100,.9));
        color:#1f2937;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:1.8rem;
        font-weight:900;
        box-shadow:0 16px 28px rgba(132,204,22,.24);
        margin-bottom:24px;
    }

    .brand-title{
        font-size:2rem;
        font-weight:900;
        line-height:1.08;
        margin-bottom:12px;
    }

    .brand-subtitle{
        color:rgba(255,255,255,.78);
        font-size:1rem;
        line-height:1.6;
        margin-bottom:28px;
        max-width:420px;
    }

    .feature-list{
        display:grid;
        gap:12px;
        margin:0;
        padding:0;
        list-style:none;
    }

    .feature-item{
        display:flex;
        align-items:flex-start;
        gap:12px;
        padding:14px 16px;
        border-radius:18px;
        background:rgba(255,255,255,.06);
        border:1px solid rgba(255,255,255,.08);
        backdrop-filter:blur(6px);
    }

    .feature-icon{
        width:34px;
        height:34px;
        border-radius:12px;
        background:rgba(132,204,22,.16);
        color:#bef264;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        flex-shrink:0;
        font-size:1rem;
    }

    .feature-text{
        color:rgba(255,255,255,.92);
        font-size:.95rem;
        line-height:1.45;
        font-weight:600;
    }

    .right-side{
        background:linear-gradient(180deg, #ffffff 0%, #fbfdf9 100%);
        padding:52px 42px;
    }

    .login-heading{
        text-align:center;
        margin-bottom:28px;
    }

    .login-heading h3{
        font-size:2rem;
        font-weight:900;
        margin-bottom:6px;
        color:#111827;
    }

    .login-heading p{
        margin-bottom:0;
        color:var(--lg-muted);
        font-size:.96rem;
    }

    .form-label{
        font-weight:800;
        color:#374151;
        margin-bottom:8px;
    }

    .input-wrap{
        position:relative;
    }

    .input-icon{
        position:absolute;
        left:16px;
        top:50%;
        transform:translateY(-50%);
        color:#9ca3af;
        font-size:1rem;
        pointer-events:none;
    }

    .form-control{
        border-radius:16px;
        min-height:56px;
        border:1px solid #dbe5d3;
        padding:14px 16px 14px 48px;
        font-size:.98rem;
        box-shadow:none;
        background:#fff;
    }

    .form-control:focus{
        border-color:var(--lg-accent);
        box-shadow:0 0 0 4px rgba(132,204,22,.12);
    }

    .password-toggle-btn{
        position:absolute;
        right:12px;
        top:50%;
        transform:translateY(-50%);
        border:none;
        background:transparent;
        color:#2563eb;
        font-weight:700;
        font-size:.9rem;
        padding:6px 8px;
    }

    .password-toggle-btn:hover{
        color:#1d4ed8;
    }

    .form-helper{
        color:var(--lg-muted);
        font-size:.84rem;
        margin-top:8px;
    }

    .btn-login{
        min-height:56px;
        border:none;
        border-radius:16px;
        font-weight:900;
        font-size:1rem;
        background:linear-gradient(135deg, var(--lg-accent), #a3e635);
        color:#16261a;
        box-shadow:0 16px 28px rgba(132,204,22,.22);
        transition:.2s ease;
    }

    .btn-login:hover{
        background:linear-gradient(135deg, #76bb16, #95d429);
        color:#16261a;
        transform:translateY(-1px);
    }

    .bottom-note{
        text-align:center;
        margin-top:24px;
        color:var(--lg-muted);
        font-size:.88rem;
        line-height:1.5;
    }

    .alert{
        border:none;
        border-radius:18px;
        box-shadow:0 12px 24px rgba(0,0,0,.05);
    }

    .alert-danger{
        background:#fef2f2;
        color:#991b1b;
    }

    .alert-danger ul{
        margin-bottom:0;
    }

    .portal-chip{
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:8px 14px;
        border-radius:999px;
        background:#f0fdf4;
        border:1px solid #d9f99d;
        color:#3f6212;
        font-size:.84rem;
        font-weight:800;
        margin-bottom:18px;
    }

    @media (max-width: 991px){
        .left-side,
        .right-side{
            padding:40px 28px;
        }

        .brand-title{
            font-size:1.7rem;
        }

        .login-heading h3{
            font-size:1.7rem;
        }
    }

    @media (max-width: 767px){
        .login-wrapper{
            padding:16px 0;
        }

        .login-card{
            border-radius:24px;
        }

        .left-side{
            display:none;
        }

        .right-side{
            padding:34px 22px 28px;
        }

        .login-heading h3{
            font-size:1.55rem;
        }

        .form-control{
            min-height:54px;
        }

        .btn-login{
            min-height:54px;
        }
    }
</style>
CSS;

$script = <<<JS
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('loginForm');
    const passwordInput = document.getElementById('password');
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');

    // Toggle password
    if (passwordInput && togglePasswordBtn) {
        togglePasswordBtn.addEventListener('click', function () {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                togglePasswordBtn.textContent = 'Hide';
            } else {
                passwordInput.type = 'password';
                togglePasswordBtn.textContent = 'Show';
            }
        });
    }

    // AJAX Login
    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const formData = new FormData(form);

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: formData
                });

                const data = await res.json();

                if (res.ok) {
                    // success login
                    window.location.href = data.redirect || '/dashboard';
                } else {
                    showErrors(data);
                }

            } catch (err) {
                alert('Something went wrong. Please try again.');
            }
        });
    }

    function showErrors(data) {
        let message = '';

        if (data.errors) {
            Object.values(data.errors).forEach(errArr => {
                message += errArr.join('\\n') + '\\n';
            });
        } else if (data.message) {
            message = data.message;
        }

        alert(message);
    }

});
</script>
JS;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Rental Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <?= $style ?>
</head>
<body>

    
<div class="container login-wrapper d-flex align-items-center justify-content-center">
    <div class="login-shell w-100">
        <div class="card login-card">
            <div class="row g-0">
                <div class="col-md-6 left-side d-flex flex-column justify-content-center">
                    <div class="system-badge">
                        <i class="bi bi-car-front-fill"></i>
                    </div>

                
                    <div class="brand-title">Vehicle Rental Management System</div>
                    <div class="brand-subtitle">
                        One secure portal for admin and employee access with fast vehicle, customer, and rental management.
                    </div>

                    <ul class="feature-list">
                        <li class="feature-item">
                            <span class="feature-icon"><i class="bi bi-car-front"></i></span>
                            <span class="feature-text">Manage vehicle records, pricing, images, and availability.</span>
                        </li>
                        <li class="feature-item">
                            <span class="feature-icon"><i class="bi bi-people"></i></span>
                            <span class="feature-text">Track customers, rental details, and booking transactions.</span>
                        </li>
                        <li class="feature-item">
                            <span class="feature-icon"><i class="bi bi-receipt"></i></span>
                            <span class="feature-text">Process rentals, print receipts, and monitor activity with ease.</span>
                        </li>
                        <li class="feature-item">
                            <span class="feature-icon"><i class="bi bi-shield-check"></i></span>
                            <span class="feature-text">Role-based access for authorized admin and employee users only.</span>
                        </li>
                    </ul>
                </div>

                <div class="col-md-6 right-side d-flex flex-column justify-content-center">
                    <div class="login-heading">
                        <div class="portal-chip">
                            <i class="bi bi-person-lock"></i>
                            Admin and Employee Portal
                        </div>
                        <h3>Sign In</h3>
                        <p>Enter your account credentials to continue.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <div class="input-wrap">
                                <span class="input-icon">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control"
                                    placeholder="Enter your email"
                                    required
                                    autofocus
                                >
                            </div>
                        </div>

                        <div class="mb-2">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-wrap">
                                <span class="input-icon">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control pe-5"
                                    placeholder="Enter your password"
                                    required
                                >
                                <button type="button" class="password-toggle-btn" id="togglePasswordBtn">
                                    Show
                                </button>
                            </div>
                            <div class="form-helper">Use your assigned admin or employee account.</div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-login w-100">
                                Login
                            </button>
                        </div>
                    </form>

                    <div class="bottom-note">
                        Shared access for authorized admin and employee users.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $script ?>

</body>
</html>