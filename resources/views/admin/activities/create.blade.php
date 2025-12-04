@extends('layout.layout_admin.layout_1')

@section('admin_content')
<div class="container">
    <h2>Buat Aktivitas Baru</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('activities.store') }}" method="POST">
        @csrf

        <div class="form-group mb-3">
            <label for="user_id">Nama User:</label>
            <select class="form-control" id="user_id" name="user_id" required>
                <option value="">-- Pilih User --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group mb-3">
            <label for="activity_date">Tanggal Aktivitas:</label>
            <input type="date" class="form-control" id="activity_date" name="activity_date"
                   value="{{ old('activity_date') }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="points_awarded">Poin Didapat:</label>
            <input type="number" class="form-control" id="points_awarded" name="points_awarded"
                   value="{{ old('points_awarded', 0) }}" required min="0">
        </div>

        <div class="form-group mb-3">
            <label for="proof_link">Link Bukti (Opsional):</label>
            <input type="url" class="form-control" id="proof_link" name="proof_link"
                   value="{{ old('proof_link') }}" placeholder="https://...">
        </div>

        <div class="form-group mb-3">
            <label for="status">Status:</label>
            <select class="form-control" id="status" name="status" required>
                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan Aktivitas</button>
        <a href="{{ route('activities.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection