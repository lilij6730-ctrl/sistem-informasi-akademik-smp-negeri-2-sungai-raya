<div class="d-flex gap-2" role="group" aria-label="Aksi">
    <a href="{{ $editUrl }}" class="btn btn-sm btn-outline-primary" title="Ubah">
        <i class="bi bi-pencil"></i>
        <span class="visually-hidden">Ubah</span>
    </a>

    <form action="{{ $deleteUrl }}" method="POST" onsubmit="return confirm('Yakin hapus pengumuman ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
            <i class="bi bi-trash"></i>
            <span class="visually-hidden">Hapus</span>
        </button>
    </form>
</div>
