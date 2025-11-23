@extends('layouts.main')
@section('title', 'List Pengumuman')

@section('content')
<section class="section custom-section">
    <div class="section-header">
        <h1>Daftar Pengumuman</h1>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        @if ($message = Session::get('success'))
                        <div class="alert alert-success alert-dismissible show fade">
                            <div class="alert-body">
                                <button class="close" data-dismiss="alert">
                                    <span>×</span>
                                </button>
                                {{ $message }}
                            </div>
                        </div>
                        @endif
                        @if ($message = Session::get('error'))
                        <div class="alert alert-danger alert-dismissible show fade">
                            <div class="alert-body">
                                <button class="close" data-dismiss="alert">
                                    <span>×</span>
                                </button>
                                {{ $message }}
                            </div>
                        </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Pengumuman</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pengumuman as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <button type="button" class="btn btn-link text-left p-0" data-toggle="modal" data-target="#pengumumanModal{{ $loop->index }}" style="width: 100%;">
                                                {{ $data->judul }}
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Modal for each announcement -->
                                    <div class="modal fade" id="pengumumanModal{{ $loop->index }}" tabindex="-1" role="dialog" aria-labelledby="pengumumanModalLabel{{ $loop->index }}" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                                            <div class="modal-content border-0 shadow-lg animate__animated animate__fadeIn">
                                                <div class="modal-header bg-light">
                                                    <h5 class="modal-title font-weight-bold text-dark" id="pengumumanModalLabel{{ $loop->index }}">
                                                        {{ $data->judul }}
                                                    </h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true" style="font-size: 1.5rem;">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body px-4 py-3">
                                                    <div class="text-justify" style="line-height: 1.8; font-size: 15px;">
                                                        {!! nl2br(e($data->deskripsi)) !!}
                                                    </div>
                                                    <div class="mt-4">
                                                        <a href="{{ route('guru.pengumuman.download', $data->id) }}" class="btn btn-success btn-sm">
                                                            <i class="fas fa-download mr-1"></i> Download Pengumuman
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CDN untuk animasi fade -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection
