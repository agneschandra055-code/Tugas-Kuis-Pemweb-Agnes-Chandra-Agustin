@extends('layouts.app')
@section('content')
    <div class="container">
            <form action="/updateDataBangunan/{{ $bangunan->id }}" method="post">
                @csrf
                @method('PUT')
                <div class="d-flex gap-3 flex-column p-3">
                    <div class="area-input-kiri">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Alamat : </label>
                             <textarea class="form-control" id="exampleFormControlTextarea1" rows="7" name="alamat">{{ $bangunan->alamat }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Luas Kamar :</label>
                            <input type="number" class="form-control" id="exampleFormControlInput1"
                                placeholder="masukan luas kamar" name="luas_kamar" step="0.01" max="999.99" value="{{ $bangunan->luas_kamar }}">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Jenis Kamar : </label>
                            <select class="form-select" aria-label="Default select example" name="jenis_kamar">
                                <option selected>Pilih Jenis Kamar</option>
                                <option value="campuran" {{ $bangunan->jenis_kamar == 'campuran' ? 'selected' : '' }}>Campuran</option>
                                <option value="laki-laki" {{ $bangunan->jenis_kamar == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="perempuan" {{ $bangunan->jenis_kamar == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Is Full : </label>
                            <select class="form-select" aria-label="Default select example" name="is_full">
                                <option selected>Pilih Status</option>
                                <option value="0" {{ $bangunan->is_full == 0 ? 'selected' : '' }}>Tidak</option>
                                <option value="1" {{ $bangunan->is_full == 1 ? 'selected' : '' }}>Ya</option>
                            </select>
                        </div>
                    </div>
                    <div class="area-input-kanan">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Harga : </label>
                            <input type="number" class="form-control" id="exampleFormControlInput1"
                                placeholder="masukan harga" name="harga" step="0.01" max="999999.99" value="{{ $bangunan->harga }}">
                        </div>
                    </div>
                </div>
                <div class="p-3">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
    </div>
@endsection
