<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    // 管理画面・報告一覧
    public function index()
    {
        $totalCount = Report::count();

        $unresolvedCount = Report::where('status', 0)->count();

        $resolvedCount = Report::where('status', 1)->count();

        $reports = Report::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.dashboard', compact(
            'totalCount',
            'unresolvedCount',
            'resolvedCount',
            'reports'
        ));
    }

    // ステータス変更
    public function update(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => ['required', 'integer', 'in:0,1'],
        ]);

        $report->update($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'ステータスを更新しました。');
    }

    // 報告削除
    public function destroy(Report $report)
    {
        $report->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', '報告を削除しました。');
    }
}
