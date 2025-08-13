@extends('layout.main')
@section('content')
    <div class="container">
        <h3>Tambah Kopi Baru</h3>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-7">
            <form action="{{route('coffee.store')}}" method="POST">
                @csrf
                <label for="" class="form-label">Nama Minuman</label>
                <input type="text" name="cname" class="form-control">

                <label for="" class="form-label">Harga</label>
                <input type="number" name="price" class="form-control">

                <label for="" class="form-label">Kategori</label>
                <select name="category" class="form-select">
                    <option value="non-coffee">Non Coffee</option>
                    <option value="coffee">Coffee</option>
                </select>
                <button type="submit" class="btn btn-success">Tambah</button>
            </form>
        </div>
    </div>
@endsection