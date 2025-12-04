@extends('layout.layout_admin.layout_1')

@section('admin_content')
<div class="container">
    <h2>Daftar Aktivitas</h2>

    <a href="{{ route('activities.create') }}" class="btn btn-primary mb-3">
        Tambah Aktivitas Baru
    </a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Tantangan</th>
                    <th>Tanggal</th>
                    <th>Poin</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($activities as $activity)
                <tr>
                    <td>{{ $activity->id }}</td>
                    <td>{{ $activity->user->name ?? 'User dihapus' }}</td>
                    <td>
                        <a href="{{ route('activities.show', $activity->id) }}">
                            {{ $activity->title ?? 'Tantangan dihapus' }}
                        </a>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($activity->activity_date)->format('d M Y') }}</td>
                    <td>{{ $activity->points_awarded }}</td>
                    <td>
                        @if($activity->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @elseif($activity->status == 'rejected')
                            <span class="badge bg-danger">Rejected</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('activities.edit', $activity->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        
                        <form action="{{ route('activities.destroy', $activity->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus aktivitas ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada aktivitas yang tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $activities->links() }}
        </div>
    </div>
</div>
@endsection