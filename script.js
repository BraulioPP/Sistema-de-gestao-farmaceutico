// Global variables

let chart = null;

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    initializeSidebar();
    initializeTooltips();
    initializeForms();
    initializeQrPreview();
});

// Sidebar toggle
function initializeSidebar() {
    const sidebarToggle = document.getElementById('sidebarCollapse');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('content').classList.toggle('active');
        });
    }
}

// Initialize Bootstrap tooltips
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Initialize forms validation
function initializeForms() {
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
}

// Generic CRUD Functions
function openModal(modalId, action, id = null) {
    const modal = new bootstrap.Modal(document.getElementById(modalId));
    
    if (action === 'edit' && id) {
        loadDataToForm(modalId, id);
    } else if (action === 'create') {
        clearForm(modalId);
    }
    
    modal.show();
}

function closeModal(modalId) {
    const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
    if (modal) {
        modal.hide();
    }
}

function clearForm(modalId) {
    const form = document.querySelector(`#${modalId} form`);
    if (form) {
        form.reset();
        form.classList.remove('was-validated');
    }
    if (typeof updateQrPreview === 'function') {
        updateQrPreview();
    }
}

function initializeQrPreview() {
    const nameInput = document.getElementById('med_nome');
    if (nameInput) {
        nameInput.addEventListener('input', updateQrPreview);
    }
}

function generateQrImage(value) {
    return `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(value)}`;
}

function updateQrPreview() {
    const nameInput = document.getElementById('med_nome');
    const hiddenInput = document.getElementById('med_codigo_barras');
    const preview = document.getElementById('qrPreview');
    const placeholder = document.getElementById('qrPreviewPlaceholder');
    if (!nameInput || !hiddenInput || !preview || !placeholder) {
        return;
    }

    const nome = nameInput.value.trim();
    if (nome) {
        const codeValue = `QR:${nome}`;
        hiddenInput.value = codeValue;
        preview.style.display = 'none';
        placeholder.textContent = 'Gerando QR Code...';

        preview.onload = function() {
            preview.style.display = 'block';
            placeholder.textContent = 'QR Code gerado automaticamente a partir do nome.';
        };

        preview.onerror = function() {
            preview.style.display = 'none';
            placeholder.textContent = 'Não foi possível carregar o QR Code. Tente novamente.';
        };

        preview.src = generateQrImage(codeValue);
    } else {
        hiddenInput.value = '';
        preview.onload = null;
        preview.onerror = null;
        preview.src = '';
        preview.style.display = 'none';
        placeholder.textContent = 'Digite o nome para gerar o QR Code automaticamente.';
    }
}

// AJAX Functions
function submitForm(formId, url, successMessage) {
    const form = document.getElementById(formId);
    if (formId === 'medicamentoForm' && typeof updateQrPreview === 'function') {
        updateQrPreview();
    }
    const formData = new FormData(form);
    
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Sucesso!',
                text: successMessage,
                confirmButtonColor: '#667eea'
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Erro!',
                text: data.message || 'Ocorreu um erro ao processar sua solicitação.',
                confirmButtonColor: '#667eea'
            });
        }
    })
    .catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Erro!',
            text: 'Erro ao conectar com o servidor.',
            confirmButtonColor: '#667eea'
        });
    });
}

function deleteItem(url, itemName) {
    Swal.fire({
        title: 'Tem certeza?',
        text: `Você realmente deseja excluir ${itemName}? Esta ação não pode ser desfeita.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sim, excluir!',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(url, {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire(
                        'Excluído!',
                        'Item excluído com sucesso.',
                        'success'
                    ).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire(
                        'Erro!',
                        data.message || 'Erro ao excluir item.',
                        'error'
                    );
                }
            });
        }
    });
}

// Dashboard Chart
function initializeDashboardChart(data) {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    if (chart) {
        chart.destroy();
    }
    
    chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [{
                label: 'Vendas (KZ)',
                data: data.values,
                backgroundColor: 'rgba(30, 125, 69, 0.1)',
                borderColor: '#1e7d45',
                borderWidth: 3,
                pointBackgroundColor: '#28a745',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: '#1e7d45',
                pointRadius: 6,
                pointHoverRadius: 8,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        color: '#333',
                        font: {
                            size: 14,
                            weight: 'bold'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(30, 125, 69, 0.9)',
                    padding: 12,
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 },
                    callbacks: {
                        label: function(context) {
                            return `Vendas: KZ ${context.raw.toFixed(2).replace('.', ',')}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#666',
                        callback: function(value) {
                            return 'KZ ' + value.toFixed(0);
                        }
                    },
                    grid: {
                        color: 'rgba(200, 200, 200, 0.1)'
                    }
                },
                x: {
                    ticks: {
                        color: '#666'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Search functionality
function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    
    input.addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();
        const table = document.getElementById(tableId);
        const rows = table.getElementsByTagName('tr');
        
        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            let textMatch = false;
            const cells = row.getElementsByTagName('td');
            
            for (let j = 0; j < cells.length; j++) {
                const cell = cells[j];
                if (cell) {
                    const text = cell.textContent || cell.innerText;
                    if (text.toLowerCase().indexOf(filter) > -1) {
                        textMatch = true;
                        break;
                    }
                }
            }
            
            row.style.display = textMatch ? '' : 'none';
        }
    });
}