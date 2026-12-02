@extends('layouts.cashier')

@section('title', 'Ubah Menu')
@section('page_title', 'Ubah Data Menu')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="cashier-card">
                <form action="{{ route('manage.menu.update', $menu) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-7">
                            <label for="name" class="form-label small fw-semibold">Nama Menu</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $menu->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-5">
                            <label for="category_id" class="form-label small fw-semibold">Kategori</label>
                            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((int) old('category_id', $menu->category_id) === $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label small fw-semibold">Deskripsi Hidangan</label>
                            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $menu->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="price" class="form-label small fw-semibold">Harga (Rp)</label>
                            <input type="number" id="price" name="price" value="{{ old('price', (int) $menu->price) }}" min="0" step="500" class="form-control @error('price') is-invalid @enderror" required>
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="current_stock" class="form-label small fw-semibold">Stok Saat Ini</label>
                            <input type="number" id="current_stock" name="current_stock" value="{{ old('current_stock', $menu->current_stock) }}" min="0" class="form-control @error('current_stock') is-invalid @enderror" required>
                            @error('current_stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="is_available" name="is_available" value="1" @checked(old('is_available', $menu->is_available))>
                                <label class="form-check-label small fw-semibold" for="is_available">Tersedia di Katalog</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="image" class="form-label small fw-semibold">Ganti Foto Menu (Opsional)</label>
                            <input type="file" id="image" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                            @if ($menu->image_source)
                                <div class="mt-2">
                                    <img src="{{ $menu->image_source }}" alt="{{ $menu->name }}" class="rounded-3" style="height: 80px; object-fit: cover;">
                                </div>
                            @endif
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('manage.menu.index') }}" class="btn btn-light border rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-brand rounded-pill px-4 fw-semibold">Perbarui Menu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
