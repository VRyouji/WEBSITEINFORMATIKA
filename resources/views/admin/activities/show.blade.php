@extends('layout.layout_admin.layout_1')

@section('admin_content')
<div class="container">
    <h2>Detail Aktivitas</h2>
   
    <div class="card">
        <div class="card-header">
            <h3>Tantangan: {{ $activity->title ?? 'Judul Tidak Tersedia' }}</h3>
        </div>
        <div class="card-body">
            <p><strong>ID Aktivitas:</strong> {{ $activity->id }}</p>
            <p><strong>Nama User:</strong> {{ $activity->user->name ?? 'User Tidak Ditemukan' }}</p>
            
            <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($activity->activity_date)->format('d F Y') }}</p>
            
            <p><strong>Poin:</strong> {{ $activity->points_awarded }}</p>
            
            <p><strong>Status:</strong> 
                @if($activity->status == 'approved')
                    <span class="badge bg-success">Approved</span>
                @elseif($activity->status == 'rejected')
                    <span class="badge bg-danger">Rejected</span>
                @else
                    <span class="badge bg-warning text-dark">Pending</span>
                @endif
            </p>

            <p><strong>Bukti:</strong></p>
            @if($activity->proof_link)
                <p><a href="{{ $activity->proof_link }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat Bukti</a></p>
            @else
                <p class="text-muted">Tidak ada link bukti.</p>
            @endif

            <hr>
            <p><strong>Dibuat Pada:</strong> {{ $activity->created_at->format('d M Y, H:i') }}</p>
            <p><strong>Diperbarui Pada:</strong> {{ $activity->updated_at->format('d M Y, H:i') }}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('activities.edit', $activity->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('activities.index') }}" class="btn btn-info">Kembali ke Daftar</a>
        </div>
    </div>
</div>
@endsection