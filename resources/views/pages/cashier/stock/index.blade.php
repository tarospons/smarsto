@extends('layouts.cashier')

@section('title', 'Kelola Stok Real-Time')
@section('page_title', 'Manajemen Stok Real-Time')

@section('content')
    <div class="d-flex gap-1 flex-wrap mb-3">
        <a href="{{ route('manage.stock.index') }}" @class(['btn btn-sm rounded-pill', 'btn-brand' => $categoryId === 0, 'btn-light' => $categoryId !== 0])>Semua Kategori</a>
        @foreach ($categories as $category)
            <a href="{{ route('manage.stock.index', ['category_id' => $category->id]) }}" @class(['btn btn-sm rounded-pill', 'btn-brand' => $categoryId === $category->id, 'btn-light' => $categoryId !== $category->id])>
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="cashier-card">
        <div class="table-responsive">
            <table class="table align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Kuota Porsi Harian</th>
                        <th>Ketersediaan</th>
                        <th class="text-end">Simpan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($menus as $menu)
                        <tr data-stock-row>
                            <td>
                                <div class="fw-bold">{{ $menu->name }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ $menu->formatted_price }}</div>
                            </td>
                            <td>{{ $menu->category?->name ?? '-' }}</td>
                            <td>
                                <form action="{{ route('manage.stock.update', $menu) }}" method="POST" class="d-inline-flex align-items-center gap-2" id="stock-form-{{ $menu->id }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="input-group input-group-sm" style="width: 145px;">
                                        <button type="button" class="btn btn-outline-secondary" data-stock-step="-5">-5</button>
                                        <input type="number" name="current_stock" value="{{ $menu->current_stock }}" min="0" class="form-control text-center fw-bold" data-stock-input>
                                        <button type="button" class="btn btn-outline-success" data-stock-step="5">+5</button>
                                    </div>
                                    <input type="hidden" name="is_available" value="{{ $menu->is_available ? '1' : '0' }}" data-stock-available-hidden>
                                </form>
                            </td>
                            <td>
                                <div class="form-check form-switch mb-0">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        role="switch"
                                        id="avail-{{ $menu->id }}"
                                        @checked($menu->is_available)
                                        data-stock-toggle
                                    >
                                    <label class="form-check-label small" for="avail-{{ $menu->id }}">
                                        {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                                    </label>
                                </div>
                            </td>
                            <td class="text-end">
                                <button type="submit" form="stock-form-{{ $menu->id }}" class="btn btn-brand btn-sm rounded-pill px-3">
                                    Simpan
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/cashier/stock.js') }}"></script>
@endpush
