<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tabungan Saya</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f8fafc;
    font-family:'Segoe UI',sans-serif;
}

.container-mobile{
    max-width:420px;
    margin:auto;
    padding:20px;
}

.card-custom{
    border:none;
    border-radius:25px;
    background:white;
    box-shadow:0 8px 25px rgba(0,0,0,.06);
    margin-bottom:18px;
}

.saldo-card{
    background:linear-gradient(
    135deg,
    #1e293b,
    #334155
    );

    color:white;
}

.saldo{
    font-size:35px;
    font-weight:700;
}

.sub{
    color:#94a3b8;
    font-size:13px;
}

.mini-card{
    text-align:center;
    padding:10px;
}

.mini-card h5{
    font-size:16px;
    margin-top:5px;
}

.form-control,
.form-select{
    border-radius:14px;
    border:1px solid #e2e8f0;
    padding:12px;
}

.btn-main{
    background:#0f172a;
    border:none;
    border-radius:14px;
    padding:12px;
}

.btn-main:hover{
    background:#1e293b;
}

.transaksi{
    padding:15px 0;
    border-bottom:1px solid #eee;
}

.transaksi:last-child{
    border-bottom:none;
}

.plus{
    color:#16a34a;
    font-weight:600;
}

.minus{
    color:#dc2626;
    font-weight:600;
}

.btn-sm{
    border-radius:10px;
}

.modal-content{
    border-radius:20px;
    border:none;
}

</style>

</head>

<body>

<div class="container-mobile">

<div class="mb-4">

<h4 class="fw-bold">

💰 Tabungan Saya

</h4>

<div class="sub">

Kelola uang dengan lebih mudah

</div>

</div>


@if(session('success'))

<div class="alert alert-success">

{{session('success')}}

</div>

@endif


<!-- SALDO -->

<div class="card card-custom saldo-card">

<div class="card-body">

<div class="sub text-light">

Saldo Saat Ini

</div>

<div class="saldo">

Rp {{ number_format($saldo,0,',','.') }}

</div>

</div>

</div>


<!-- TOTAL -->

<div class="row">

<div class="col-6">

<div class="card card-custom">

<div class="mini-card">

<div class="sub">

Pemasukan

</div>

<h5 class="text-success">

Rp {{ number_format($totalPemasukan,0,',','.') }}

</h5>

</div>

</div>

</div>


<div class="col-6">

<div class="card card-custom">

<div class="mini-card">

<div class="sub">

Pengeluaran

</div>

<h5 class="text-danger">

Rp {{ number_format($totalPengeluaran,0,',','.') }}

</h5>

</div>

</div>

</div>

</div>



<!-- FORM -->

<div class="card card-custom">

<div class="card-body">

<h6 class="fw-bold mb-3">

Tambah Transaksi

</h6>

<form action="/simpan" method="POST">

@csrf

<select
name="jenis"
class="form-select mb-3"
required>

<option value="">

Pilih jenis transaksi

</option>

<option value="pemasukan">

Pemasukan

</option>

<option value="pengeluaran">

Pengeluaran

</option>

</select>

<input
type="number"
name="nominal"
class="form-control mb-3"
placeholder="Masukkan nominal"
required>


<input
type="date"
name="tanggal"
class="form-control mb-3"
required>


<input
type="text"
name="keterangan"
class="form-control mb-3"
placeholder="Keterangan">


<button class="btn btn-main text-white w-100">

Simpan

</button>

</form>

</div>

</div>



<!-- RIWAYAT -->

<div class="card card-custom">

<div class="card-body">

<h6 class="fw-bold mb-3">

Riwayat Transaksi

</h6>

@forelse($transaksi as $item)

<div class="transaksi">

<div class="d-flex justify-content-between">

<div>

<b>

{{ $item->keterangan ?: 'Tanpa keterangan' }}

</b>

<br>

<small class="text-muted">

{{ date('d M Y',strtotime($item->tanggal)) }}

</small>

</div>

<div class="text-end">

@if($item->jenis=="pemasukan")

<div class="plus">

+ Rp {{ number_format($item->nominal,0,',','.') }}

</div>

@else

<div class="minus">

- Rp {{ number_format($item->nominal,0,',','.') }}

</div>

@endif

<div class="mt-2">

<button
class="btn btn-warning btn-sm"
onclick="editData(
'{{$item->id}}',
'{{$item->jenis}}',
'{{$item->nominal}}',
'{{$item->tanggal}}',
'{{$item->keterangan}}'
)">

Edit

</button>


<form
action="/hapus/{{$item->id}}"
method="POST"
style="display:inline">

@csrf
@method('DELETE')

<button
class="btn btn-danger btn-sm">

Hapus

</button>

</form>

</div>

</div>

</div>

</div>

@empty

<center>

<p class="text-muted">

Belum ada transaksi

</p>

</center>

@endforelse

</div>

</div>

</div>



<!-- MODAL -->

<div class="modal fade" id="editModal">

<div class="modal-dialog">

<div class="modal-content">

<form id="editForm" method="POST">

@csrf
@method('PUT')

<div class="modal-header">

<h5>Edit Transaksi</h5>

</div>

<div class="modal-body">

<select
name="jenis"
id="editJenis"
class="form-select mb-2">

<option value="pemasukan">Pemasukan</option>
<option value="pengeluaran">Pengeluaran</option>

</select>

<input
type="number"
name="nominal"
id="editNominal"
class="form-control mb-2">

<input
type="date"
name="tanggal"
id="editTanggal"
class="form-control mb-2">

<input
type="text"
name="keterangan"
id="editKeterangan"
class="form-control">

</div>

<div class="modal-footer">

<button class="btn btn-dark">

Update

</button>

</div>

</form>

</div>

</div>

</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

function editData(
id,
jenis,
nominal,
tanggal,
keterangan
){

document.getElementById('editJenis').value=jenis;
document.getElementById('editNominal').value=nominal;
document.getElementById('editTanggal').value=tanggal;
document.getElementById('editKeterangan').value=keterangan;

document.getElementById(
'editForm'
).action='/update/'+id;

new bootstrap.Modal(
document.getElementById(
'editModal'
)
).show();

}

</script>

</body>
</html>