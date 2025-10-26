{{-- Composant Upload Multi-Images --}}
@props([
    'name' => 'images',
    'maxImages' => 5,
    'maxSize' => 5, // MB
    'existingImages' => [],
    'required' => false
])

<div class="image-upload-container" x-data="imageUploader({{ $maxImages }})">
    <div class="upload-header">
        <label class="form-label">
            <i class="fa-solid fa-images"></i>
            Images de la publication
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
        <span class="upload-info">
            Maximum {{ $maxImages }} images • {{ $maxSize }} MB par image • JPG, PNG, WebP
        </span>
    </div>

    {{-- Zone de dépôt --}}
    <div 
        class="dropzone"
        @dragover.prevent="isDragging = true"
        @dragleave.prevent="isDragging = false"
        @drop.prevent="handleDrop($event)"
        :class="{ 'dragging': isDragging }"
    >
        <input 
            type="file" 
            name="{{ $name }}[]" 
            id="{{ $name }}"
            multiple 
            accept="image/jpeg,image/jpg,image/png,image/webp"
            @change="handleFileSelect($event)"
            class="file-input"
            hidden
        >
        
        <div class="dropzone-content">
            <i class="fa-solid fa-cloud-arrow-up"></i>
            <p class="dropzone-text">
                Glissez vos images ici ou 
                <label for="{{ $name }}" class="browse-link">parcourez</label>
            </p>
            <span class="dropzone-hint" x-text="`${images.length} / ${maxImages} images`"></span>
        </div>
    </div>

    {{-- Prévisualisation des images --}}
    <div class="preview-grid" x-show="images.length > 0">
        <template x-for="(image, index) in images" :key="index">
            <div class="preview-item">
                <img :src="image.url" :alt="`Image ${index + 1}`" class="preview-image">
                
                {{-- Bouton supprimer --}}
                <button 
                    type="button" 
                    @click="removeImage(index)"
                    class="remove-btn"
                    title="Supprimer cette image"
                >
                    <i class="fa-solid fa-times"></i>
                </button>

                {{-- Badge numéro --}}
                <span class="image-number" x-text="index + 1"></span>

                {{-- Barre de progression (si upload) --}}
                <div class="progress-bar" x-show="image.uploading">
                    <div class="progress-fill" :style="`width: ${image.progress}%`"></div>
                </div>
            </div>
        </template>
    </div>

    {{-- Erreurs --}}
    @error($name)
        <div class="error-message">
            <i class="fa-solid fa-exclamation-circle"></i>
            {{ $message }}
        </div>
    @enderror
    @error($name . '.*')
        <div class="error-message">
            <i class="fa-solid fa-exclamation-circle"></i>
            {{ $message }}
        </div>
    @enderror
</div>

<style>
.image-upload-container {
    margin-bottom: 1.5rem;
}

.upload-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
}

.form-label {
    font-weight: 600;
    color: #1f2937;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.upload-info {
    font-size: 0.8rem;
    color: #6b7280;
}

.dropzone {
    border: 2px dashed #d1d5db;
    border-radius: 12px;
    padding: 2.5rem;
    text-align: center;
    background: #f9fafb;
    transition: all 0.3s;
    cursor: pointer;
}

.dropzone:hover {
    border-color: #3b82f6;
    background: #eff6ff;
}

.dropzone.dragging {
    border-color: #3b82f6;
    background: #dbeafe;
    transform: scale(1.02);
}

.dropzone-content i {
    font-size: 3rem;
    color: #9ca3af;
    margin-bottom: 1rem;
    display: block;
}

.dropzone-text {
    color: #4b5563;
    font-size: 1rem;
    margin-bottom: 0.5rem;
}

.browse-link {
    color: #3b82f6;
    font-weight: 600;
    cursor: pointer;
    text-decoration: underline;
}

.browse-link:hover {
    color: #2563eb;
}

.dropzone-hint {
    font-size: 0.85rem;
    color: #6b7280;
}

/* Preview Grid */
.preview-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 1rem;
    margin-top: 1.5rem;
}

.preview-item {
    position: relative;
    aspect-ratio: 1;
    border-radius: 8px;
    overflow: hidden;
    border: 2px solid #e5e7eb;
    background: #f3f4f6;
}

.preview-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.remove-btn {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(239, 68, 68, 0.9);
    color: white;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
    font-size: 0.9rem;
}

.remove-btn:hover {
    background: #dc2626;
    transform: scale(1.1);
}

.image-number {
    position: absolute;
    bottom: 0.5rem;
    left: 0.5rem;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 600;
}

.progress-bar {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: rgba(0, 0, 0, 0.2);
}

.progress-fill {
    height: 100%;
    background: #3b82f6;
    transition: width 0.3s;
}

.error-message {
    margin-top: 0.5rem;
    padding: 0.75rem;
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 6px;
    color: #dc2626;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
</style>

<script>
function imageUploader(maxImages) {
    return {
        images: [],
        maxImages: maxImages,
        isDragging: false,

        handleFileSelect(event) {
            const files = Array.from(event.target.files);
            this.addImages(files);
        },

        handleDrop(event) {
            this.isDragging = false;
            const files = Array.from(event.dataTransfer.files);
            this.addImages(files);
        },

        addImages(files) {
            // Filter only images
            const imageFiles = files.filter(file => file.type.startsWith('image/'));
            
            // Check max images limit
            const remaining = this.maxImages - this.images.length;
            const filesToAdd = imageFiles.slice(0, remaining);

            if (filesToAdd.length < imageFiles.length) {
                alert(`Vous ne pouvez ajouter que ${remaining} image(s) de plus.`);
            }

            // Add images to preview
            filesToAdd.forEach(file => {
                // Check file size (5MB = 5 * 1024 * 1024 bytes)
                if (file.size > 5 * 1024 * 1024) {
                    alert(`L'image "${file.name}" dépasse 5 MB et ne peut pas être ajoutée.`);
                    return;
                }

                const reader = new FileReader();
                reader.onload = (e) => {
                    this.images.push({
                        file: file,
                        url: e.target.result,
                        uploading: false,
                        progress: 0
                    });
                };
                reader.readAsDataURL(file);
            });
        },

        removeImage(index) {
            this.images.splice(index, 1);
        }
    }
}
</script>
