<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function create(Request $request, Post $post): View|RedirectResponse
    {
        if ((int) $post->account_id === (int) $request->user()->account_id) {
            return redirect()
                ->route('posts.show', $post->post_id)
                ->with('error', 'Kamu tidak dapat melaporkan postinganmu sendiri.');
        }

        return view('reports.create', compact('post'));
    }

    public function store(Request $request, Post $post): RedirectResponse
    {
        if ((int) $post->account_id === (int) $request->user()->account_id) {
            return redirect()
                ->route('posts.show', $post->post_id)
                ->with('error', 'Kamu tidak dapat melaporkan postinganmu sendiri.');
        }

        $validated = $request->validate([
            'reason' => [
                'required',
                'string',
                Rule::in(array_keys(Report::REASONS)),
            ],
            'description' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $post->reports()->create([
            'reason' => $validated['reason'],
            'description' => $validated['description'],
            'report_status' => 'pending',
        ]);

        return redirect()
            ->route('reports.create', $post->post_id)
            ->with('success', 'Laporan berhasil dikirim.');
    }
}
