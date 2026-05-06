@extends('layouts.app')
@section('content')
    <div class="container">
            <form action="/createDataBangunan" method="post">
                @csrf
                <div class="d-flex gap-3 flex-column p-3 w-96">
                    <div class="area-input-kiri">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Alamat : </label>
                             <textarea class="form-control" id="exampleFormControlTextarea1" rows="7" name="alamat"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Luas Kamar :</label>
                            <input type="number" class="form-control" id="exampleFormControlInput1"
                                placeholder="masukan luas kamar" name="luas_kamar" step="0.01" max="999.99">
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Jenis Kamar : </label>
                            <select class="form-select" aria-label="Default select example" name="jenis_kamar">
                                <option selected>Pilih Jenis Kamar</option>
                                <option value="campuran">Campuran</option>
                                <option value="laki-laki">Laki-laki</option>
                                <option value="perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Is Full : </label>
                            <select class="form-select" aria-label="Default select example" name="is_full">
                                <option selected>Pilih Status</option>
                                <option value="0">Tidak</option>
                                <option value="1">Ya</option>
                            </select>
                        </div>
                    </div>
                    <div class="area-input-kanan">
                        <div class="mb-3">
                            <label for="exampleFormControlInput1" class="form-label">Harga : </label>
                            <input type="number" class="form-control" id="exampleFormControlInput1"
                                placeholder="masukan harga" name="harga" step="0.01" max="999999.99">
                        </div>
                    </div>
                </div>
                <div class="p-3">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
    </div>
@endsection
