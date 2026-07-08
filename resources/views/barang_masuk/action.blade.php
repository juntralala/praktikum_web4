<a href="{{ route('barang-masuk.edit', $barangMasuk) }}" class="btn btn-primary btn-sm">
    <i class="fa fa-edit"></i>
</a>
<button class="btn btn-danger btn-sm" onclick="confirmation('{{ route('barang-masuk.destroy', $barangMasuk) }}')">
    <i class="fa fa-trash"></i>
</button>