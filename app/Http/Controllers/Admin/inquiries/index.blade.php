
@extends('layouts.admin')

@section('title', 'Kotak Masuk Pesan')
@section('page_title', 'Manajemen Kotak Masuk')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="mb-0 fw-bold">Daftar Pesan Calon Klien</h6>

            @if ($unreadCount > 0)
                <span class="badge bg-danger rounded-pill mt-2">
                    {{ $unreadCount }} Belum Dibaca
                </span>
            @endif
        </div>

        <div class="btn-group btn-group-sm">
            <a href="{{ route('admin.inquiries.index') }}"
                class="btn {{ !$filter ? 'btn-primary' : 'btn-outline-secondary' }}">
                Semua Pesan
            </a>

            <a href="{{ route('admin.inquiries.index', ['filter' => 'unread']) }}"
                class="btn {{ $filter === 'unread' ? 'btn-primary' : 'btn-outline-secondary' }}">
                Belum Dibaca
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Pengirim</th>
                    <th>Subjek</th>
                    <th>Cuplikan Pesan</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($inquiries as $msg)
                    <tr>
                        <td class="ps-4">
                            <strong>{{ $msg->sender_name }}</strong>
                            <br>
                            <small class="text-muted">
                                {{ $msg->sender_email }}
                            </small>
                        </td>

                        <td>{{ $msg->subject }}</td>

                        <td>
                            {{ \Illuminate\Support\Str::limit($msg->message_body, 50) }}
                        </td>

                        <td>
                            @if ($msg->is_read)
                                <span class="badge bg-success">Sudah Dibaca</span>
                            @else
                                <span class="badge bg-warning text-dark">Baru</span>
                            @endif
                        </td>

                        <td class="text-end pe-4">
                            <a href="{{ route('admin.inquiries.show', $msg->id) }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-envelope-open"></i>
                                Baca
                            </a>

                            <form action="{{ route('admin.inquiries.destroy', $msg->id) }}"
                                method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            Belum ada pesan masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($inquiries->hasPages())
        <div class="card-footer bg-white">
            {{ $inquiries->links() }}
        </div>
    @endif
</div>
@endsection
