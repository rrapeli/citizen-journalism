import './app';
import Chart from 'chart.js/auto';

// Admin-specific JavaScript utilities
window.adminUtils = {
    // Bulk action handler with improved error handling
    handleBulkAction: function(action, selectedIds, notes = '') {
        if (!selectedIds || selectedIds.length === 0) {
            this.showNotification('Pilih minimal satu item untuk diproses', 'warning');
            return Promise.reject('No items selected');
        }

        // Show loading state
        this.showLoadingState(true);

        return citizenJournalism.ajax('/admin/berita/bulk-action', {
            method: 'POST',
            body: JSON.stringify({
                action: action,
                submissions: selectedIds,
                bulk_notes: notes,
                _token: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            }),
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        }).then(response => {
            this.showLoadingState(false);
            this.showNotification(`${selectedIds.length} item berhasil diproses`, 'success');
            // Refresh the page or update the table
            setTimeout(() => window.location.reload(), 1000);
            return response;
        }).catch(error => {
            this.showLoadingState(false);
            this.showNotification('Terjadi kesalahan saat memproses data', 'error');
            console.error('Bulk action error:', error);
            throw error;
        });
    },

    // Quick approval with validation
    quickApprove: function(id, points = 100) {
        if (!id) {
            this.showNotification('ID submission tidak valid', 'error');
            return Promise.reject('Invalid ID');
        }

        this.showLoadingState(true);
        
        return citizenJournalism.ajax(`/admin/berita/${id}/approve`, {
            method: 'POST',
            body: JSON.stringify({
                points: Math.max(0, Math.min(1000, points)), // Validate points range
                admin_notes: 'Quick approval',
                _token: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            }),
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        }).then(response => {
            this.showLoadingState(false);
            this.showNotification('Laporan berhasil disetujui', 'success');
            this.updateSubmissionStatus(id, 'approved');
            return response;
        }).catch(error => {
            this.showLoadingState(false);
            this.showNotification('Gagal menyetujui laporan', 'error');
            console.error('Quick approve error:', error);
            throw error;
        });
    },

    // Quick publish with confirmation
    quickPublish: function(id) {
        if (!id) {
            this.showNotification('ID submission tidak valid', 'error');
            return Promise.reject('Invalid ID');
        }

        if (!confirm('Apakah Anda yakin ingin mempublikasikan berita ini?')) {
            return Promise.reject('User cancelled');
        }

        this.showLoadingState(true);

        return citizenJournalism.ajax(`/admin/berita/${id}/publish`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                _token: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            })
        }).then(response => {
            this.showLoadingState(false);
            this.showNotification('Berita berhasil dipublikasikan', 'success');
            this.updateSubmissionStatus(id, 'published');
            return response;
        }).catch(error => {
            this.showLoadingState(false);
            this.showNotification('Gagal mempublikasikan berita', 'error');
            console.error('Quick publish error:', error);
            throw error;
        });
    },

    // Quick reject with reason
    quickReject: function(id, reason = '') {
        if (!id) {
            this.showNotification('ID submission tidak valid', 'error');
            return Promise.reject('Invalid ID');
        }

        const rejectReason = reason || prompt('Alasan penolakan (opsional):');
        if (rejectReason === null) return Promise.reject('User cancelled');

        this.showLoadingState(true);

        return citizenJournalism.ajax(`/admin/berita/${id}/reject`, {
            method: 'POST',
            body: JSON.stringify({
                admin_notes: rejectReason,
                _token: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            }),
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        }).then(response => {
            this.showLoadingState(false);
            this.showNotification('Laporan ditolak', 'success');
            this.updateSubmissionStatus(id, 'rejected');
            return response;
        }).catch(error => {
            this.showLoadingState(false);
            this.showNotification('Gagal menolak laporan', 'error');
            console.error('Quick reject error:', error);
            throw error;
        });
    },

    // Initialize enhanced charts
    initCharts: function() {
        // Submission trends chart
        this.initSubmissionTrendsChart();
        
        // Category distribution chart
        this.initCategoryDistributionChart();
        
        // Performance metrics chart
        this.initPerformanceChart();
    },

    // Submission trends chart
    initSubmissionTrendsChart: function() {
        const submissionChart = document.getElementById('submissionChart');
        if (!submissionChart) return;

        const ctx = submissionChart.getContext('2d');
        const chartData = window.chartData?.submissionTrends || {};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels || [],
                datasets: [
                    {
                        label: 'Laporan Masuk',
                        data: chartData.submissions || [],
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#3B82F6',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                    },
                    {
                        label: 'Dipublikasikan',
                        data: chartData.published || [],
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 2,
                        fill: false,
                        tension: 0.4,
                        pointBackgroundColor: '#10B981',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end'
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#FFFFFF',
                        bodyColor: '#FFFFFF',
                        cornerRadius: 8,
                        displayColors: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            color: '#6B7280'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6B7280'
                        }
                    }
                }
            }
        });
    },

    // Category distribution chart
    initCategoryDistributionChart: function() {
        const categoryChart = document.getElementById('categoryChart');
        if (!categoryChart) return;

        const ctx = categoryChart.getContext('2d');
        const chartData = window.chartData?.categoryDistribution || {};

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: chartData.labels || [],
                datasets: [{
                    data: chartData.data || [],
                    backgroundColor: [
                        '#3B82F6', '#10B981', '#F59E0B', '#EF4444', 
                        '#8B5CF6', '#EC4899', '#6B7280', '#14B8A6'
                    ],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#FFFFFF',
                        bodyColor: '#FFFFFF',
                        cornerRadius: 8
                    }
                }
            }
        });
    },

    // Performance metrics chart
    initPerformanceChart: function() {
        const performanceChart = document.getElementById('performanceChart');
        if (!performanceChart) return;

        const ctx = performanceChart.getContext('2d');
        const chartData = window.chartData?.performance || {};

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.labels || [],
                datasets: [{
                    label: 'Response Time (jam)',
                    data: chartData.responseTimes || [],
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: '#3B82F6',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            color: '#6B7280'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6B7280'
                        }
                    }
                }
            }
        });
    },

    // Update submission status in UI
    updateSubmissionStatus: function(id, status) {
        const statusElement = document.querySelector(`[data-submission-id="${id}"] .status-badge`);
        if (!statusElement) return;

        // Remove old status classes
        statusElement.classList.remove('status-pending', 'status-approved', 'status-published', 'status-rejected');
        
        // Add new status class and text
        const statusConfig = {
            pending: { class: 'status-pending', text: 'Menunggu' },
            approved: { class: 'status-approved', text: 'Disetujui' },
            published: { class: 'status-published', text: 'Dipublikasi' },
            rejected: { class: 'status-rejected', text: 'Ditolak' }
        };

        if (statusConfig[status]) {
            statusElement.classList.add(statusConfig[status].class);
            statusElement.textContent = statusConfig[status].text;
        }
    },

    // Show notification
    showNotification: function(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transform transition-transform duration-300 translate-x-full`;
        
        // Set notification type styles
        const typeStyles = {
            success: 'bg-green-500 text-white',
            error: 'bg-red-500 text-white',
            warning: 'bg-yellow-500 text-black',
            info: 'bg-blue-500 text-white'
        };

        notification.className += ` ${typeStyles[type] || typeStyles.info}`;
        notification.innerHTML = `
            <div class="flex items-center">
                <span class="mr-2">${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-2 opacity-70 hover:opacity-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;

        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);

        // Auto remove after 5 seconds
        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    },

    // Show/hide loading state
    showLoadingState: function(show) {
        const existingOverlay = document.getElementById('admin-loading-overlay');
        
        if (show && !existingOverlay) {
            const overlay = document.createElement('div');
            overlay.id = 'admin-loading-overlay';
            overlay.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            overlay.innerHTML = `
                <div class="bg-white rounded-lg p-6 flex items-center">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mr-4"></div>
                    <span class="text-gray-700">Memproses...</span>
                </div>
            `;
            document.body.appendChild(overlay);
        } else if (!show && existingOverlay) {
            existingOverlay.remove();
        }
    },

    // Get selected submission IDs
    getSelectedSubmissions: function() {
        const checkboxes = document.querySelectorAll('.submission-checkbox:checked');
        return Array.from(checkboxes).map(cb => cb.value);
    },

    // Initialize bulk actions
    initBulkActions: function() {
        const bulkActionButton = document.getElementById('bulk-action-btn');
        const bulkActionSelect = document.getElementById('bulk-action-select');

        if (bulkActionButton && bulkActionSelect) {
            bulkActionButton.addEventListener('click', () => {
                const action = bulkActionSelect.value;
                const selectedIds = this.getSelectedSubmissions();
                
                if (!action) {
                    this.showNotification('Pilih aksi yang akan dilakukan', 'warning');
                    return;
                }

                if (selectedIds.length === 0) {
                    this.showNotification('Pilih minimal satu item', 'warning');
                    return;
                }

                // Show confirmation dialog for destructive actions
                if (['delete', 'reject'].includes(action)) {
                    const confirmMessage = action === 'delete' 
                        ? 'Hapus item yang dipilih secara permanen?'
                        : 'Tolak item yang dipilih?';
                    
                    if (!confirm(confirmMessage)) return;
                }

                this.handleBulkAction(action, selectedIds);
            });
        }
    },

    // Initialize filters
    initFilters: function() {
        const filterForm = document.getElementById('filter-form');
        if (!filterForm) return;

        // Auto-submit form when filters change
        const filterInputs = filterForm.querySelectorAll('select, input[type="date"]');
        filterInputs.forEach(input => {
            input.addEventListener('change', () => {
                filterForm.submit();
            });
        });

        // Clear filters button
        const clearFiltersBtn = document.getElementById('clear-filters');
        if (clearFiltersBtn) {
            clearFiltersBtn.addEventListener('click', (e) => {
                e.preventDefault();
                filterInputs.forEach(input => {
                    input.value = '';
                });
                filterForm.submit();
            });
        }
    },

    // Initialize search functionality
    initSearch: function() {
        const searchInput = document.getElementById('search-input');
        if (!searchInput) return;

        let searchTimeout;
        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const form = searchInput.closest('form');
                if (form) form.submit();
            }, 500); // Debounce search
        });
    }
};

// Initialize admin features when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize charts
    adminUtils.initCharts();

    // Initialize select all functionality
    const selectAllCheckbox = document.getElementById('select-all');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.submission-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            
            // Update bulk action button state
            const selectedCount = adminUtils.getSelectedSubmissions().length;
            const bulkActionContainer = document.getElementById('bulk-actions');
            if (bulkActionContainer) {
                bulkActionContainer.style.display = selectedCount > 0 ? 'block' : 'none';
            }
        });
    }

    // Individual checkbox listeners
    document.querySelectorAll('.submission-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const selectedCount = adminUtils.getSelectedSubmissions().length;
            const totalCheckboxes = document.querySelectorAll('.submission-checkbox').length;
            
            // Update select all checkbox state
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = selectedCount === totalCheckboxes;
                selectAllCheckbox.indeterminate = selectedCount > 0 && selectedCount < totalCheckboxes;
            }
            
            // Show/hide bulk actions
            const bulkActionContainer = document.getElementById('bulk-actions');
            if (bulkActionContainer) {
                bulkActionContainer.style.display = selectedCount > 0 ? 'block' : 'none';
            }
        });
    });

    // Initialize other admin features
    adminUtils.initBulkActions();
    adminUtils.initFilters();
    adminUtils.initSearch();

    // Quick action buttons
    document.querySelectorAll('.quick-approve-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const submissionId = btn.dataset.submissionId;
            const points = btn.dataset.points || 100;
            adminUtils.quickApprove(submissionId, parseInt(points));
        });
    });

    document.querySelectorAll('.quick-publish-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const submissionId = btn.dataset.submissionId;
            adminUtils.quickPublish(submissionId);
        });
    });

    document.querySelectorAll('.quick-reject-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const submissionId = btn.dataset.submissionId;
            adminUtils.quickReject(submissionId);
        });
    });
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl+A to select all (when focused on table)
    if (e.ctrlKey && e.key === 'a' && e.target.closest('table')) {
        e.preventDefault();
        const selectAllCheckbox = document.getElementById('select-all');
        if (selectAllCheckbox) {
            selectAllCheckbox.checked = true;
            selectAllCheckbox.dispatchEvent(new Event('change'));
        }
    }
    
    // Escape to clear selection
    if (e.key === 'Escape') {
        const selectAllCheckbox = document.getElementById('select-all');
        if (selectAllCheckbox && selectAllCheckbox.checked) {
            selectAllCheckbox.checked = false;
            selectAllCheckbox.dispatchEvent(new Event('change'));
        }
    }
});

// Export for global use
window.Chart = Chart;