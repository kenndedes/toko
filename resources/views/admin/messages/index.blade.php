@extends('layouts.admin')

@section('title', 'Inbox Pesan')

@section('content')
<div class="container-fluid">
    <div class="mb-4 d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="color: #111827;">Inbox Pesan Pelanggan</h2>
            <p class="mb-0 text-muted">Baca, filter, dan balas pesan yang masuk dari halaman utama</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-body">
                    <p class="mb-1 text-muted small">Total Pesan</p>
                    <h4 class="fw-bold mb-0" style="color: #111827;">{{ number_format($stats['all']) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px; border-left: 4px solid #F59E0B !important;">
                <div class="card-body">
                    <p class="mb-1 text-muted small">Baru</p>
                    <h4 class="fw-bold mb-0" style="color: #92400E;">{{ number_format($stats['new']) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px; border-left: 4px solid #3B82F6 !important;">
                <div class="card-body">
                    <p class="mb-1 text-muted small">Dibaca</p>
                    <h4 class="fw-bold mb-0" style="color: #1E40AF;">{{ number_format($stats['read']) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px; border-left: 4px solid #10B981 !important;">
                <div class="card-body">
                    <p class="mb-1 text-muted small">Sudah Dibalas</p>
                    <h4 class="fw-bold mb-0" style="color: #065F46;">{{ number_format($stats['replied']) }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.messages.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Cari Pesan</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama, email, subjek, atau isi pesan..." style="border-radius: 10px;">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" style="border-radius: 10px;">
                        <option value="">Semua Status</option>
                        <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>Baru</option>
                        <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Dibaca</option>
                        <option value="replied" {{ request('status') === 'replied' ? 'selected' : '' }}>Dibalas</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100" style="border-radius: 10px;">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                    <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary" style="border-radius: 10px;">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-body p-0">
            @forelse($messages as $message)
                <div class="p-4 border-bottom">
                    <div class="row g-3">
                        <div class="col-lg-8">
                            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                <h5 class="mb-0 fw-bold" style="color: #111827;">{{ $message->subject }}</h5>
                                @if($message->status === 'new')
                                    <span class="badge" style="background: #FEF3C7; color: #92400E;">Baru</span>
                                @elseif($message->status === 'read')
                                    <span class="badge" style="background: #DBEAFE; color: #1E40AF;">Dibaca</span>
                                @else
                                    <span class="badge" style="background: #D1FAE5; color: #065F46;">Dibalas</span>
                                @endif
                            </div>
                            <p class="mb-2 text-muted small">
                                <i class="bi bi-person me-1"></i>{{ $message->name }}
                                <span class="mx-2">•</span>
                                <i class="bi bi-envelope me-1"></i>{{ $message->email }}
                                <span class="mx-2">•</span>
                                <i class="bi bi-clock me-1"></i>{{ $message->created_at->format('d M Y H:i') }}
                            </p>
                            <p class="mb-3" style="white-space: pre-line; color: #374151;">{{ $message->message }}</p>

                            @if($message->admin_reply)
                                <div class="rounded-3 p-3" style="background: #F8F5FF; border: 1px solid #E9D5FF;">
                                    <p class="mb-1 fw-semibold" style="color: #6D28D9;">Balasan Admin</p>
                                    <p class="mb-1" style="white-space: pre-line; color: #4B5563;">{{ $message->admin_reply }}</p>
                                    <small class="text-muted">Dibalas pada {{ optional($message->replied_at)->format('d M Y H:i') }}</small>
                                </div>
                            @endif
                        </div>
                        <div class="col-lg-4">
                            <div class="d-grid gap-2">
                                @if($message->status === 'new')
                                    <form action="{{ route('admin.messages.markRead', $message) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-primary w-100" style="border-radius: 10px;">
                                            <i class="bi bi-check2-circle me-1"></i>Tandai Dibaca
                                        </button>
                                    </form>
                                @endif

                                <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#replyModal{{ $message->id }}" style="border-radius: 10px;">
                                    <i class="bi bi-reply me-1"></i>{{ $message->admin_reply ? 'Ubah Balasan' : 'Balas Pesan' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-5 text-center">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #D1D5DB;"></i>
                    <h5 class="mt-3 mb-1 fw-semibold" style="color: #111827;">Belum Ada Pesan</h5>
                    <p class="text-muted mb-0">Pesan dari form kontak akan muncul di sini.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-4">
        {{ $messages->links() }}
    </div>
</div>

<!-- Modals -->
@foreach($messages as $message)
    <div class="modal fade" id="replyModal{{ $message->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="border-radius: 16px; border: none;">
                <div class="modal-header" style="background: linear-gradient(135deg, #7B3AED 0%, #A78BFA 100%); color: white; border-radius: 16px 16px 0 0;">
                    <h5 class="modal-title fw-bold">Balas Pesan: {{ $message->subject }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('admin.messages.reply', $message) }}">
                    @csrf
                    <div class="modal-body">
                        <div class="alert mb-3" style="background: #F9FAFB; border: 1px solid #E5E7EB; border-radius: 10px;">
                            <p class="mb-1 fw-semibold">Pesan dari {{ $message->name }} ({{ $message->email }})</p>
                            <p class="mb-0 text-muted" style="white-space: pre-line;">{{ $message->message }}</p>
                        </div>
                        <div>
                            <label class="form-label fw-semibold">Balasan Admin</label>
                            <textarea name="admin_reply" rows="6" class="form-control" style="border-radius: 10px;" required>{{ old('admin_reply', $message->admin_reply) }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid #E5E7EB; border-radius: 0 0 16px 16px;">
                        <button type="button" class="btn fw-semibold" style="background: #F3F4F6; color: #4B5563; border-radius: 10px; padding: 10px 20px;" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn fw-semibold" style="background: linear-gradient(135deg, #7B3AED, #6D28D9); color: white; border-radius: 10px; padding: 10px 20px; border: none;">Simpan Balasan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

@endsection
