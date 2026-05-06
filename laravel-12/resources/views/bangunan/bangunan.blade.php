@push('style.css')
    {{-- <link rel="stylesheet" href="style/pages/tugas.css"> --}}
@endpush

@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Bangunan</h1>
        <div class="area-button-tambah py-2">
            <a href="/createBangunan">
                <button type="button" class="btn btn-primary">
                    Tambah Data
                </button>
            </a>
        </div>
        <div class="area-content-table">
            <div class="rounded-4 overflow-hidden">
                <table class="table">
                    <thead">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Alamat</th>
                            <th scope="col">Luas Kamar</th>
                            <th scope="col">Jenis Kamar</th>
                            <th scope="col">Is Full</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    @php $no = 1; @endphp
                    <tbody class="table-group-divider">
                        @foreach ($bangunan as $item)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $item->alamat }}</td>
                                <td>{{ $item->luas_kamar }}</td>
                                <td>{{ $item->jenis_kamar }}</td>
                                <td>
                                    @if ($item->is_full == 0)
                                    Tidak
                                    @else
                                    Ya
                                    @endif
                                </td>
                                <td>{{ $item->harga }}</td>
                                <td>
                                    <div class="col-aksi">
                                        <a href="/pageUpdateDataBangunan/{{ $item->id }}">
                                            <button type="button" class="btn btn-warning" data-bs-toggle="modal">
                                                Edit
                                            </button>
                                        </a>
                                        <form action="/deleteDataBangunan/{{ $item->id }}" method="post" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
