<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use App\Mail\ReportAdminMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ReportController extends Controller
{
    // バグ報告フォーム表示
    public function create()
    {
        $categories = Category::all();

        return view('reports.create', compact('categories'));
    }

    // バグ報告の保存とメール送信
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'player_name' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        // データベースに保存
        $report = Report::create($validated);

        // カテゴリ情報を取得
        $report->load('category');

        // 管理者へメール送信
        Mail::to(config('mail.admin_address'))
            ->send(new ReportAdminMail($report));

        return redirect()
            ->route('reports.create')
            ->with('success', 'バグ報告を送信しました！');
    }
}
