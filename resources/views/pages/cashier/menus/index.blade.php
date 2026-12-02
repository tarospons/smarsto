@extends('layouts.cashier')

@section('title', 'Kelola Menu')
@section('page_title', 'Data Menu Kantin')

@section('content')
    <div class="cashier-card mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <form action="{{ route('manage.menu.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                <input type="search" name="search" value="{{ $search }}" class="form-control form-control-sm" style="width: 220px;" placeholder="Cari nama menu...">
                <select name="category_id" class="form-select form-select-sm" style="width: 190px;" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-light btn-sm border">Filter</button>
            </form>

            <a href="{{ route('manage.menu.create') }}" class="btn btn-brand btn-sm rounded-pill px-3">
                <i class="bi bi-plus-lg"></i> Tambah Menu Baru
            </a>
        </div>
    </div>

    <div class="cashier-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menus as $menu)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-2 overflow-hidden bg-light d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; flex-shrink: 0;">
                                        @if ($menu->image_source)
                                            <img src="{{ $menu->image_source }}" alt="{{ $menu->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <i class="bi bi-egg-fried text-muted"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $menu->name }}</div>
                                        <div class="text-muted text-truncate" style="max-width: 280px;">{{ $menu->description }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $menu->category?->name ?? '-' }}</td>
                            <td class="fw-bold text-brand">{{ $menu->formatted_price }}</td>
                            <td>{{ $menu->current_stock }}</td>
                            <td>
                                <span @class(['badge rounded-pill', 'bg-success-subtle text-success' => ! $menu->isSoldOut(), 'bg-danger-subtle text-danger' => $menu->isSoldOut()])>
                                    {{ $menu->isSoldOut() ? 'Habis / Nonaktif' : 'Tersedia' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('manage.menu.edit', $menu) }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('manage.menu.destroy', $menu) }}" method="POST" onsubmit="return confirm('Hapus menu {{ $menu->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data menu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $menus->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
