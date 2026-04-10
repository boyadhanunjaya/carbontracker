<?php include 'includes/config.php'; ?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section with Animation -->
<div class="hero-section text-center py-5 mb-5" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0d9488 100%); border-radius: 30px; position: relative; overflow: hidden;">
    <!-- Animated background elements -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; overflow: hidden;">
        <div style="position: absolute; top: 10%; left: 5%; width: 100px; height: 100px; background: rgba(255,255,255,0.1); border-radius: 50%; animation: float 6s ease-in-out infinite;"></div>
        <div style="position: absolute; bottom: 15%; right: 10%; width: 150px; height: 150px; background: rgba(13, 148, 136, 0.2); border-radius: 50%; animation: float 8s ease-in-out infinite;"></div>
        <div style="position: absolute; top: 30%; right: 20%; width: 70px; height: 70px; background: rgba(255,255,255,0.1); border-radius: 50%; animation: float 7s ease-in-out infinite;"></div>
    </div>
    
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7 text-lg-start text-center">
                <h1 class="display-3 fw-bold mb-3" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.2);">
                    Track Your <span style="color: #ffd700;">Carbon Footprint</span>
                </h1>
                <p class="lead mb-4" style="font-size: 1.2rem;">Join thousands of people taking action against climate change by tracking, reducing, and offsetting their carbon emissions.</p>
                <?php if(!isLoggedIn()): ?>
                    <a href="register.php" class="btn btn-lg px-4 me-2" style="background: linear-gradient(135deg, #ffd700, #ff8c00); border: none; color: #1a1a2e; font-weight: bold;">
                        <i class="fas fa-user-plus"></i> Get Started Free
                    </a>
                    <a href="about.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-info-circle"></i> Learn More
                    </a>
                <?php else: ?>
                    <a href="report.php" class="btn btn-lg px-4 me-2" style="background: linear-gradient(135deg, #ffd700, #ff8c00); border: none; color: #1a1a2e; font-weight: bold;">
                        <i class="fas fa-plus-circle"></i> Report Today's Footprint
                    </a>
                    <a href="dashboard.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-chart-line"></i> View Dashboard
                    </a>
                <?php endif; ?>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0">
                <img src="https://via.placeholder.com/400x400?text=Earth+Eco" alt="Earth Eco" class="img-fluid" style="animation: float 4s ease-in-out infinite; max-width: 80%;" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 400%22%3E%3Crect fill=%22%230d9488%22 width=%22400%22 height=%22400%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-family=%22Arial%22 font-size=%2240%22 fill=%22white%22%3EEarth%3C/text%3E%3C/svg%3E'">
            </div>
        </div>
    </div>
</div>

<!-- Features Section with Colorful Cards -->
<div class="row mb-5">
    <div class="col-12 text-center mb-4">
        <h2 class="display-5 fw-bold" style="color: #1a1a2e;">How It Works</h2>
        <p class="lead text-muted">Three simple steps to reduce your carbon footprint</p>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 text-center border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 20px; transition: transform 0.3s;">
            <div class="card-body py-4">
                <div class="feature-icon bg-white text-success rounded-circle d-inline-flex p-3 mb-3" style="box-shadow: 0 10px 20px rgba(0,0,0,0.1);">
                    <i class="fas fa-chart-line fa-2x" style="color: #764ba2;"></i>
                </div>
                <h5 class="card-title fw-bold">1. Track Your Impact</h5>
                <p class="card-text">Log your daily activities including transportation, energy use, diet, and waste to calculate your carbon emissions.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 text-center border-0 shadow-lg" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border-radius: 20px; transition: transform 0.3s;">
            <div class="card-body py-4">
                <div class="feature-icon bg-white text-success rounded-circle d-inline-flex p-3 mb-3" style="box-shadow: 0 10px 20px rgba(0,0,0,0.1);">
                    <i class="fas fa-chart-pie fa-2x" style="color: #f5576c;"></i>
                </div>
                <h5 class="card-title fw-bold">2. Analyze & Improve</h5>
                <p class="card-text">Get detailed insights about your carbon footprint and personalized recommendations to reduce emissions.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 text-center border-0 shadow-lg" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border-radius: 20px; transition: transform 0.3s;">
            <div class="card-body py-4">
                <div class="feature-icon bg-white text-success rounded-circle d-inline-flex p-3 mb-3" style="box-shadow: 0 10px 20px rgba(0,0,0,0.1);">
                    <i class="fas fa-tree fa-2x" style="color: #00f2fe;"></i>
                </div>
                <h5 class="card-title fw-bold">3. Offset & Contribute</h5>
                <p class="card-text">Support verified carbon offset projects and become carbon neutral while earning achievement badges.</p>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Section with Colorful Cards -->
<div class="row mb-5">
    <div class="col-12 text-center mb-4">
        <h2 class="display-5 fw-bold" style="color: #1a1a2e;">Our Impact So Far</h2>
        <p class="lead text-muted">Together we're making a difference</p>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center border-0 shadow-lg" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%); border-radius: 20px; transition: transform 0.3s;">
            <div class="card-body py-4">
                <i class="fas fa-users fa-3x mb-3" style="color: #d63031;"></i>
                <div class="display-4 fw-bold" style="color: #d63031;">500+</div>
                <p class="mb-0 fw-bold">Active Users</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center border-0 shadow-lg" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); border-radius: 20px; transition: transform 0.3s;">
            <div class="card-body py-4">
                <i class="fas fa-cloud-upload-alt fa-3x mb-3" style="color: #0984e3;"></i>
                <div class="display-4 fw-bold" style="color: #0984e3;">10K+</div>
                <p class="mb-0 fw-bold">Tons CO₂ Tracked</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center border-0 shadow-lg" style="background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%); border-radius: 20px; transition: transform 0.3s;">
            <div class="card-body py-4">
                <i class="fas fa-globe-asia fa-3x mb-3" style="color: #27ae60;"></i>
                <div class="display-4 fw-bold" style="color: #27ae60;">50+</div>
                <p class="mb-0 fw-bold">Countries</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6 mb-3">
        <div class="card text-center border-0 shadow-lg" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 20px; transition: transform 0.3s;">
            <div class="card-body py-4">
                <i class="fas fa-tree fa-3x mb-3" style="color: #e17055;"></i>
                <div class="display-4 fw-bold" style="color: #e17055;">5K+</div>
                <p class="mb-0 fw-bold">Trees Planted</p>
            </div>
        </div>
    </div>
</div>

<!-- Featured Image Banner -->
<div class="row mb-5">
    <div class="col-12">
        <div class="position-relative overflow-hidden rounded-4 shadow-lg" style="height: 400px; background: linear-gradient(135deg, rgba(13, 148, 136, 0.3), rgba(30, 58, 95, 0.6)), url('https://via.placeholder.com/1200x400?text=Greener+Planet') center/cover; background-color: #0d9488;">
            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, rgba(13, 148, 136, 0.7), rgba(30, 58, 95, 0.8));"></div>
            <div class="position-absolute top-50 start-50 translate-middle text-center text-white">
                <h2 class="display-5 fw-bold">Together for a Greener Planet</h2>
                <p class="lead">Every small action counts towards a sustainable future</p>
                <a href="register.php" class="btn btn-light btn-lg px-5 mt-3" style="border-radius: 50px;">Join The Movement</a>
            </div>
        </div>
    </div>
</div>

<!-- Latest Tips Section with Colorful Design -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 20px;">
            <div class="card-header" style="background: linear-gradient(135deg, #11998e, #38ef7d); color: white; border: none; padding: 20px;">
                <h5 class="mb-0"><i class="fas fa-lightbulb"></i> Quick Tips to Reduce Carbon Footprint</h5>
            </div>
            <div class="card-body p-4" style="background: #f8f9fa;">
                <div class="row">
                    <div class="col-md-6">
                        <div class="tip-item p-3 mb-2 rounded" style="background: white; transition: transform 0.3s;">
                            <i class="fas fa-check-circle text-success me-2"></i> 
                            <strong>Use public transportation</strong> - Reduce emissions by up to 45%
                        </div>
                        <div class="tip-item p-3 mb-2 rounded" style="background: white; transition: transform 0.3s;">
                            <i class="fas fa-check-circle text-success me-2"></i> 
                            <strong>Switch to LED bulbs</strong> - Save 75% energy and last 25x longer
                        </div>
                        <div class="tip-item p-3 mb-2 rounded" style="background: white; transition: transform 0.3s;">
                            <i class="fas fa-check-circle text-success me-2"></i> 
                            <strong>Reduce meat consumption</strong> - Meat production creates 14.5% of global emissions
                        </div>
                        <div class="tip-item p-3 mb-2 rounded" style="background: white; transition: transform 0.3s;">
                            <i class="fas fa-check-circle text-success me-2"></i> 
                            <strong>Unplug electronics</strong> - Phantom energy uses 5-10% of home electricity
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="tip-item p-3 mb-2 rounded" style="background: white; transition: transform 0.3s;">
                            <i class="fas fa-check-circle text-success me-2"></i> 
                            <strong>Recycle and compost</strong> - Reduce methane emissions from landfills
                        </div>
                        <div class="tip-item p-3 mb-2 rounded" style="background: white; transition: transform 0.3s;">
                            <i class="fas fa-check-circle text-success me-2"></i> 
                            <strong>Use reusable bags/bottles</strong> - 1 million plastic bottles bought every minute
                        </div>
                        <div class="tip-item p-3 mb-2 rounded" style="background: white; transition: transform 0.3s;">
                            <i class="fas fa-check-circle text-success me-2"></i> 
                            <strong>Energy-efficient appliances</strong> - Energy Star saves 30% electricity
                        </div>
                        <div class="tip-item p-3 mb-2 rounded" style="background: white; transition: transform 0.3s;">
                            <i class="fas fa-check-circle text-success me-2"></i> 
                            <strong>Plant trees locally</strong> - 1 tree absorbs 22kg CO2 per year
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

.card:hover {
    transform: translateY(-10px);
    transition: transform 0.3s ease;
}

.tip-item:hover {
    transform: translateX(5px);
    background: linear-gradient(135deg, #f5f5f5, #e8f5e9);
    transition: all 0.3s ease;
}
</style>

<?php include 'includes/footer.php'; ?>