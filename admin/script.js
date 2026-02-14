// Simple step navigation function
function showStep(stepNumber) {
    // Hide all step sections
    const allSteps = document.querySelectorAll('.step-section');
    allSteps.forEach(step => {
        step.classList.remove('active');
    });
    
    // Show the requested step
    const targetStep = document.getElementById('step' + stepNumber);
    if (targetStep) {
        targetStep.classList.add('active');
        
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

// Initialize - show step 1 on page load
document.addEventListener('DOMContentLoaded', function() {
    showStep(1);
    
    // Initialize image upload handlers
    initializeImageUpload();
    initializeVideoUpload();

    // Bedrooms/Bathrooms should not block Commercial/LandPlot submissions.
    initializeRoomRequirementToggle();
});

function initializeRoomRequirementToggle() {
    const radios = document.querySelectorAll('input[name="property_category"]');
    if (!radios.length) return;

    function apply() {
        const selected = document.querySelector('input[name="property_category"]:checked');
        const category = selected ? selected.value : '';
        const requireRooms = category === 'Residential';

        document.querySelectorAll('input[name="bedrooms"]').forEach(el => {
            el.required = requireRooms;
        });
        document.querySelectorAll('input[name="bathrooms"]').forEach(el => {
            el.required = requireRooms;
        });
    }

    radios.forEach(r => r.addEventListener('change', apply));
    apply();
}

// ========== IMAGE UPLOAD FUNCTIONALITY ==========

let selectedImages = [];
const MAX_IMAGES = 7;

function initializeImageUpload() {
    const uploadContainer = document.getElementById('imageUploadContainer');
    const fileInput = document.getElementById('propertyImages');
    
    if (!uploadContainer || !fileInput) return;
    
    // Click to upload
    uploadContainer.addEventListener('click', function() {
        fileInput.click();
    });
    
    // File input change
    fileInput.addEventListener('change', function(e) {
        handleImageFiles(e.target.files);
    });
    
    // Drag and drop
    uploadContainer.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadContainer.classList.add('dragover');
    });
    
    uploadContainer.addEventListener('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadContainer.classList.remove('dragover');
    });
    
    uploadContainer.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadContainer.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        handleImageFiles(files);
    });
}

function handleImageFiles(files) {
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    const maxSize = 10 * 1024 * 1024; // 10MB
    
    Array.from(files).forEach(file => {
        // Check if we've reached the max limit
        if (selectedImages.length >= MAX_IMAGES) {
            alert(`Maximum ${MAX_IMAGES} images allowed!`);
            return;
        }
        
        // Validate file type
        if (!allowedTypes.includes(file.type)) {
            alert(`File ${file.name} is not a valid image format. Only JPG, PNG, GIF, and WEBP are allowed.`);
            return;
        }
        
        // Validate file size
        if (file.size > maxSize) {
            alert(`File ${file.name} is too large. Maximum size is 10MB.`);
            return;
        }
        
        // Add to selected images
        selectedImages.push(file);
    });

    // Keep the real <input type="file"> in sync so dropped/previewed files are
    // actually submitted with the form.
    syncImageInputFiles();
    
    // Update preview
    updateImagePreview();
    updateImageCounter();
}

function syncImageInputFiles() {
    const imageInput = document.getElementById('propertyImages');
    if (!imageInput) return;

    const dt = new DataTransfer();
    selectedImages.forEach(f => dt.items.add(f));
    imageInput.files = dt.files;
}

function updateImagePreview() {
    const previewGrid = document.getElementById('imagePreviewGrid');
    if (!previewGrid) return;
    
    previewGrid.innerHTML = '';
    
    selectedImages.forEach((file, index) => {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const previewItem = document.createElement('div');
            previewItem.className = 'image-preview-item';
            
            previewItem.innerHTML = `
                <img src="${e.target.result}" alt="Preview ${index + 1}">
                <button type="button" class="remove-image" onclick="removeImage(${index})">
                    <i class="bi bi-x"></i>
                </button>
                <div class="image-name">${file.name}</div>
            `;
            
            previewGrid.appendChild(previewItem);
        };
        
        reader.readAsDataURL(file);
    });
}

function removeImage(index) {
    selectedImages.splice(index, 1);
    syncImageInputFiles();
    updateImagePreview();
    updateImageCounter();
}

function updateImageCounter() {
    const counter = document.getElementById('imageCounter');
    if (counter) {
        counter.textContent = `${selectedImages.length} / ${MAX_IMAGES} images selected`;
        
        if (selectedImages.length === 0) {
            counter.style.display = 'none';
        } else {
            counter.style.display = 'inline-block';
        }
    }
}

// ========== VIDEO UPLOAD FUNCTIONALITY ==========

let selectedVideo = null;

function initializeVideoUpload() {
    const uploadContainer = document.getElementById('videoUploadContainer');
    const fileInput = document.getElementById('propertyVideo');
    
    if (!uploadContainer || !fileInput) return;
    
    // Click to upload
    uploadContainer.addEventListener('click', function() {
        fileInput.click();
    });
    
    // File input change
    fileInput.addEventListener('change', function(e) {
        handleVideoFile(e.target.files[0]);
    });
    
    // Drag and drop
    uploadContainer.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadContainer.classList.add('dragover');
    });
    
    uploadContainer.addEventListener('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadContainer.classList.remove('dragover');
    });
    
    uploadContainer.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        uploadContainer.classList.remove('dragover');
        
        const file = e.dataTransfer.files[0];
        handleVideoFile(file);
    });
}

function handleVideoFile(file) {
    if (!file) return;
    
    const maxSize = 80 * 1024 * 1024; // 80MB

    // Validate by extension (file.type is not reliable across browsers).
    const name = (file.name || '').toLowerCase();
    const ext = name.includes('.') ? name.split('.').pop() : '';
    const allowedExt = ['mp4', 'mov', 'avi', 'wmv', 'webm', 'flv', 'mkv'];

    if (!allowedExt.includes(ext)) {
        // Fallback: if the browser reports a generic video type, allow it.
        if (!(file.type && file.type.startsWith('video/'))) {
            alert('Invalid video format. Allowed: MP4, MOV, AVI, WMV, WEBM, FLV, MKV.');
            return;
        }
    }
    
    // Validate file size
    if (file.size > maxSize) {
        alert('Video file is too large. Maximum size is 80MB.');
        return;
    }
    
    selectedVideo = file;

    // If the user used drag & drop, the browser doesn't automatically populate
    // the file input. Sync it so PHP receives $_FILES['property_video'].
    const videoInput = document.getElementById('propertyVideo');
    if (videoInput) {
        const dt = new DataTransfer();
        dt.items.add(file);
        videoInput.files = dt.files;
    }

    updateVideoPreview();
}

function updateVideoPreview() {
    const uploadContainer = document.getElementById('videoUploadContainer');
    const previewContainer = document.getElementById('videoPreviewContainer');
    
    if (!uploadContainer || !previewContainer) return;
    
    if (selectedVideo) {
        uploadContainer.style.display = 'none';
        
        const reader = new FileReader();
        reader.onload = function(e) {
            previewContainer.innerHTML = `
                <video controls>
                    <source src="${e.target.result}" type="${selectedVideo.type}">
                    Your browser does not support the video tag.
                </video>
                <button type="button" class="remove-video" onclick="removeVideo()">
                    <i class="bi bi-x"></i>
                </button>
            `;
            previewContainer.style.display = 'block';
        };
        reader.readAsDataURL(selectedVideo);
    } else {
        uploadContainer.style.display = 'block';
        previewContainer.style.display = 'none';
        previewContainer.innerHTML = '';
    }
}

function removeVideo() {
    selectedVideo = null;
    const fileInput = document.getElementById('propertyVideo');
    if (fileInput) {
        fileInput.value = '';
    }
    updateVideoPreview();
}

// ========== FORM SUBMISSION ==========

// Attach files to form before submission
/*document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('propertyForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Prepare images for upload
            const dataTransfer = new DataTransfer();
            selectedImages.forEach(file => {
                dataTransfer.items.add(file);
            });
            
            const imageInput = document.getElementById('propertyImages');
            if (imageInput) {
                imageInput.files = dataTransfer.files;
            }
            
            // Video is already handled by the input
            // No need to do anything special
        });
    }
});*/

// ========== FORM SUBMISSION ==========

// ========== FORM SUBMISSION ==========
/*
// Attach files to form before submission
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('propertyForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            
            console.log('=== FORM SUBMISSION DEBUG ===');
            console.log('Selected Video Object:', selectedVideo);
            console.log('Selected Images Array:', selectedImages);
            
            // ✅ FIX: Attach video to file input
            if (selectedVideo) {
                const videoInput = document.getElementById('propertyVideo');
                console.log('Video Input Element:', videoInput);
                
                if (videoInput) {
                    const videoDataTransfer = new DataTransfer();
                    videoDataTransfer.items.add(selectedVideo);
                    videoInput.files = videoDataTransfer.files;
                    
                    console.log('Video attached to input. Files count:', videoInput.files.length);
                    console.log('Video file name:', videoInput.files[0]?.name);
                }
            } else {
                console.log('⚠️ No video selected!');
            }
            
            // Prepare images for upload
            const dataTransfer = new DataTransfer();
            selectedImages.forEach(file => {
                dataTransfer.items.add(file);
            });
            
            const imageInput = document.getElementById('propertyImages');
            if (imageInput) {
                imageInput.files = dataTransfer.files;
                console.log('Images attached. Files count:', imageInput.files.length);
            }
            
            console.log('=== END DEBUG ===');
        });
    }
});*/

// ========== SIMPLE VIDEO FILENAME DISPLAY (OPTIONAL) ==========
document.addEventListener('DOMContentLoaded', function() {
    const videoInput = document.getElementById('propertyVideo');
    const fileNameDiv = document.getElementById('videoFileName');
    const fileNameText = document.getElementById('videoFileNameText');
    
    if (videoInput) {
        videoInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const file = this.files[0];
                const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
                
                if (fileNameDiv && fileNameText) {
                    fileNameText.textContent = `${file.name} (${fileSizeMB} MB)`;
                    fileNameDiv.style.display = 'block';
                }
            }
        });
    }
});

function clearVideo() {
    const videoInput = document.getElementById('propertyVideo');
    const fileNameDiv = document.getElementById('videoFileName');
    
    if (videoInput) videoInput.value = '';
    if (fileNameDiv) fileNameDiv.style.display = 'none';
}
