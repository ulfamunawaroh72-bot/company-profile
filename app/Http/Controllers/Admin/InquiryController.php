<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('filter');

        $inquiries = Message::when($filter === 'unread', function ($query) {
            $query->where('is_read', false);
        })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $unreadCount = Message::where('is_read', false)->count();

        return view('admin.inquiries.index', compact(
            'inquiries',
            'unreadCount',
            'filter'
        ));
    }

    public function show(Message $inquiry): View
    {
        if (! $inquiry->is_read) {
            $inquiry->update(['is_read' => true]);
        }

        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function destroy(Message $inquiry): RedirectResponse
    {
        $sender = $inquiry->sender_name;

        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')
            ->with('success', 'Pesan dari "'.$sender.'" berhasil dihapus.');
    }
}
