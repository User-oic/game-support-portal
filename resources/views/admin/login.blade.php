<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | GAME SUPPORT</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", "Noto Sans JP", sans-serif;
            background: #edf0f5;
            color: #263247;
        }

        a {
            text-decoration: none;
        }

        .page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
        }

        .login-container {
            width: 100%;
            max-width: 1000px;
            min-height: 610px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(31, 43, 62, 0.12);
        }

        /* 左側 */
        .brand-panel {
            background:
                radial-gradient(circle at 85% 15%, rgba(112, 144, 190, 0.25), transparent 35%),
                linear-gradient(145deg, #202b3e, #172131);
            color: white;
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 50%;
            right: -150px;
            bottom: -120px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 50%;
            right: -95px;
            bottom: -65px;
        }

        .brand-logo {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 2px;
            position: relative;
            z-index: 1;
        }

        .brand-logo span {
            color: #9db8df;
        }

        .brand-content {
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            color: #9db8df;
            font-size: 11px;
            letter-spacing: 3px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .brand-content h1 {
            font-size: 34px;
            line-height: 1.5;
            margin: 0 0 22px;
            font-weight: 700;
        }

        .brand-content p {
            color: #b6c1d0;
            font-size: 14px;
            line-height: 2;
            margin: 0;
        }

        .brand-footer {
            color: #75849a;
            font-size: 11px;
            letter-spacing: 1px;
            position: relative;
            z-index: 1;
        }

        /* 右側 */
        .form-panel {
            padding: 65px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            margin-bottom: 38px;
        }

        .form-heading .small-title {
            color: #8296b4;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .form-heading h2 {
            font-size: 29px;
            margin: 0 0 12px;
            color: #253248;
        }

        .form-heading p {
            color: #929baa;
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            color: #39465a;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            padding: 15px 16px;
            border: 1px solid #e0e5ec;
            border-radius: 8px;
            background: #fafbfd;
            font-size: 14px;
            color: #29364b;
            outline: none;
            transition: 0.2s;
        }

        .input-wrapper input:focus {
            border-color: #8299bd;
            background: white;
            box-shadow: 0 0 0 3px rgba(130, 153, 189, 0.13);
        }

        .input-wrapper input::placeholder {
            color: #b4bdc9;
        }

        .password-input {
            padding-right: 70px !important;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #8491a3;
            font-size: 12px;
            cursor: pointer;
        }

        .error-box {
            background: #fff1f0;
            border: 1px solid #ffd8d5;
            color: #c44949;
            padding: 13px 15px;
            border-radius: 7px;
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 22px;
        }

        .login-button {
            width: 100%;
            padding: 16px;
            margin-top: 10px;
            background: #28374f;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .login-button:hover {
            background: #3a4d6a;
            transform: translateY(-1px);
            box-shadow: 0 7px 15px rgba(40, 55, 79, 0.15);
        }

        .back-link {
            display: block;
            text-align: center;
            color: #8491a3;
            font-size: 12px;
            margin-top: 30px;
            transition: 0.2s;
        }

        .back-link:hover {
            color: #34445d;
        }

        .security-note {
            margin-top: 42px;
            padding-top: 20px;
            border-top: 1px solid #edf0f4;
            color: #a0a9b5;
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 760px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 460px;
            }

            .brand-panel {
                min-height: 240px;
                padding: 30px;
            }

            .brand-content h1 {
                font-size: 25px;
                margin-bottom: 10px;
            }

            .brand-content p {
                font-size: 12px;
            }

            .brand-footer {
                margin-top: 25px;
            }

            .form-panel {
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <div class="login-container">

        {{-- ブランドエリア --}}
        <section class="brand-panel">

            <div class="brand-logo">
                GAME <span>SUPPORT</span>
            </div>

            <div class="brand-content">
                <div class="eyebrow">ADMINISTRATION PORTAL</div>

                <h1>
                    より良いゲーム体験を、<br>
                    ここから。
                </h1>

                <p>
                    プレイヤーから届いた声を確認し、<br>
                    ゲームの品質向上につなげるための<br>
                    管理者専用ポータルです。
                </p>
            </div>

            <div class="brand-footer">
                GAME SUPPORT PORTAL
            </div>

        </section>

        {{-- ログインフォーム --}}
        <section class="form-panel">

            <div class="form-heading">
                <div class="small-title">WELCOME BACK</div>

                <h2>管理者ログイン</h2>

                <p>
                    管理者アカウントの情報を入力してください。
                </p>
            </div>

            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <div class="form-group">
                    <label for="email">メールアドレス</label>

                    <div class="input-wrapper">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="admin@example.com"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">パスワード</label>

                    <div class="input-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="password-input"
                            placeholder="パスワードを入力"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                        >
                            表示
                        </button>
                    </div>
                </div>

                <button type="submit" class="login-button">
                    ログインする
                </button>

            </form>

            <a href="{{ route('reports.create') }}" class="back-link">
                ← 公開ページに戻る
            </a>

            <div class="security-note">
                AUTHORIZED PERSONNEL ONLY
            </div>

        </section>

    </div>

</div>

<script>
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('togglePassword');

    toggleButton.addEventListener('click', function () {
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleButton.textContent = '隠す';
        } else {
            passwordInput.type = 'password';
            toggleButton.textContent = '表示';
        }
    });
</script>

</body>
</html>
