
@extends('konsultasi.layout')

@section('title', 'Data Konsultasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data Konsultasi</h3>
        <p class="text-muted mb-0">Daftar konsultasi ibu hamil dan balita.</p>
    </div>

    <a href="{{ route('konsultasi.create') }}" class="btn btn-primary">
        + Tambah Konsultasi
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Pasien</th>
                        <th>Jenis Konsultasi</th>
                        <th>Keluhan</th>
                        <th>Bidan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($konsultasi as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->tanggal_konsultasi->format('d-m-Y') }}</td>
                            <td>
                                @if ($item->pemeriksaanIbu)
                                    {{ $item->pemeriksaanIbu->ibu->nama ?? '-' }}
                                @elseif ($item->pemeriksaanBalita)
                                    {{ $item->pemeriksaanBalita->balita->nama ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($item->pemeriksaanIbu)
                                    <span class="badge bg-info">Ibu Hamil</span>
                                @elseif ($item->pemeriksaanBalita)
                                    <span class="badge bg-success">Balita</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ Str::limit($item->keluhan, 40) }}</td>
                            <td>{{ $item->bidan->name ?? '-' }}</td>
                            <td>
                                <a href="{{ route('konsultasi.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('konsultasi.destroy', $item->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus konsultasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data konsultasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
