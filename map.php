<?php include 'includes/config.php'; ?>
<?php requireLogin(); ?>

<?php include 'includes/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-map-marker-alt"></i> Carbon Offset Projects Map</h2>
        <p class="text-muted">Explore and support verified carbon offset projects around the world.</p>
    </div>
</div>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card">
            <div class="card-body p-0">
                <div id="map" style="height: 500px; border-radius: 10px;"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <h4 class="mb-3">Available Offset Projects</h4>
    </div>
    <div id="projectsList" class="row">
        <!-- Projects will be loaded here -->
    </div>
</div>

<script>
// Initialize map
const map = L.map('map').setView([20, 0], 2);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors'
}).addTo(map);

// Load projects
fetch('api/get-projects.php')
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            displayProjects(data.projects);
            addMarkers(data.projects);
        }
    });

function displayProjects(projects) {
    const container = document.getElementById('projectsList');
    container.innerHTML = '';
    
    projects.forEach(project => {
        const col = document.createElement('div');
        col.className = 'col-md-4 mb-3';
        col.innerHTML = `
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">${project.project_name}</h5>
                    <p class="card-text small">${project.description.substring(0, 100)}...</p>
                    <p><i class="fas fa-map-marker-alt"></i> ${project.location}</p>
                    <p><strong>$${project.cost_per_ton}</strong> per ton CO₂</p>
                    <button class="btn btn-success btn-sm" onclick="purchaseOffset(${project.project_id}, ${project.cost_per_ton})">
                        <i class="fas fa-shopping-cart"></i> Support Project
                    </button>
                </div>
            </div>
        `;
        container.appendChild(col);
    });
}

function addMarkers(projects) {
    projects.forEach(project => {
        if(project.latitude && project.longitude) {
            const marker = L.marker([project.latitude, project.longitude]).addTo(map);
            marker.bindPopup(`
                <b>${project.project_name}</b><br>
                ${project.location}<br>
                <strong>$${project.cost_per_ton}/ton CO₂</strong><br>
                <button class="btn btn-success btn-sm mt-2" onclick="purchaseOffset(${project.project_id}, ${project.cost_per_ton})">
                    Support Project
                </button>
            `);
        }
    });
}

function purchaseOffset(projectId, costPerTon) {
    const tons = prompt('How many tons of CO₂ would you like to offset?', '1');
    if(tons && !isNaN(tons) && tons > 0) {
        const totalCost = tons * costPerTon;
        if(confirm(`Total cost: $${totalCost.toFixed(2)}. Proceed with purchase?`)) {
            fetch('api/purchase-offset.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    project_id: projectId,
                    amount_tons: parseFloat(tons)
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert('Purchase successful! Thank you for offsetting your carbon footprint.');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        }
    }
}
</script>

<?php include 'includes/footer.php'; ?>