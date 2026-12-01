@extends('layouts.app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Aduan Warga</h1>
        <a href="/admin/complaint" class="btn btn-sm btn-secondary">Kembali</a>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Nama Warga:</strong>
                        <div>{{ $complaint->resident->name ?? 'Tidak Diketahui' }}</div>
                    </div>
                    <div class="mb-3">
                        <strong>Judul:</strong>
                        <div>{{ $complaint->title }}</div>
                    </div>
                    <div class="mb-3">
                        <strong>Isi Aduan:</strong>
                        <div class="text-wrap text-break">{{ $complaint->content }}</div>
                    </div>
                    <div class="mb-3">
                        <strong>Status:</strong>
                        <span
                            class="badge @if ($complaint->status == 'new') bg-warning @elseif($complaint->status == 'processing') bg-info @else bg-success @endif">{{ $complaint->status_label }}</span>
                    </div>
                    @if ($complaint->photo_prof)
                        <div class="mb-3">
                            <strong>Foto Bukti:</strong>
                            <div>
                                <img src="{{ asset('storage/' . $complaint->photo_prof) }}" alt="Foto Bukti"
                                    class="img-fluid">
                            </div>
                        </div>
                    @endif
                    <div class="mb-0">
                        <strong>Tanggal Laporan:</strong>
                        <div>{{ $complaint->report_date_label }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <h5 class="mb-3">Percakapan</h5>
                    <div class="mb-3" style="max-height: 380px; overflow-y: auto;">
                        @forelse($complaint->messages as $msg)
                            <div
                                class="d-flex mb-3 @if ($msg->sender_role === 'User') justify-content-start @else justify-content-end @endif">
                                <div class="p-2 rounded"
                                    style="max-width:75%; background: @if ($msg->sender_role === 'User') #eef1f5 @else #ecfdf5 @endif;">
                                    <div class="small text-muted mb-1">{{ $msg->sender_role }} •
                                        {{ $msg->user->name ?? '' }} • {{ $msg->created_at->format('d M Y H:i') }}</div>
                                    <div class="text-wrap text-break">{{ $msg->message }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="text-muted">Belum ada pesan</div>
                        @endforelse
                    </div>

                    <form action="/admin/complaint/{{ $complaint->id }}/message" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="3"
                                placeholder="Tulis balasan..."></textarea>
                            @error('message')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
