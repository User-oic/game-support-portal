<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ゲームサポートポータル</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: sans-serif;
            background: #f4f6f9;
            color: #252a34;
        }

        header {
            background: #202633;
            color: white;
            padding: 20px 30px;
        }

        .header-inner {
            max-width: 1000px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 22px;
        }

        header a {
            color: #dce3ed;
            text-decoration: none;
            font-size: 14px;
        }

        header a:hover {
            color: white;
            text-decoration: underline;
        }

        .hero {
            background: #303d52;
            color: white;
            text-align: center;
            padding: 65px 20px;
        }

        .hero h2 {
            font-size: 32px;
            margin: 0 0 15px;
        }

        .hero p {
            color: #dce3ed;
            line-height: 1.8;
            margin: 0;
        }

        .container {
            max-width: 760px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .form-card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        .form-card h2 {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .description {
            color: #777;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 9px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #d5d9e0;
            border-radius: 6px;
            font-size: 15px;
            background: white;
        }

        textarea {
            min-height: 160px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: 2px solid #8298bd;
            border-color: #8298bd;
        }

        .error {
            color: #d93636;
            font-size: 13px;
            margin-top: 6px;
        }

        .success {
            background: #e3f5e9;
            color: #267344;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
        }

        .submit-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 6px;
            background: #303d52;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .submit-button:hover {
            background: #435574;
        }

        footer {
            text-align: center;
            padding: 30px 20px;
            color: #888;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            .header-inner {
                gap: 15px;
            }

            header h1 {
                font-size: 18px;
            }

            .hero h2 {
                font-size: 25px;
            }

            .form-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="header-inner">
        <h1>GAME SUPPORT</h1>

        <a href="{{ route('admin.login') }}">
            管理者ログイン
        </a>
    </div>
</header>

<section class="hero">
    <h2>ゲームをもっと良くするために。</h2>

    <p>
        不具合の報告や改善のご意見をお寄せください。<br>
        皆さんの声が、より良いゲーム体験につながります。
    </p>
</section>

<main class="container">

    <div class="form-card">

        <h2>バグ・不具合の報告</h2>

        <p class="description">
            以下のフォームに必要事項を入力して送信してください。
        </p>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error">
                入力内容に問題があります。各項目をご確認ください。
            </div>
        @endif

        <form method="POST" action="{{ route('reports.store') }}">
            @csrf

            <div class="form-group">
                <label for="player_name">プレイヤー名</label>

                <input
                    type="text"
                    id="player_name"
                    name="player_name"
                    value="{{ old('player_name') }}"
                    maxlength="50"
                    required
                >

                @error('player_name')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="category_id">報告カテゴリ</label>

                <select
                    id="category_id"
                    name="category_id"
                    required
                >
                    <option value="">カテゴリを選択してください</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            @selected(old('category_id') == $category->id)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                @error('category_id')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="title">報告タイトル</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    maxlength="100"
                    required
                >

                @error('title')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="body">報告内容</label>

                <textarea
                    id="body"
                    name="body"
                    maxlength="5000"
                    required
                >{{ old('body') }}</textarea>

                @error('body')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="submit-button">
                報告を送信する
            </button>

        </form>

    </div>

</main>

<footer>
    &copy; {{ date('Y') }} GAME SUPPORT PORTAL
</footer>

</body>
</html>
