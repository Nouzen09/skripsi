@extends('pages.layouts.admin')
@section('title', 'Upload Dokumen Guru')
@section('description', 'Unggah dokumen terkait guru di sini.')
@section('content')
<section class="section">
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
            <h5 class="card-title mb-0 fw-bold text-navy">
                <i class="bi bi-cloud-upload-fill me-2"></i>Upload Dokumen Guru
            </h5>
            <button onclick="window.history.back()" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </button>
        </div>
        <div class="card-body p-4">
            <!-- Info Guru -->
            <div class="alert alert-info border-0 mb-4">
                <div class="d-flex align-items-center">
                    <i class="bi bi-info-circle-fill me-3 fs-4"></i>
                    <div>
                        <h6 class="mb-1 fw-bold">Informasi Guru</h6>
                        <p class="mb-0 small">
                            <strong>Nama:</strong> {{ $teacher->name }} | 
                            <strong>NIP:</strong> {{ $teacher->nip }}
                        </p>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.teacher.document.store', $teacher->id) }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                @csrf
                <input type="hidden" name="teacher_id" value="{{ $teacher->id }}">

                <!-- Container untuk form dokumen -->
                <div id="documentContainer">
                    <!-- Form Dokumen Pertama -->
                    <div class="document-item border rounded p-3 mb-3 position-relative">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0 fw-semibold text-navy">
                                <i class="bi bi-file-earmark-text me-2"></i>Dokumen #1
                            </h6>
                        </div>

                        <div class="row g-3">
                            <!-- Jenis Dokumen -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Jenis Dokumen <span class="text-danger">*</span>
                                </label>
                                
                                <select class="form-select" name="documents[0][type]" required>
                                    <option value="" disabled {{ old('documents.0.type') ? '' : 'selected' }}>
                                        -- Pilih Jenis Dokumen --
                                    </option>

                                    @foreach(\App\Enums\DocumentType::cases() as $documentType)
                                        <option value="{{ $documentType->value }}"
                                            {{ old('documents.0.type') == $documentType->value ? 'selected' : '' }}>
                                            {{ $documentType->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- File Upload -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    File Dokumen <span class="text-danger">*</span>
                                </label>
                                <input type="file" 
                                       class="form-control" 
                                       name="documents[0][file]" 
                                       accept=".pdf,.jpg,.jpeg,.png"
                                       required>
                                <small class="text-muted">Format: PDF, JPG, PNG (Max: 2MB)</small>
                            </div>

                            <!-- Deskripsi -->
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Deskripsi/Keterangan</label>
                                <textarea class="form-control" 
                                          name="documents[0][description]" 
                                          rows="2"
                                          placeholder="Masukkan keterangan dokumen (opsional)"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Tambah Dokumen -->
                <div class="mb-4">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="addDocumentBtn">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Dokumen
                    </button>
                    <small class="text-muted ms-2">Klik untuk menambah form dokumen</small>
                </div>

                <!-- Divider -->
                <hr class="my-4">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" onclick="window.history.back()" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i>Batal
                    </button>
                    <button type="reset" class="btn btn-outline-warning" id="resetBtn">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-cloud-upload me-1"></i>Upload Dokumen
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Custom Style -->
<style>
.text-navy {
    color: #1e3a8a;
}

.document-item {
    background-color: #f9fafb;
    transition: all 0.3s ease;
}

.document-item:hover {
    background-color: #f3f4f6;
}

.btn-remove-document {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 10;
}

.fade-in {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    let documentCount = 1;
    const documentContainer = document.getElementById('documentContainer');
    const addDocumentBtn = document.getElementById('addDocumentBtn');
    const resetBtn = document.getElementById('resetBtn');

    // Fungsi untuk menambah form dokumen
    addDocumentBtn.addEventListener('click', function() {
        documentCount++;
        
        const newDocumentForm = `
            <div class="document-item border rounded p-3 mb-3 position-relative fade-in">
                <!-- Tombol Hapus -->
                <button type="button" class="btn btn-danger btn-sm btn-remove-document" onclick="removeDocument(this)">
                    <i class="bi bi-trash"></i>
                </button>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-semibold text-navy">
                        <i class="bi bi-file-earmark-text me-2"></i>Dokumen #${documentCount}
                    </h6>
                </div>

                <div class="row g-3">
                    <!-- Jenis Dokumen -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            Jenis Dokumen <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" name="documents[${documentCount - 1}][type]" required>
                            <option value="" disabled {{ old('documents.${documentCount - 1}.type') ? '' : 'selected' }}>
                                -- Pilih Jenis Dokumen --
                            </option>

                            @foreach(\App\Enums\DocumentType::cases() as $documentType)
                                <option value="{{ $documentType->value }}"
                                    {{ old('documents.${documentCount - 1}.type') == $documentType->value ? 'selected' : '' }}>
                                    {{ $documentType->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- File Upload -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            File Dokumen <span class="text-danger">*</span>
                        </label>
                        <input type="file" 
                               class="form-control" 
                               name="documents[${documentCount - 1}][file]" 
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                               required>
                        <small class="text-muted">Format: PDF, DOC, DOCX, JPG, PNG (Max: 2MB)</small>
                    </div>

                    <!-- Deskripsi -->
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Deskripsi/Keterangan</label>
                        <textarea class="form-control" 
                                  name="documents[${documentCount - 1}][description]" 
                                  rows="2"
                                  placeholder="Masukkan keterangan dokumen (opsional)"></textarea>
                    </div>
                </div>
            </div>
        `;
        
        documentContainer.insertAdjacentHTML('beforeend', newDocumentForm);
        
        // Update numbering
        updateDocumentNumbers();
    });

    // Fungsi untuk reset form
    resetBtn.addEventListener('click', function() {
        // Hapus semua form kecuali yang pertama
        const allDocuments = document.querySelectorAll('.document-item');
        for (let i = 1; i < allDocuments.length; i++) {
            allDocuments[i].remove();
        }
        
        documentCount = 1;
        updateDocumentNumbers();
    });

    // Fungsi untuk update nomor dokumen
    function updateDocumentNumbers() {
        const allDocuments = document.querySelectorAll('.document-item');
        allDocuments.forEach((doc, index) => {
            const heading = doc.querySelector('h6');
            if (heading) {
                heading.innerHTML = `<i class="bi bi-file-earmark-text me-2"></i>Dokumen #${index + 1}`;
            }
            
            // Update name attributes
            const select = doc.querySelector('select');
            const fileInput = doc.querySelector('input[type="file"]');
            const textarea = doc.querySelector('textarea');
            
            if (select) select.name = `documents[${index}][type]`;
            if (fileInput) fileInput.name = `documents[${index}][file]`;
            if (textarea) textarea.name = `documents[${index}][description]`;
        });
    }

    // Validasi ukuran file
    document.getElementById('uploadForm').addEventListener('submit', function(e) {
        const fileInputs = document.querySelectorAll('input[type="file"]');
        let isValid = true;
        
        fileInputs.forEach(input => {
            if (input.files.length > 0) {
                const fileSize = input.files[0].size / 1024 / 1024; // Convert to MB
                if (fileSize > 2) {
                    alert('Ukuran file ' + input.files[0].name + ' melebihi 2MB!');
                    isValid = false;
                }
            }
        });
        
        if (!isValid) {
            e.preventDefault();
        }
    });
});

// Fungsi untuk menghapus form dokumen
function removeDocument(button) {
    const documentItem = button.closest('.document-item');
    
    // Konfirmasi sebelum menghapus
    if (confirm('Apakah Anda yakin ingin menghapus form dokumen ini?')) {
        documentItem.style.animation = 'fadeOut 0.3s ease-out';
        
        setTimeout(() => {
            documentItem.remove();
            
            // Update numbering setelah dihapus
            const allDocuments = document.querySelectorAll('.document-item');
            allDocuments.forEach((doc, index) => {
                const heading = doc.querySelector('h6');
                if (heading) {
                    heading.innerHTML = `<i class="bi bi-file-earmark-text me-2"></i>Dokumen #${index + 1}`;
                }
                
                // Update name attributes
                const select = doc.querySelector('select');
                const fileInput = doc.querySelector('input[type="file"]');
                const textarea = doc.querySelector('textarea');
                
                if (select) select.name = `documents[${index}][type]`;
                if (fileInput) fileInput.name = `documents[${index}][file]`;
                if (textarea) textarea.name = `documents[${index}][description]`;
            });
        }, 300);
    }
}

// Animation untuk fade out
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-10px);
        }
    }
`;
document.head.appendChild(style);
</script>
@endsection