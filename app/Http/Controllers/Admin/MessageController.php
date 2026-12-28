<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MessageController extends Controller
{
    // Menampilkan daftar pesan masuk
    public function index(): View
    {
        $messages = Message::latest()
            ->paginate(10);

        return view('admin.messages.index', compact('messages'));
    }

    // Menampilkan detail pesan
    public function show(Message $message): View
    {
        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    // Menandai pesan sebagai sudah dibaca
    public function markAsRead(Message $message): RedirectResponse
    {
        $message->update(['is_read' => true]);

        return redirect()->route('admin.messages.index')
            ->with('success', 'Pesan berhasil ditandai sudah dibaca.');
    }

    // Menghapus pesan
    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}
