<?php

/** 質問掲示板の画面と質問操作を既存Bladeへ接続する。 */

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\QaThread\IndexRequest;
use App\Http\Requests\QaThread\StoreRequest;
use App\Http\Requests\QaThread\UpdateRequest;
use App\Models\QaThread;
use App\UseCases\QaThread\DestroyAction;
use App\UseCases\QaThread\IndexAction;
use App\UseCases\QaThread\ResolveAction;
use App\UseCases\QaThread\ShowAction;
use App\UseCases\QaThread\StoreAction;
use App\UseCases\QaThread\UpdateAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QaThreadController extends Controller
{
    public function index(IndexRequest $request, IndexAction $action): View
    {
        return view('qa-thread.index', $action($request->user(), $request->validated()));
    }

    public function create(Request $request): View
    {
        $this->authorize('create', QaThread::class);
        $certifications = QaThread::visibleCertifications($request->user())->orderBy('name')->get();

        if ($certifications->isEmpty()) {
            $request->session()->now('warning', '現在質問を投稿できる公開中の資格はありません。');
        }

        return view('qa-thread.create', compact('certifications'));
    }

    public function store(StoreRequest $request, StoreAction $action): RedirectResponse
    {
        $thread = $action($request->user(), $request->validated());

        return redirect()->route('qa-board.show', $thread)->with('success', '質問を投稿しました。');
    }

    public function show(QaThread $thread, ShowAction $action): View
    {
        $this->authorize('view', $thread);

        return view('qa-thread.show', ['thread' => $action($thread)]);
    }

    public function edit(QaThread $thread): View
    {
        $this->authorize('update', $thread);

        return view('qa-thread.edit', compact('thread'));
    }

    public function update(UpdateRequest $request, QaThread $thread, UpdateAction $action): RedirectResponse
    {
        $action($request->user(), $thread, $request->validated());

        return redirect()->route('qa-board.show', $thread)->with('success', '質問を更新しました。');
    }

    public function destroy(Request $request, QaThread $thread, DestroyAction $action): RedirectResponse
    {
        $this->authorize('delete', $thread);
        $action($request->user(), $thread);
        $route = $request->routeIs('admin.*') ? 'admin.qa-board.index' : 'qa-board.index';

        return redirect()->route($route)->with('success', '質問を削除しました。');
    }

    public function resolve(Request $request, QaThread $thread, ResolveAction $action): RedirectResponse
    {
        $this->authorize('resolve', $thread);
        $action($request->user(), $thread, true);

        return redirect()->route('qa-board.show', $thread)->with('success', '解決済みにしました。');
    }

    public function unresolve(Request $request, QaThread $thread, ResolveAction $action): RedirectResponse
    {
        $this->authorize('unresolve', $thread);
        $action($request->user(), $thread, false);

        return redirect()->route('qa-board.show', $thread)->with('success', '未解決に戻しました。');
    }
}
