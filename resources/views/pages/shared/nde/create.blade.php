<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Buat Nota Dinas Baru</h2>
    </x-slot>

    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
        <style>
            .note-editor.note-frame {
                border: 1px solid #e5e7eb !important;
                border-radius: 1rem !important;
                overflow: hidden;
                background-color: #ffffff;
                box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.03);
            }
            .note-editor.note-frame.is-focused {
                border-color: #ef4444 !important;
                box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.12);
            }
            .note-toolbar {
                background-color: #f9fafb !important;
                border-bottom: 1px solid #e5e7eb !important;
                padding: 0.5rem 0.75rem !important;
            }
            .note-btn {
                border-radius: 0.5rem !important;
                border-color: #e5e7eb !important;
                background-color: #ffffff !important;
                color: #374151 !important;
                font-size: 0.8125rem !important;
            }
            .note-btn:hover,
            .note-btn.active {
                background-color: #fef2f2 !important;
                border-color: #fecaca !important;
                color: #dc2626 !important;
            }
            .note-editable {
                background-color: #ffffff !important;
                padding: 1.25rem !important;
                font-family: 'Plus Jakarta Sans', sans-serif !important;
                font-size: 0.95rem !important;
                line-height: 1.7 !important;
                color: #1f2937 !important;
            }
            .note-editable ul {
                list-style-type: disc !important;
                padding-left: 1.5rem !important;
                margin: 0.5rem 0 !important;
            }
            .note-editable ol {
                list-style-type: decimal !important;
                padding-left: 1.5rem !important;
                margin: 0.5rem 0 !important;
            }
            .note-editable blockquote {
                border-left: 4px solid #ef4444 !important;
                padding-left: 1rem !important;
                color: #4b5563 !important;
                margin: 0.75rem 0 !important;
            }
            .note-editable table {
                width: 100%;
                border-collapse: collapse;
                margin: 0.75rem 0;
            }
            .note-editable table td,
            .note-editable table th {
                border: 1px solid #d1d5db;
                padding: 0.5rem 0.75rem;
            }
            .note-editable h1, .note-editable h2, .note-editable h3, .note-editable h4 {
                font-weight: 700 !important;
                margin: 0.75rem 0 0.4rem !important;
                color: #111827 !important;
            }
            .note-editable h1 { font-size: 1.5rem !important; }
            .note-editable h2 { font-size: 1.25rem !important; }
            .note-editable h3 { font-size: 1.125rem !important; }
            .note-statusbar {
                background-color: #f9fafb !important;
                border-top: 1px solid #e5e7eb !important;
            }
        </style>
    @endpush

    <div class="py-6 w-full">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden p-6 sm:p-8">
                <form id="nde-form" action="{{ route('shared.nde.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Jenis Nota Dinas</label>
                            <select name="jenis_id" required class="w-full px-4 py-3 rounded-2xl bg-gray-50 border-gray-200 focus:ring-red-500 focus:border-red-500 font-medium">
                                <option value="">-- Pilih Jenis --</option>
                                @foreach($jenisNde as $jenis)
                                    <option value="{{ $jenis->id }}" {{ old('jenis_id') == $jenis->id ? 'selected' : '' }}>{{ $jenis->nama }} ({{ $jenis->kode }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Tanggal</label>
                            <input type="date" name="tanggal" required value="{{ old('tanggal', date('Y-m-d')) }}"
                                class="w-full px-4 py-3 rounded-2xl bg-gray-50 border-gray-200 focus:ring-red-500 focus:border-red-500 font-medium">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Perihal</label>
                        <input type="text" name="perihal" required value="{{ old('perihal') }}" placeholder="Masukkan perihal nota dinas"
                            class="w-full px-4 py-3 rounded-2xl bg-gray-50 border-gray-200 focus:ring-red-500 focus:border-red-500 font-medium text-lg font-bold">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Penerima</label>
                        
                        {{-- Filter and Search --}}
                        <div class="flex flex-col md:flex-row gap-3 mb-4">
                            <div class="relative flex-1">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </span>
                                <input type="text" id="penerima-search" placeholder="Cari nama penerima..." 
                                    class="w-full pl-10 pr-4 py-2 rounded-xl bg-gray-50 border-gray-200 focus:ring-red-500 focus:border-red-500 text-sm">
                            </div>
                            <div class="md:w-48">
                                <select id="role-filter" class="w-full px-4 py-2 rounded-xl bg-gray-50 border-gray-200 focus:ring-red-500 focus:border-red-500 text-sm">
                                    <option value="">Semua Role</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3 flex items-center gap-2">
                            <input type="checkbox" id="select-all" class="rounded text-red-600 focus:ring-red-500 border-gray-300 w-4 h-4">
                            <label for="select-all" class="text-xs font-bold text-gray-500 uppercase tracking-wider cursor-pointer select-none">Pilih Semua Terlihat</label>
                        </div>

                        <div id="penerima-list" class="bg-gray-50 rounded-2xl border border-gray-200 p-4 max-h-60 overflow-y-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                            @foreach($users as $user)
                                <label class="penerima-item flex items-center gap-3 p-3 bg-white rounded-xl border border-gray-100 hover:border-red-200 cursor-pointer transition-all"
                                    data-name="{{ strtolower($user->name) }}"
                                    data-roles="{{ strtolower($user->roles->pluck('name')->join(',')) }}">
                                    <input type="checkbox" name="penerima_ids[]" value="{{ $user->id }}" {{ in_array($user->id, old('penerima_ids', [])) ? 'checked' : '' }} class="rounded text-red-600 focus:ring-red-500 border-gray-300 w-5 h-5">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-gray-800">{{ $user->name }}</span>
                                        <span class="text-[10px] text-gray-400 uppercase font-bold">{{ $user->roles->pluck('name')->join(', ') }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <div id="no-results" class="hidden p-8 text-center text-gray-500 bg-gray-50 rounded-2xl border border-gray-200 mt-2">
                            <p class="font-medium">Tidak ada penerima yang ditemukan</p>
                        </div>
                        @error('penerima_ids')
                            <p class="mt-1 text-red-500 text-xs font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="isi-editor" class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Isi Nota Dinas</label>
                        <textarea id="isi-editor" name="isi" rows="12" placeholder="Tuliskan isi nota dinas di sini..."
                            class="w-full px-4 py-3 rounded-2xl bg-gray-50 border-gray-200 focus:ring-red-500 focus:border-red-500 font-medium">{{ old('isi') }}</textarea>
                        <p id="isi-error" class="hidden mt-2 text-red-500 text-xs font-bold">Isi Nota Dinas tidak boleh kosong.</p>
                        @error('isi')
                            <p class="mt-2 text-red-500 text-xs font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">Lampiran (Opsional)</label>
                        <div class="relative group">
                            <input type="file" name="lampiran" id="lampiran" class="hidden" onchange="updateFileName(this)">
                            <label for="lampiran" class="flex items-center gap-4 p-4 border-2 border-dashed border-gray-200 rounded-2xl cursor-pointer group-hover:border-red-400 transition-colors">
                                <div class="p-3 bg-gray-100 text-gray-400 rounded-xl group-hover:bg-red-50 group-hover:text-red-600 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                </div>
                                <div>
                                    <p id="file-name" class="font-bold text-gray-600">Klik untuk unggah lampiran</p>
                                    <p class="text-xs text-gray-400">PDF, JPG, PNG, DOCX, XLSX (Max 5MB)</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="flex gap-4 pt-4 border-t border-gray-100">
                        <a href="{{ route('shared.nde.index') }}" 
                            class="flex-1 px-6 py-4 border border-gray-200 text-gray-600 rounded-2xl font-bold text-center hover:bg-gray-50 transition-colors">Batal</a>
                        <button type="submit" 
                            class="flex-1 px-6 py-4 bg-red-600 text-white rounded-2xl font-bold hover:bg-red-700 transition-all shadow-lg shadow-red-100">Kirim Nota Dinas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateFileName(input) {
            const fileName = input.files[0] ? input.files[0].name : 'Klik untuk unggah lampiran';
            document.getElementById('file-name').innerText = fileName;
        }

        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('penerima-search');
            const roleFilter = document.getElementById('role-filter');
            const selectAllCheckbox = document.getElementById('select-all');
            const items = document.querySelectorAll('.penerima-item');
            const noResults = document.getElementById('no-results');
            const listWrapper = document.getElementById('penerima-list');

            function filterItems() {
                const searchTerm = searchInput.value.toLowerCase();
                const selectedRole = roleFilter.value.toLowerCase();
                let hasVisible = false;

                items.forEach(item => {
                    const name = item.dataset.name;
                    const roles = item.dataset.roles;
                    
                    const matchesSearch = name.includes(searchTerm);
                    const matchesRole = selectedRole === '' || roles.split(',').some(r => r.trim() === selectedRole);

                    if (matchesSearch && matchesRole) {
                        item.classList.remove('hidden');
                        item.classList.add('flex');
                        hasVisible = true;
                    } else {
                        item.classList.remove('flex');
                        item.classList.add('hidden');
                        // Optional: uncheck if hidden? Usually better to keep checked but user might prefer only visible.
                        // For now we just filter visibility.
                    }
                });

                if (hasVisible) {
                    noResults.classList.add('hidden');
                    listWrapper.classList.remove('hidden');
                } else {
                    noResults.classList.remove('hidden');
                    listWrapper.classList.add('hidden');
                }

                // Reset select all checkbox when filters change
                selectAllCheckbox.checked = false;
            }

            // Select All logic
            selectAllCheckbox.addEventListener('change', function() {
                const isChecked = this.checked;
                items.forEach(item => {
                    if (!item.classList.contains('hidden')) {
                        const checkbox = item.querySelector('input[type="checkbox"]');
                        if (checkbox) checkbox.checked = isChecked;
                    }
                });
            });

            searchInput.addEventListener('input', filterItems);
            roleFilter.addEventListener('change', filterItems);
        });
    </script>

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
        <script>
            $(document).ready(function() {
                const $editor = $('#isi-editor');
                const $isiError = $('#isi-error');

                $editor.summernote({
                    placeholder: 'Tuliskan isi nota dinas dengan format yang rapi dan lengkap di sini...',
                    tabsize: 2,
                    height: 380,
                    minHeight: 280,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
                        ['fontname', ['fontname']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph', 'height']],
                        ['table', ['table']],
                        ['insert', ['link', 'hr']],
                        ['view', ['fullscreen', 'codeview', 'undo', 'redo', 'help']]
                    ],
                    callbacks: {
                        onFocus: function() {
                            $editor.next('.note-editor').addClass('is-focused');
                        },
                        onBlur: function() {
                            $editor.next('.note-editor').removeClass('is-focused');
                        },
                        onChange: function() {
                            $isiError.addClass('hidden');
                        }
                    }
                });

                $('#nde-form').on('submit', function(e) {
                    const htmlContent = $editor.summernote('code');
                    const plainText = $('<div>').html(htmlContent).text().replace(/\u00a0/g, ' ').trim();

                    if ($editor.summernote('isEmpty') || plainText.length === 0) {
                        e.preventDefault();
                        $isiError.removeClass('hidden');
                        $editor.summernote('focus');
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Isi Nota Dinas Kosong',
                                text: 'Silakan tuliskan isi nota dinas terlebih dahulu.',
                                confirmButtonColor: '#dc2626'
                            });
                        }
                        return false;
                    }

                    $editor.val(htmlContent);
                });
            });
        </script>
    @endpush
</x-app-layout>
