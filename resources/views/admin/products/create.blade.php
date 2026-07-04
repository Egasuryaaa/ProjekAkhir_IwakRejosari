@extends('admin.layouts.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="glass-panel backdrop-blur-xl bg-white/70 dark:bg-slate-800/70 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.06)] dark:shadow-[0_8px_30px_rgb(0,0,0,0.15)] border border-white/80 dark:border-slate-700/50 overflow-hidden">
        <div class="p-6 border-b border-slate-100/60 dark:border-slate-700/50 bg-white/40 dark:bg-slate-800/40 flex items-center justify-between">
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Produk
            </a>
            <h2 class="text-xl font-extrabold text-slate-800 dark:text-slate-100 tracking-tight">Tambah Produk Baru</h2>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Nama -->
                <div class="md:col-span-2">
                    <label for="nama" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                        Nama Produk <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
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
                    <div class="relative">
                        <select id="kategori_id" name="kategori_id" required
                                class="w-full px-4 py-3 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all appearance-none @error('kategori_id') border-red-500 @enderror">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('kategori_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                    </div>
                    @error('kategori_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Habitat Ikan -->
                <div>
                    <label for="jenis_ikan" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                        Habitat Ikan <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select id="jenis_ikan" name="jenis_ikan" required
                                class="w-full px-4 py-3 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all appearance-none @error('jenis_ikan') border-red-500 @enderror">
                            <option value="">Pilih Habitat</option>
                            <option value="ikan air tawar" {{ old('jenis_ikan') == 'ikan air tawar' ? 'selected' : '' }}>Ikan Air Tawar</option>
                            <option value="ikan air laut" {{ old('jenis_ikan') == 'ikan air laut' ? 'selected' : '' }}>Ikan Air Laut</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                    </div>
                    @error('jenis_ikan')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Harga -->
                <div id="basePriceGroup">
                    <label for="harga" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                        Harga (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="harga" name="harga" value="{{ old('harga') }}" required min="0"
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
                    <input type="number" id="stok" name="stok" value="{{ old('stok') }}" required min="0"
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
                    <input type="number" id="berat" name="berat" value="{{ old('berat') }}" required min="0" step="0.01"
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
                    <div class="relative">
                        <select id="status" name="status" required
                                class="w-full px-4 py-3 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all appearance-none @error('status') border-red-500 @enderror">
                            <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none text-xs"></i>
                    </div>
                    @error('status')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi & Varian -->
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
                              class="w-full px-4 py-3 bg-white/50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-600 rounded-2xl focus:bg-white dark:focus:bg-slate-800 focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gambar (Multi Image Manager) -->
                <div class="md:col-span-2 mt-4" x-data="imageUploader()" x-init="init()">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-3">
                        Gambar Produk <span class="text-slate-400 font-normal text-xs ml-1">(Maks. 5 gambar)</span>
                    </label>

                    <!-- Drop Zone -->
                    <div class="border-2 border-dashed rounded-2xl p-8 text-center transition-all duration-200 cursor-pointer"
                         :class="isDragging ? 'border-blue-400 bg-blue-50/50 dark:bg-blue-900/20' : 'border-slate-200 dark:border-slate-600 bg-white/50 dark:bg-slate-800/50 hover:border-blue-300 hover:bg-blue-50/30'"
                         @click="$refs.fileInput.click()"
                         @dragover.prevent="isDragging = true"
                         @dragleave.prevent="isDragging = false"
                         @drop.prevent="handleDrop($event)">
                        <div class="flex flex-col items-center">
                            <div class="w-14 h-14 bg-blue-100 dark:bg-blue-900/40 rounded-2xl flex items-center justify-center mb-4 shadow-sm">
                                <i class="fas fa-cloud-upload-alt text-blue-500 dark:text-blue-400 text-xl"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-700 dark:text-slate-300">Klik atau drag gambar ke sini</p>
                            <p class="text-[11px] font-semibold tracking-wide text-slate-400 mt-1.5 uppercase">JPG, PNG, GIF — Maks 2MB / gambar</p>
                            <div class="mt-3 inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold tracking-wide"
                                 :class="files.length >= 5 ? 'bg-rose-100 text-rose-600 dark:bg-rose-900/40 dark:text-rose-400' : 'bg-blue-100 text-blue-600 dark:bg-blue-900/40 dark:text-blue-400'">
                                <span x-text="files.length"></span>/5 gambar
                            </div>
                        </div>
                    </div>

                    <input type="file" x-ref="fileInput" name="gambar[]" accept="image/*" multiple class="hidden"
                           @change="handleFiles($event)">

                    <!-- Image Previews -->
                    <div x-show="files.length > 0" class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                        <template x-for="(file, index) in files" :key="index">
                            <div class="relative group rounded-xl overflow-hidden border-2 border-blue-200 bg-white shadow-sm aspect-square">
                                <img :src="file.preview" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                    <button type="button" @click.stop="removeFile(index)"
                                            class="w-8 h-8 bg-white rounded-full flex items-center justify-center text-red-500 hover:bg-red-50 shadow-lg transition">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </div>
                                <div x-show="index === 0" class="absolute top-1.5 left-1.5 px-2 py-0.5 bg-blue-500 text-white text-[9px] font-bold rounded-lg shadow-sm">
                                    UTAMA
                                </div>
                            </div>
                        </template>
                    </div>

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
                    <i class="fas fa-save mr-2"></i>Simpan Produk Baru
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Multi-image uploader Alpine component
    function imageUploader() {
        return {
            files: [],
            isDragging: false,
            init() {},
            handleFiles(event) {
                const newFiles = Array.from(event.target.files);
                event.target.value = ''; // reset BEFORE sync so same file can be re-selected
                this.addFiles(newFiles);
            },
            handleDrop(event) {
                this.isDragging = false;
                const newFiles = Array.from(event.dataTransfer.files).filter(f => f.type.startsWith('image/'));
                this.addFiles(newFiles);
            },
            addFiles(newFiles) {
                const remaining = 5 - this.files.length;
                if (remaining <= 0) return;

                const uniqueFiles = newFiles.filter(f => {
                    return !this.files.some(existing => existing.file.name === f.name && existing.file.size === f.size);
                });

                const toAdd = uniqueFiles.slice(0, remaining);
                toAdd.forEach(file => {
                    if (file.size > 2 * 1024 * 1024) return; // skip > 2MB
                    this.files.push({ file, preview: URL.createObjectURL(file) });
                });
                this.syncFileInput();
            },
            removeFile(index) {
                URL.revokeObjectURL(this.files[index].preview);
                this.files.splice(index, 1);
                this.syncFileInput();
            },
            syncFileInput() {
                const dt = new DataTransfer();
                this.files.forEach(f => dt.items.add(f.file));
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
        const form = document.querySelector('form[action="{{ route('admin.products.store') }}"]');
        const basePriceInput = document.getElementById('harga');
        const baseStockInput = document.getElementById('stok');

        const oldVariants = @json(old('variants', []));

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

        if (Array.isArray(oldVariants) && oldVariants.length > 0) {
            oldVariants.forEach((variant) => createRow(variant || {}));
            useVariantToggle.checked = true;
        }

        syncVariantModeUI();
    })();
</script>
@endpush
