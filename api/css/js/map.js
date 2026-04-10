// Map functionality for carbon offset projects
let map;
let markers = [];

document.addEventListener('DOMContentLoaded', function() {
    if(document.getElementById('map')) {
        initMap();
        loadProjects();
    }
});

function initMap() {
    map = L.map('map').setView([20, 0], 2);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 18
    }).addTo(map);
}

function loadProjects() {
    fetch('api/get-projects.php')
        .then(response => response.json())
        .then(data => {
            if(data.success && data.projects) {
                displayProjectsList(data.projects);
                addMarkersToMap(data.projects);
            }
        })
        .catch(error => console.error('Error loading projects:', error));
}

function displayProjectsList(projects) {
    const container = document.getElementById('projectsList');
    if(!container) return;
    
    container.innerHTML = '';
    
    projects.forEach(project => {
        const col = document.createElement('div');
        col.className = 'col-md-4 mb-3';
        col.innerHTML = `
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">${escapeHtml(project.project_name)}</h5>
                    <p class="card-text small">${escapeHtml(project.description.substring(0, 100))}...</p>
                    <p><i class="fas fa-map-marker-alt text-success"></i> ${escapeHtml(project.location)}</p>
                    <p class="h5 text-success">$${project.cost_per_ton}</p>
                    <p class="text-muted small">per ton CO₂</p>
                    <button class="btn btn-success w-100" onclick="purchaseOffset(${project.project_id}, ${project.cost_per_ton})">
                        <i class="fas fa-shopping-cart"></i> Support This Project
                    </button>
                </div>
            </div>
        `;
        container.appendChild(col);
    });
}

function addMarkersToMap(projects) {
    // Clear existing markers
    markers.forEach(marker => map.removeLayer(marker));
    markers = [];
    
    projects.forEach(project => {
        if(project.latitude && project.longitude) {
            const marker = L.marker([project.latitude, project.longitude]).addTo(map);
            marker.bindPopup(`
                <div style="min-width: 200px;">
                    <h6>${escapeHtml(project.project_name)}</h6>
                    <p class="small mb-1">${escapeHtml(project.location)}</p>
                    <p class="mb-2"><strong>$${project.cost_per_ton}</strong> / ton CO₂</p>
                    <button class="btn btn-success btn-sm" onclick="purchaseOffset(${project.project_id}, ${project.cost_per_ton})">
                        Support Project
                    </button>
                </div>
            `);
            markers.push(marker);
        }
    });
}

function purchaseOffset(projectId, costPerTon) {
    const tons = prompt('How many tons of CO₂ would you like to offset?', '1');
    
    if(tons && !isNaN(tons) && parseFloat(tons) > 0) {
        const amount = parseFloat(tons);
        const totalCost = amount * costPerTon;
        
        if(confirm(`Total cost: $${totalCost.toFixed(2)}\nProceed with purchase?`)) {
            showLoading(document.querySelector(`button[onclick*="${projectId}"]`));
            
            fetch('api/purchase-offset.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    project_id: projectId,
                    amount_tons: amount
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    showToast('Purchase successful! Thank you for offsetting your carbon footprint.', 'success');
                    setTimeout(() => location.reload(), 2000);
                } else {
                    showToast('Error: ' + data.message, 'danger');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error processing purchase', 'danger');
            })
            .finally(() => {
                hideLoading(document.querySelector(`button[onclick*="${projectId}"]`));
            });
        }
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}