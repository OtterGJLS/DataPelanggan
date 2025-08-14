{{-- resources/views/admin/customers/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Detail Pelanggan</span>
                    <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">Kembali ke Daftar</a>
                </div>
                <div class="card-body">
                    <p><strong>Nama:</strong> {{ $customer->name }}</p>
                    <p><strong>No. HP:</strong> {{ $customer->phone }}</p>
                    <p><strong>Email:</strong> {{ $customer->email ?? 'Tidak ada' }}</p>
                    <p><strong>Alamat:</strong> {{ $customer->address ?? 'Tidak ada' }}</p>
                    <p><strong>Tanggal Bergabung:</strong> {{ $customer->created_at->format('d F Y') }}</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Riwayat Service</span>
                    {{-- Nanti bisa ditambahkan tombol untuk tambah data service baru --}}
                    {{-- <a href="#" class="btn btn-primary btn-sm">Tambah Service Baru</a> --}}
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal Masuk</th>
                                    <th>Perangkat</th>
                                    <th>Keluhan</th>
                                    <th>Status</th>
                                    <th>Biaya</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($customer->services as $service)
                                    <tr>
                                        <td>{{ $service->created_at->format('d M Y') }}</td>
                                        <td>{{ $service->device_type }}</td>
                                        <td>{{ $service->problem_description }}</td>
                                        <td><span class="badge bg-info text-dark">{{ $service->status }}</span></td>
                                        <td>Rp {{ number_format($service->cost ?? 0, 2, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Belum ada riwayat service.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection