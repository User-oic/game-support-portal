<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>管理ダッシュボード | GAME SUPPORT</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", sans-serif;
            background: #f3f5f8;
            color: #252b36;
        }

        button, input, select {
            font: inherit;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* サイドバー */
        .sidebar {
            width: 240px;
            background: #202938;
            color: white;
            padding: 28px 18px;
            flex-shrink: 0;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 0 12px 35px;
        }

        .logo span {
            color: #8ba9d5;
        }

        .nav-title {
            color: #8490a2;
            font-size: 11px;
            font-weight: bold;
            padding: 0 12px;
            margin-bottom: 12px;
            letter-spacing: 1px;
        }

        .nav-link {
            display: block;
            padding: 13px 14px;
            margin-bottom: 7px;
            color: #d7deea;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
        }

        .nav-link.active {
            background: #35445d;
            color: white;
        }

        .nav-link:hover {
            background: #303e53;
        }

        .sidebar-bottom {
            margin-top: 45px;
            border-top: 1px solid #394354;
            padding-top: 20px;
        }

        .sidebar-bottom a {
            color: #b9c4d4;
            text-decoration: none;
            font-size: 13px;
        }

        /* メイン */
        .main {
            flex: 1;
            min-width: 0;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-size: 25px;
            margin: 0 0 7px;
        }

        .topbar p {
            color: #8993a2;
            font-size: 13px;
            margin: 0;
        }

        .logout-button {
            background: white;
            border: 1px solid #dce1e8;
            color: #444e5d;
            padding: 10px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #f0f2f5;
        }

        /* 集計カード */
        .summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .summary-card {
            background: white;
            border: 1px solid #e7eaf0;
            border-radius: 10px;
            padding: 24px;
        }

        .summary-label {
            color: #8490a0;
            font-size: 13px;
            margin-bottom: 13px;
        }

        .summary-number {
            font-size: 32px;
            font-weight: bold;
        }

        .summary-note {
            color: #9ba4b1;
            font-size: 12px;
            margin-top: 8px;
        }

        .summary-card.total {
            border-top: 3px solid #657fa6;
        }

        .summary-card.unresolved {
            border-top: 3px solid #e5a13b;
        }

        .summary-card.resolved {
            border-top: 3px solid #42a477;
        }

        /* メッセージ */
        .success {
            background: #e4f5eb;
            color: #28784e;
            border: 1px solid #c9ead7;
            padding: 14px 18px;
            border-radius: 7px;
            margin-bottom: 22px;
        }

        /* 報告一覧 */
        .report-section {
            background: white;
            border: 1px solid #e7eaf0;
            border-radius: 10px;
            overflow: hidden;
        }

        .section-header {
            padding: 23px 25px;
            border-bottom: 1px solid #edf0f4;
        }

        .section-header h2 {
            font-size: 18px;
            margin: 0 0 6px;
        }

        .section-header p {
            font-size: 12px;
            color: #929baa;
            margin: 0;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #f8f9fb;
            color: #8792a2;
            font-size: 12px;
            text-align: left;
            padding: 15px 18px;
            font-weight: 600;
        }

        td {
            padding: 18px;
            border-top: 1px solid #edf0f4;
            font-size: 13px;
            vertical-align: middle;
        }

        tr:hover td {
            background: #fcfcfd;
        }

        .report-name {
            font-weight: bold;
            color: #303b4d;
            margin-bottom: 5px;
        }

        .report-body {
            color: #8993a2;
            max-width: 220px;
            overflow-wrap: anywhere;
            line-height: 1.5;
        }

        .category {
            display: inline-block;
            background: #eef2f8;
            color: #526783;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 11px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .status.pending {
            background: #fff1d9;
            color: #a66b12;
        }

        .status.done {
            background: #e0f4e9;
            color: #26764b;
        }

        .status-form {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .status-form select {
            padding: 7px;
            border: 1px solid #dce1e8;
            border-radius: 5px;
            font-size: 12px;
        }

        .update-button {
            background: #34445d;
            color: white;
            border: none;
            padding: 8px 11px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }

        .update-button:hover {
            background: #526783;
        }

        .delete-button {
            background: white;
            border: 1px solid #e5c5c5;
            color: #c34d4d;
            padding: 8px 11px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
        }

        .delete-button:hover {
            background: #fff0f0;
        }

        .empty {
            text-align: center;
            color: #929baa;
            padding: 50px 20px;
        }

        /* ページネーション */
        .pagination {
            padding: 20px 25px;
            border-top: 1px solid #edf0f4;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination nav div:first-child {
            display: none;
        }

        .pagination nav span,
        .pagination nav a {
            display: inline-block;
            padding: 8px 12px;
            margin: 0 3px;
            border-radius: 5px;
            font-size: 12px;
            text-decoration: none;
        }

        .pagination nav a {
            background: #f0f2f6;
            color: #46546a;
        }

        .pagination nav span[aria-current="page"] span {
            background: #34445d;
            color: white;
        }

        .pagination nav span[aria-disabled="true"] span {
            color: #b0b7c2;
        }

        .footer {
            color: #a0a8b4;
            text-align: center;
            font-size: 11px;
            padding: 25px;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 190px;
            }

            .main {
                padding: 25px 18px;
            }

            .summary {
                gap: 10px;
            }

            .summary-card {
                padding: 17px;
            }
        }

        @media (max-width: 600px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .logo {
                padding: 0 0 15px;
            }

            .nav-title {
                display: none;
            }

            .nav-link {
                display: inline-block;
                margin: 0 5px 0 0;
            }

            .sidebar-bottom {
                margin-top: 12px;
                padding-top: 12px;
            }

            .main {
                padding: 25px 14px;
            }

            .summary {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
                gap: 12px;
            }

            .topbar h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    {{-- サイドバー --}}
    <aside class="sidebar">

        <div class="logo">
            GAME <span>SUPPORT</span>
        </div>

        <div class="nav-title">MAIN MENU</div>

        <a href="{{ route('admin.dashboard') }}" class="nav-link active">
            ◈　ダッシュボード
        </a>

        <a href="{{ route('reports.create') }}" class="nav-link">
            ↗　公開ページを見る
        </a>

        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="logout-button">
                    ログアウト
                </button>
            </form>
        </div>

    </aside>

    {{-- メインコンテンツ --}}
    <main class="main">

        <div class="topbar">
            <div>
                <h1>ダッシュボード</h1>
                <p>ゲームサポートポータル / 報告管理</p>
            </div>
        </div>

        {{-- 成功メッセージ --}}
        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        {{-- 集計カード --}}
        <div class="summary">

            <div class="summary-card total">
                <div class="summary-label">TOTAL REPORTS</div>
                <div class="summary-number">{{ $totalCount }}</div>
                <div class="summary-note">これまでの総報告数</div>
            </div>

            <div class="summary-card unresolved">
                <div class="summary-label">UNRESOLVED</div>
                <div class="summary-number">{{ $unresolvedCount }}</div>
                <div class="summary-note">対応が必要な報告</div>
            </div>

            <div class="summary-card resolved">
                <div class="summary-label">RESOLVED</div>
                <div class="summary-number">{{ $resolvedCount }}</div>
                <div class="summary-note">対応が完了した報告</div>
            </div>

        </div>

        {{-- 報告一覧 --}}
        <section class="report-section">

            <div class="section-header">
                <h2>バグ報告一覧</h2>
                <p>ユーザーから届いた報告を管理できます。</p>
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>報告内容</th>
                            <th>投稿者</th>
                            <th>カテゴリ</th>
                            <th>投稿日</th>
                            <th>ステータス</th>
                            <th>操作</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($reports as $report)

                            <tr>
                                <td>
                                    <div class="report-name">
                                        {{ $report->title }}
                                    </div>

                                    <div class="report-body">
                                        {{ $report->body }}
                                    </div>
                                </td>

                                <td>
                                    {{ $report->player_name }}
                                </td>

                                <td>
                                    <span class="category">
                                        {{ $report->category->name }}
                                    </span>
                                </td>

                                <td>
                                    {{ $report->created_at->format('Y/m/d') }}
                                    <br>
                                    <span style="color:#9ba4b1;">
                                        {{ $report->created_at->format('H:i') }}
                                    </span>
                                </td>

                                <td>
                                    @if ($report->status === 0)
                                        <span class="status pending">
                                            未対応
                                        </span>
                                    @else
                                        <span class="status done">
                                            対応済み
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.reports.update', $report) }}"
                                        class="status-form"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <select name="status">
                                            <option
                                                value="0"
                                                @selected($report->status === 0)
                                            >
                                                未対応
                                            </option>

                                            <option
                                                value="1"
                                                @selected($report->status === 1)
                                            >
                                                対応済み
                                            </option>
                                        </select>

                                        <button type="submit" class="update-button">
                                            更新
                                        </button>
                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.reports.destroy', $report) }}"
                                        style="margin-top:8px;"
                                        onsubmit="return confirm('この報告を削除してもよろしいですか？');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-button">
                                            削除
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="empty">
                                    まだバグ報告はありません。
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

            <div class="pagination">
                {{ $reports->links() }}
            </div>

        </section>

        <div class="footer">
            GAME SUPPORT PORTAL
        </div>

    </main>

</div>

</body>
</html>
