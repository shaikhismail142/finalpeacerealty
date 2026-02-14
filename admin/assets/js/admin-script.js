// Global variables
let currentPage = 1;
let itemsPerPage = 10;
let allProperties = [];
let filteredProperties = [];
let deletePropertyId = null;

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    loadProperties();
    
    // Add event listeners for filters
    document.getElementById('filterType')?.addEventListener('change', applyFilters);
    document.getElementById('filterCategory')?.addEventListener('change', applyFilters);
    document.getElementById('filterStatus')?.addEventListener('change', applyFilters);
    document.getElementById('searchInput')?.addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            searchProperties();
        }
    });
});

// Toggle Sidebar
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('active');
}

// Load Properties from Database
async function loadProperties() {
    try {
        showLoading();
        
        const response = await fetch('model/get_properties.php');
        const data = await response.json();
        
        if (data.success) {
            allProperties = data.properties;
            filteredProperties = [...allProperties];
            displayProperties();
        } else {
            showEmptyState();
        }
    } catch (error) {
        console.error('Error loading properties:', error);
        showEmptyState();
    }
}

// Display Properties in Table
function displayProperties() {
    const tableBody = document.getElementById('tableBody');
    const loadingState = document.getElementById('loadingState');
    const emptyState = document.getElementById('emptyState');
    
    loadingState.classList.add('d-none');
    
    if (filteredProperties.length === 0) {
        tableBody.innerHTML = '';
        emptyState.classList.remove('d-none');
        return;
    }
    
    emptyState.classList.add('d-none');
    
    // Pagination
    const start = (currentPage - 1) * itemsPerPage;
    const end = start + itemsPerPage;
    const paginatedData = filteredProperties.slice(start, end);
    
    // Generate table rows
    let html = '';
    paginatedData.forEach(property => {
        html += `
            <tr>
                <td class="sticky-col">
                    <input type="checkbox" class="property-checkbox" value="${property.id}">
                </td>
                <td class="sticky-col-2"><strong>#${property.id}</strong></td>
                <td>${property.property_type || '-'}</td>
                <td>
                    <span class="badge bg-${getTransactionBadge(property.transaction_type)}">
                        ${capitalize(property.transaction_type)}
                    </span>
                </td>
                <td>${property.property_category || '-'}</td>
                <td>${property.locality || '-'}</td>
                <td>${property.city || '-'}</td>
                <td>${property.bedrooms || '-'}</td>
                <td>${property.bathrooms || '-'}</td>
                <td>${property.carpet_area ? property.carpet_area + ' ' + property.carpet_unit : '-'}</td>
                <td><strong>₹ ${formatPrice(property.expected_price)}</strong></td>
                <td>${property.phone || '-'}</td>
                <td>${property.furnishing || '-'}</td>
                <td>${getParking(property)}</td>
                <td>${property.property_floor || '-'}</td>
                <td>
                    <span class="status-badge status-${property.status || 'active'}">
                        ${capitalize(property.status || 'active')}
                    </span>
                </td>
                <td>${formatDate(property.created_at)}</td>
                <td class="sticky-action">
                    <button class="btn-action btn-action-view" onclick="viewProperty(${property.id})" title="View">
                        <i class="bi bi-eye"></i>
                    </button>
                    <button class="btn-action btn-action-edit" onclick="editProperty(${property.id})" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn-action btn-action-delete" onclick="deleteProperty(${property.id})" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    
    tableBody.innerHTML = html;
    updatePagination();
}

// Apply Filters
function applyFilters() {
    const typeFilter = document.getElementById('filterType').value;
    const categoryFilter = document.getElementById('filterCategory').value;
    const statusFilter = document.getElementById('filterStatus').value;
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    
    filteredProperties = allProperties.filter(property => {
        const matchType = !typeFilter || property.transaction_type === typeFilter;
        const matchCategory = !categoryFilter || property.property_category === categoryFilter;
        const matchStatus = !statusFilter || (property.status || 'active') === statusFilter;
        const matchSearch = !searchTerm || 
            (property.property_type?.toLowerCase().includes(searchTerm)) ||
            (property.locality?.toLowerCase().includes(searchTerm)) ||
            (property.city?.toLowerCase().includes(searchTerm)) ||
            (property.id?.toString().includes(searchTerm));
        
        return matchType && matchCategory && matchStatus && matchSearch;
    });
    
    currentPage = 1;
    displayProperties();
}

// Reset Filters
function resetFilters() {
    document.getElementById('filterType').value = '';
    document.getElementById('filterCategory').value = '';
    document.getElementById('filterStatus').value = '';
    document.getElementById('searchInput').value = '';
    
    filteredProperties = [...allProperties];
    currentPage = 1;
    displayProperties();
}

// Search Properties
function searchProperties() {
    applyFilters();
}

// View Property Details
function viewProperty(id) {
    const property = allProperties.find(p => p.id === id);
    if (property) {
        // Redirect to view page or show modal with details
        window.location.href = `view_property.php?id=${id}`;
    }
}

// Edit Property
function editProperty(id) {
    const property = allProperties.find(p => p.id === id);
    if (property) {
        // Populate edit modal
        document.getElementById('edit_id').value = property.id;
        document.getElementById('edit_property_type').value = property.property_type || '';
        document.getElementById('edit_transaction_type').value = property.transaction_type || '';
        document.getElementById('edit_city').value = property.city || '';
        document.getElementById('edit_locality').value = property.locality || '';
        document.getElementById('edit_bedrooms').value = property.bedrooms || '';
        document.getElementById('edit_bathrooms').value = property.bathrooms || '';
        document.getElementById('edit_carpet_area').value = property.carpet_area || '';
        document.getElementById('edit_expected_price').value = property.expected_price || '';
        document.getElementById('edit_phone').value = property.phone || '';
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('editModal'));
        modal.show();
    }
}

// Save Edit
async function saveEdit() {
    const formData = new FormData(document.getElementById('editForm'));
    
    try {
        const response = await fetch('model/update_property.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Close modal
            bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
            
            // Show success message
            showAlert('Property updated successfully!', 'success');
            
            // Reload properties
            loadProperties();
        } else {
            showAlert('Error updating property: ' + result.message, 'danger');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('Error updating property', 'danger');
    }
}

// Delete Property
function deleteProperty(id) {
    deletePropertyId = id;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Confirm Delete
async function confirmDelete() {
    if (!deletePropertyId) return;
    
    try {
        const response = await fetch('model/delete_property.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: deletePropertyId })
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Close modal
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
            
            // Show success message
            showAlert('Property deleted successfully!', 'success');
            
            // Reload properties
            loadProperties();
        } else {
            showAlert('Error deleting property: ' + result.message, 'danger');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('Error deleting property', 'danger');
    }
    
    deletePropertyId = null;
}

// Delete Selected Properties
async function deleteSelected() {
    const checkboxes = document.querySelectorAll('.property-checkbox:checked');
    
    if (checkboxes.length === 0) {
        showAlert('Please select properties to delete', 'warning');
        return;
    }
    
    if (!confirm(`Are you sure you want to delete ${checkboxes.length} properties?`)) {
        return;
    }
    
    const ids = Array.from(checkboxes).map(cb => cb.value);
    
    try {
        const response = await fetch('model/delete_multiple.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ ids: ids })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert(`${ids.length} properties deleted successfully!`, 'success');
            loadProperties();
        } else {
            showAlert('Error deleting properties: ' + result.message, 'danger');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('Error deleting properties', 'danger');
    }
}

// Toggle Select All
function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.property-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}

// Pagination
function updatePagination() {
    const totalPages = Math.ceil(filteredProperties.length / itemsPerPage);
    const paginationEl = document.getElementById('pagination');
    
    // Update showing text
    const start = (currentPage - 1) * itemsPerPage + 1;
    const end = Math.min(currentPage * itemsPerPage, filteredProperties.length);
    document.getElementById('showingStart').textContent = start;
    document.getElementById('showingEnd').textContent = end;
    document.getElementById('totalRecords').textContent = filteredProperties.length;
    
    // Generate pagination
    let html = '';
    
    // Previous button
    html += `
        <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="changePage(${currentPage - 1}); return false;">
                <i class="bi bi-chevron-left"></i>
            </a>
        </li>
    `;
    
    // Page numbers
    for (let i = 1; i <= totalPages; i++) {
        if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
            html += `
                <li class="page-item ${i === currentPage ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="changePage(${i}); return false;">${i}</a>
                </li>
            `;
        } else if (i === currentPage - 3 || i === currentPage + 3) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
    }
    
    // Next button
    html += `
        <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="changePage(${currentPage + 1}); return false;">
                <i class="bi bi-chevron-right"></i>
            </a>
        </li>
    `;
    
    paginationEl.innerHTML = html;
}

function changePage(page) {
    const totalPages = Math.ceil(filteredProperties.length / itemsPerPage);
    
    if (page < 1 || page > totalPages) return;
    
    currentPage = page;
    displayProperties();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Export Table
function exportTable(format) {
    if (format === 'excel') {
        // Simple CSV export
        let csv = 'ID,Type,Transaction,Category,Location,City,Bedrooms,Bathrooms,Area,Price,Phone,Status,Date\n';
        
        filteredProperties.forEach(property => {
            csv += `${property.id},${property.property_type},${property.transaction_type},${property.property_category},${property.locality},${property.city},${property.bedrooms},${property.bathrooms},${property.carpet_area},${property.expected_price},${property.phone},${property.status},${property.created_at}\n`;
        });
        
        const blob = new Blob([csv], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'properties_export.csv';
        a.click();
        window.URL.revokeObjectURL(url);
    }
}

// Print Table
function printTable() {
    window.print();
}

// Helper Functions
function showLoading() {
    document.getElementById('loadingState')?.classList.remove('d-none');
    document.getElementById('emptyState')?.classList.add('d-none');
}

function showEmptyState() {
    document.getElementById('loadingState')?.classList.add('d-none');
    document.getElementById('emptyState')?.classList.remove('d-none');
}

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

function formatPrice(price) {
    if (!price) return '0';
    return parseFloat(price).toLocaleString('en-IN');
}

function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-IN', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
    });
}

function capitalize(str) {
    if (!str) return '';
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function getTransactionBadge(type) {
    const badges = {
        'sell': 'primary',
        'rent': 'success',
        'pg': 'info'
    };
    return badges[type] || 'secondary';
}

function getParking(property) {
    const covered = parseInt(property.covered_parking) || 0;
    const open = parseInt(property.open_parking) || 0;
    
    if (covered === 0 && open === 0) return '-';
    
    return `C: ${covered} / O: ${open}`;
}