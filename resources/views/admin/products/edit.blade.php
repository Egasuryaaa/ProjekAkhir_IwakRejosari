@extends('admin.layouts.app')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 overflow-hidden">
        <div class="p-6 border-b border-slate-100/60 dark:border-slate-700/50 bg-white/40 dark:bg-slate-800/40 flex items-center justify-between">
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Produk
            </a>
            <h2 class="text-xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">Edit Produk</h2>
        </div>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Nama -->
                <div class="md:col-span-2">
                    <label for="nama" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                        Nama Produk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $product->nama) }}" required
                           class="w-full px-4 py-3 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('nama') border-red-500 focus:border-red-500 focus:ring-red-500/20 @enderror">
                    @error('nama')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label for="kategori_id" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select id="kategori_id" name="kategori_id" required
                            class="w-full px-4 py-3 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all appearance-none @error('kategori_id') border-red-500 @enderror">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('kategori_id', $product->kategori_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Habitat Ikan -->
                <div>
                    <label for="jenis_ikan" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                        Habitat Ikan <span class="text-red-500">*</span>
                    </label>
                    <select id="jenis_ikan" name="jenis_ikan" required
                            class="w-full px-4 py-3 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all appearance-none @error('jenis_ikan') border-red-500 @enderror">
                        <option value="ikan air tawar" {{ old('jenis_ikan', $product->jenis_ikan) == 'ikan air tawar' ? 'selected' : '' }}>Ikan Air Tawar</option>
                        <option value="ikan air laut" {{ old('jenis_ikan', $product->jenis_ikan) == 'ikan air laut' ? 'selected' : '' }}>Ikan Air Laut</option>
                    </select>
                    @error('jenis_ikan')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga -->
                <div id="basePriceGroup">
                    <label for="harga" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                        Harga (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="harga" name="harga" value="{{ old('harga', $product->harga) }}" required min="0"
                           class="w-full px-4 py-3 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('harga') border-red-500 @enderror">
                    @error('harga')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stok -->
                <div id="baseStockGroup">
                    <label for="stok" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                        Stok <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok', $product->stok) }}" required min="0"
                           class="w-full px-4 py-3 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('stok') border-red-500 @enderror">
                    @error('stok')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Berat -->
                <div>
                    <label for="berat" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                        Berat (Kg) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="berat" name="berat" value="{{ old('berat', $product->berat) }}" required min="0" step="0.01"
                           class="w-full px-4 py-3 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('berat') border-red-500 @enderror">
                    @error('berat')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status" required
                            class="w-full px-4 py-3 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all appearance-none @error('status') border-red-500 @enderror">
                        <option value="aktif" {{ old('status', $product->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status', $product->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div class="md:col-span-2">
                    <div class="mb-6 p-5 rounded-2xl bg-white/40 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700 shadow-sm">
                        <div class="flex items-center justify-between mb-3">
                            <p class="text-sm font-bold text-slate-800 dark:text-slate-200 uppercase tracking-wide">Varian Produk <span class="text-slate-400 font-normal normal-case">(Opsional)</span></p>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="useVariantToggle" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-slate-600 peer-checked:bg-blue-600"></div>
                                <span class="ml-3 text-sm font-medium text-slate-700 dark:text-slate-300">Aktifkan</span>
                            </label>
                        </div>

                        <div id="variantModeBadge" class="mb-3 inline-flex items-center px-2.5 py-1 text-[10px] font-bold tracking-wide rounded-full bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-300">
                            Mode Non-Varian
                        </div>

                        <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">
                            Jika aktif, harga dan stok utama akan diambil otomatis dari masing-masing varian.
                        </p>

                        <div id="variantSection" class="space-y-4">
                            <div id="variantRows" class="space-y-3"></div>

                            <button type="button" id="addVariantBtn"
                                    class="mt-2 inline-flex items-center px-4 py-2 text-sm font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600 rounded-xl transition-all">
                                <i class="fas fa-plus mr-2"></i>Tambah Varian
                            </button>
                        </div>

                        <div class="text-[10px] text-slate-400 mt-3 flex items-center">
                            <i class="fas fa-info-circle mr-1.5"></i> Setiap nama varian hanya boleh dipakai sekali.
                        </div>
                    </div>

                    <label for="deskripsi" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                        Deskripsi <span class="text-red-500">*</span>
                    </label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" required
                              class="w-full px-4 py-3 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gambar (Multi Image Manager) -->
                <div class="md:col-span-2 mt-4" x-data="editImageUploader()">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-3">
                        Gambar Produk <span class="text-slate-400 font-normal text-xs ml-1">(Maks. 5 gambar)</span>
                    </label>

                    <!-- Existing Images -->
                    <div x-show="existingImages.length > 0" class="mb-4">
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide mb-2">Gambar saat ini</p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                            <template x-for="(img, index) in existingImages" :key="'existing-'+index">
                                <div class="relative group rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm aspect-square">
                                    <img :src="img.url" class="w-full h-full object-cover"
                                         onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}';">
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                        <button type="button" @click.stop="removeExisting(index)"
                                                class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-red-500 hover:bg-red-50 shadow-lg transition">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </div>
                                    <div x-show="index === 0 && newFiles.length === 0" class="absolute top-1.5 left-1.5 px-2 py-0.5 bg-blue-500 text-white text-[9px] font-bold rounded-lg">
                                        UTAMA
                                    </div>
                                    <!-- Hidden input to keep this image -->
                                    <input type="hidden" name="existing_gambar[]" :value="img.path">
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- New Images Preview -->
                    <div x-show="newFiles.length > 0" class="mb-4">
                        <p class="text-xs text-slate-400 font-semibold uppercase tracking-wide mb-2">Gambar baru</p>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                            <template x-for="(file, index) in newFiles" :key="'new-'+index">
                                <div class="relative group rounded-xl overflow-hidden border-2 border-blue-200 bg-white shadow-sm aspect-square">
                                    <img :src="file.preview" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                        <button type="button" @click.stop="removeNew(index)"
                                                class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-red-500 hover:bg-red-50 shadow-lg transition">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </div>
                                    <div class="absolute top-1.5 right-1.5 px-2 py-0.5 bg-emerald-500 text-white text-[9px] font-bold rounded-lg">
                                        BARU
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Drop Zone (if not full) -->
                    <div x-show="totalCount < 5">
                        <div class="border-2 border-dashed rounded-2xl p-5 text-center transition-all duration-200 cursor-pointer"
                             :class="isDragging ? 'border-blue-400 bg-blue-50' : 'border-slate-200 bg-slate-50 hover:border-blue-300 hover:bg-blue-50/50'"
                             @click="$refs.fileInput.click()"
                             @dragover.prevent="isDragging = true"
                             @dragleave.prevent="isDragging = false"
                             @drop.prevent="handleDrop($event)">
                            <div class="flex flex-col items-center">
                                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center mb-2">
                                    <i class="fas fa-plus text-blue-500"></i>
                                </div>
                                <p class="text-sm font-semibold text-slate-600">Tambah Gambar</p>
                                <div class="mt-1.5 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold"
                                     :class="totalCount >= 5 ? 'bg-red-50 text-red-500' : 'bg-blue-50 text-blue-500'">
                                    <span x-text="totalCount"></span>/5 gambar
                                </div>
                            </div>
                        </div>
                    </div>

                    <div x-show="totalCount >= 5" class="p-3 bg-amber-50 border border-amber-200 rounded-xl text-center">
                        <p class="text-xs font-semibold text-amber-600"><i class="fas fa-info-circle mr-1"></i>Maksimal 5 gambar tercapai. Hapus gambar untuk menambahkan yang baru.</p>
                    </div>

                    <input type="file" x-ref="fileInput" name="gambar[]" accept="image/*" multiple class="hidden"
                           @change="handleFiles($event)">

                    <!-- Hidden inputs for removed images -->
                    <template x-for="path in removedPaths" :key="'rm-'+path">
                        <input type="hidden" name="hapus_gambar[]" :value="path">
                    </template>

                    @error('gambar')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    @error('gambar.*')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-700/50 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">
                <a href="{{ route('admin.products.index') }}" class="w-full sm:w-auto px-6 py-3 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 transition-colors text-center shadow-sm">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-bold rounded-2xl shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:-translate-y-0.5 transition-all text-center">
                    <i class="fas fa-save mr-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
@php
    $defaultActiveVariants = $product->variants
        ->where('aktif', true)
        ->map(function ($variant) {
            return [
                'nama' => $variant->nama,
                'harga' => $variant->harga,
                'stok' => $variant->stok,
            ];
        })
        ->values()
        ->toArray();

    $existingVariantsPayload = old('variants', $defaultActiveVariants);
@endphp
<script>
    // Multi-image manager for edit page
    function editImageUploader() {
        return {
            existingImages: [],
            newFiles: [],
            removedPaths: [],
            isDragging: false,
            get totalCount() { return this.existingImages.length + this.newFiles.length; },
            init() {
                this.existingImages = [];
                const images = @json($product->image_urls ?? []);
                const paths = @json(is_array($product->gambar) ? $product->gambar : ($product->gambar ? [$product->gambar] : []));
                images.forEach((url, i) => {
                    this.existingImages.push({ url, path: paths[i] || '' });
                });
            },
            removeExisting(index) {
                const removed = this.existingImages.splice(index, 1)[0];
                if (removed.path) this.removedPaths.push(removed.path);
            },
            handleFiles(event) {
                const files = Array.from(event.target.files).filter(f => f.type.startsWith('image/'));
                event.target.value = ''; // reset BEFORE sync
                this.addNewFiles(files);
            },
            handleDrop(event) {
                this.isDragging = false;
                const files = Array.from(event.dataTransfer.files).filter(f => f.type.startsWith('image/'));
                this.addNewFiles(files);
            },
            addNewFiles(files) {
                const remaining = 5 - this.totalCount;
                if (remaining <= 0) return;
                
                const uniqueFiles = files.filter(f => {
                    return !this.newFiles.some(existing => existing.file.name === f.name && existing.file.size === f.size);
                });

                uniqueFiles.slice(0, remaining).forEach(file => {
                    if (file.size > 2 * 1024 * 1024) return;
                    this.newFiles.push({ file, preview: URL.createObjectURL(file) });
                });
                this.syncFileInput();
            },
            removeNew(index) {
                URL.revokeObjectURL(this.newFiles[index].preview);
                this.newFiles.splice(index, 1);
                this.syncFileInput();
            },
            syncFileInput() {
                const dt = new DataTransfer();
                this.newFiles.forEach(f => dt.items.add(f.file));
                this.$refs.fileInput.files = dt.files;
            }
        };
    }
</script>
<script>
    (() => {
        const variantOptions = ['kecil', 'sedang', 'besar'];
        const variantRows = document.getElementById('variantRows');
        const variantSection = document.getElementById('variantSection');
        const useVariantToggle = document.getElementById('useVariantToggle');
        const addVariantBtn = document.getElementById('addVariantBtn');
        const form = document.querySelector('form[action="{{ route('admin.products.update', $product) }}"]');
        const basePriceInput = document.getElementById('harga');
        const baseStockInput = document.getElementById('stok');

        const existingVariants = @json($existingVariantsPayload);

        function isVariantModeEnabled() {
            return !!useVariantToggle.checked;
        }

        function getSelectedNames(exceptRow = null) {
            return Array.from(variantRows.querySelectorAll('.variant-row'))
                .filter((row) => row !== exceptRow)
                .map((row) => row.querySelector('.variant-name')?.value)
                .filter(Boolean);
        }

        function refreshSelectOptions() {
            const rows = Array.from(variantRows.querySelectorAll('.variant-row'));

            rows.forEach((row) => {
                const select = row.querySelector('.variant-name');
                const current = select?.value || '';
                const takenByOthers = getSelectedNames(row);

                select.innerHTML = '<option value="">Pilih varian</option>';

                variantOptions.forEach((name) => {
                    const option = document.createElement('option');
                    option.value = name;
                    option.textContent = name.charAt(0).toUpperCase() + name.slice(1);
                    option.disabled = takenByOthers.includes(name) && name !== current;
                    option.selected = current === name;
                    select.appendChild(option);
                });
            });

            addVariantBtn.disabled = !isVariantModeEnabled() || rows.length >= variantOptions.length;
            addVariantBtn.classList.toggle('opacity-50', addVariantBtn.disabled);
            addVariantBtn.classList.toggle('cursor-not-allowed', addVariantBtn.disabled);
        }

        function syncVariantModeUI() {
            const enabled = isVariantModeEnabled();
            const modeBadge = document.getElementById('variantModeBadge');
            variantSection.style.display = enabled ? '' : 'none';

            if (modeBadge) {
                modeBadge.textContent = enabled ? 'Mode Varian Aktif' : 'Mode Non-Varian';
                modeBadge.className = enabled
                    ? 'mb-3 inline-flex items-center px-2.5 py-1 text-[10px] font-bold tracking-wide rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800/50'
                    : 'mb-3 inline-flex items-center px-2.5 py-1 text-[10px] font-bold tracking-wide rounded-full bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-300';
            }

            basePriceInput.required = !enabled;
            baseStockInput.required = !enabled;
            basePriceInput.disabled = enabled;
            baseStockInput.disabled = enabled;

            refreshSelectOptions();
        }

        function createRow(data = {}) {
            const row = document.createElement('div');
            row.className = 'variant-row p-4 bg-white/60 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-600 rounded-2xl shadow-sm';
            row.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Nama Varian</label>
                        <select class="variant-name w-full px-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-blue-500/20 text-sm appearance-none">
                            <option value="">Pilih varian</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Harga</label>
                        <input type="number" min="0" class="variant-price w-full px-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-blue-500/20 text-sm"
                               value="${data.harga ?? ''}">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1.5">Stok</label>
                        <input type="number" min="0" class="variant-stock w-full px-3 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-blue-500/20 text-sm"
                               value="${data.stok ?? ''}">
                    </div>
                    <div>
                        <button type="button" class="remove-variant w-full px-3 py-2.5 bg-rose-100 text-rose-700 hover:bg-rose-200 dark:bg-rose-900/30 dark:text-rose-400 dark:hover:bg-rose-900/50 rounded-xl transition font-bold text-sm">
                            <i class="fas fa-trash mr-1.5"></i>Hapus
                        </button>
                    </div>
                </div>
            `;

            const select = row.querySelector('.variant-name');
            if (data.nama) {
                select.dataset.initialValue = String(data.nama).toLowerCase();
            }

            row.querySelector('.remove-variant').addEventListener('click', () => {
                row.remove();
                refreshSelectOptions();
            });

            select.addEventListener('change', refreshSelectOptions);
            variantRows.appendChild(row);
            refreshSelectOptions();

            if (select.dataset.initialValue) {
                select.value = select.dataset.initialValue;
                refreshSelectOptions();
                delete select.dataset.initialValue;
            }
        }

        function appendHiddenVariantInputs() {
            Array.from(form.querySelectorAll('.variant-hidden-input')).forEach((el) => el.remove());

            if (!isVariantModeEnabled()) {
                return 0;
            }

            let index = 0;
            Array.from(variantRows.querySelectorAll('.variant-row')).forEach((row) => {
                const nama = row.querySelector('.variant-name')?.value || '';
                const harga = row.querySelector('.variant-price')?.value || '';
                const stok = row.querySelector('.variant-stock')?.value || '';

                if (!nama && !harga && !stok) {
                    return;
                }

                [
                    { key: 'nama', value: nama },
                    { key: 'harga', value: harga },
                    { key: 'stok', value: stok },
                ].forEach((field) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.className = 'variant-hidden-input';
                    input.name = `variants[${index}][${field.key}]`;
                    input.value = field.value;
                    form.appendChild(input);
                });

                index += 1;
            });

            return index;
        }

        addVariantBtn.addEventListener('click', () => {
            if (variantRows.querySelectorAll('.variant-row').length >= variantOptions.length) {
                return;
            }
            createRow();
        });

        useVariantToggle.addEventListener('change', syncVariantModeUI);

        form.addEventListener('submit', (event) => {
            const variantCount = appendHiddenVariantInputs();

            if (isVariantModeEnabled() && variantCount === 0) {
                event.preventDefault();
                alert('Mode varian aktif, silakan tambahkan minimal 1 varian.');
            }
        });

        if (Array.isArray(existingVariants) && existingVariants.length > 0) {
            existingVariants.forEach((variant) => createRow(variant || {}));
            useVariantToggle.checked = true;
        }

        syncVariantModeUI();
    })();
</script>
@endpush
