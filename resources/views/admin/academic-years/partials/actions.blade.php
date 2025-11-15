<div class="d-flex gap-2" role="group" aria-label="Aksi">
    <a href="{{ $editUrl }}" class="btn btn-sm btn-outline-primary" title="Ubah">
        <i class="bi bi-pencil"></i>
        <span class="visually-hidden">Ubah</span>
    </a>

    @if (!$isActive)
        <form action="{{ $activateUrl }}" method="POST" onsubmit="return confirm('Aktifkan tahun ajaran ini?');">
            @csrf
            @method('PUT')
            <button type="submit" class="btn btn-sm btn-outline-success" title="Aktifkan">
                <i class="bi bi-check2-circle"></i>
                <span class="visually-hidden">Aktifkan</span>
            </button>
        </form>
    @else
        <button type="button" class="btn btn-sm btn-outline-secondary" title="Sudah Aktif" disabled>
            <i class="bi bi-check2-circle"></i>
            <span class="visually-hidden">Sudah Aktif</span>
        </button>
    @endif

    @if (!$isActive)
        <form action="{{ $deleteUrl }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                <i class="bi bi-trash"></i>
                <span class="visually-hidden">Hapus</span>
            </button>
        </form>
    @else
        <button type="button" class="btn btn-sm btn-outline-danger" title="Tidak dapat menghapus yang aktif" disabled>
            <i class="bi bi-trash"></i>
            <span class="visually-hidden">Tidak dapat menghapus yang aktif</span>
        </button>
    @endif
</div>
