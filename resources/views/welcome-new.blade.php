<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>POS Aurora - Sistem Kasir Modern dengan Tema Aurora</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --aurora-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --aurora-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --aurora-accent: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --aurora-success: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --aurora-warning: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --aurora-dark: #0f0f23;
            --aurora-light: #f8f9ff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #16213e 100%);
            color: var(--aurora-light);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* Aurora Background */
        .aurora-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a3e 50%, #16213e 100%);
            z-index: -2;
        }
        
        .aurora-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            animation: float-particle 20s infinite linear;
        }
        
        @keyframes float-particle {
            0% {
                transform: translateY(100vh) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) translateX(100px);
                opacity: 0;
            }
        }
        
        /* Aurora Orbs */
        .aurora-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(40px);
            opacity: 0.4;
            animation: float-orb 15s infinite ease-in-out;
        }
        
        .orb1 {
            width: 300px;
            height: 300px;
            background: var(--aurora-primary);
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .orb2 {
            width: 200px;
            height: 200px;
            background: var(--aurora-secondary);
            top: 60%;
            right: 15%;
            animation-delay: 5s;
        }
        
        .orb3 {
            width: 250px;
            height: 250px;
            background: var(--aurora-accent);
            bottom: 20%;
            left: 30%;
            animation-delay: 10s;
        }
        
        @keyframes float-orb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(30px, -30px) scale(1.1); }
            50% { transform: translate(-20px, 20px) scale(0.9); }
            75% { transform: translate(40px, 10px) scale(1.05); }
        }
        
        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 10;
        }
        
        .hero-content {
            position: relative;
            z-index: 10;
        }
        
        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            background: var(--aurora-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
            line-height: 1.1;
            text-shadow: 0 0 30px rgba(102, 126, 234, 0.5);
        }
        
        .hero-subtitle {
            font-size: 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 2rem;
            font-weight: 400;
            line-height: 1.6;
        }
        
        .hero-description {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 3rem;
            max-width: 600px;
            line-height: 1.7;
        }
        
        /* Aurora Buttons */
        .btn-aurora {
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            color: white;
            margin: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-aurora::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            transition: left 0.4s ease;
            z-index: -1;
        }
        
        .btn-aurora:hover::before {
            left: 0;
        }
        
        .btn-aurora:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
        }
        
        .btn-aurora.primary { 
            background: var(--aurora-primary);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-aurora.secondary { 
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
        }
        
        .btn-aurora.secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
        }
        
        /* Feature Cards */
        .feature-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 2.5rem;
            text-align: center;
            color: white;
            transition: all 0.4s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--aurora-primary);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-card:hover {
            transform: translateY(-15px);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
            position: relative;
            z-index: 1;
        }
        
        .feature-icon.primary { background: var(--aurora-primary); }
        .feature-icon.success { background: var(--aurora-success); }
        .feature-icon.warning { background: var(--aurora-warning); }
        .feature-icon.accent { background: var(--aurora-accent); }
        
        .feature-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: white;
        }
        
        .feature-description {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1rem;
            line-height: 1.6;
        }
        
        /* Logo Animation */
        .logo-container {
            margin-bottom: 2rem;
            position: relative;
            display: inline-block;
        }
        
        .logo-icon {
            font-size: 6rem;
            background: var(--aurora-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: logo-glow 3s ease-in-out infinite;
        }
        
        @keyframes logo-glow {
            0%, 100% { filter: drop-shadow(0 0 20px rgba(102, 126, 234, 0.5)); }
            50% { filter: drop-shadow(0 0 40px rgba(102, 126, 234, 0.8)); }
        }
        
        /* Stats Section */
        .stats-section {
            padding: 4rem 0;
            margin-top: 3rem;
        }
        
        .stat-item {
            text-align: center;
            padding: 2rem;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: var(--aurora-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .hero-description {
                font-size: 1rem;
            }
            
            .btn-aurora {
                padding: 12px 30px;
                font-size: 1rem;
            }
            
            .feature-card {
                padding: 2rem;
                margin-bottom: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Aurora Background -->
    <div class="aurora-bg"></div>
    <div class="aurora-particles" id="auroraParticles"></div>
    
    <!-- Aurora Orbs -->
    <div class="aurora-orb orb1"></div>
    <div class="aurora-orb orb2"></div>
    <div class="aurora-orb orb3"></div>
    
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="hero-content text-center">
                        <div class="logo-container" data-aos="zoom-in" data-aos-duration="1000">
                            <i class="bi bi-layers logo-icon"></i>
                        </div>
                        
                        <h1 class="hero-title" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                            POS Aurora
                        </h1>
                        
                        <p class="hero-subtitle" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                            Sistem Kasir Modern dengan Visual Aurora yang Memukau
                        </p>
                        
                        <p class="hero-description mx-auto" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
                            Menghadirkan pengalaman kasir yang tidak hanya efisien tetapi juga memukau secara visual. 
                            Tema Aurora menciptakan suasana yang elegan dan modern untuk bisnis Anda.
                        </p>
                        
                        <div class="hero-buttons" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="800">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="btn-aurora primary">
                                        <i class="bi bi-speedometer2 me-2"></i>
                                        Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn-aurora primary">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>
                                        Masuk
                                    </a>
                                    
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn-aurora secondary">
                                            <i class="bi bi-person-plus me-2"></i>
                                            Daftar
                                        </a>
                                    @endif
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Features Section -->
            <div class="row mt-5 pt-5">
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon primary">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <h3 class="feature-title">Super Cepat</h3>
                        <p class="feature-description">
                            Proses transaksi instan dengan teknologi Aurora yang mempercepat setiap operasi
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                    <div class="feature-card">
                        <div class="feature-icon success">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <h3 class="feature-title">Analytics Real-time</h3>
                        <p class="feature-description">
                            Monitor bisnis Anda dengan visualisasi data yang indah dan intuitif
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
                    <div class="feature-card">
                        <div class="feature-icon warning">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h3 class="feature-title">Keamanan Max</h3>
                        <p class="feature-description">
                            Data terenkripsi dengan sistem keamanan berlapis dan backup otomatis
                        </p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="800">
                    <div class="feature-card">
                        <div class="feature-icon accent">
                            <i class="bi bi-palette"></i>
                        </div>
                        <h3 class="feature-title">Visual Aurora</h3>
                        <p class="feature-description">
                            Desain antarmuka yang memukau dengan efek Aurora yang dinamis
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Stats Section -->
            <div class="stats-section">
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000">
                        <div class="stat-item">
                            <div class="stat-number">10K+</div>
                            <div class="stat-label">Transaksi/Hari</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                        <div class="stat-item">
                            <div class="stat-number">99.9%</div>
                            <div class="stat-label">Uptime</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
                        <div class="stat-item">
                            <div class="stat-number">24/7</div>
                            <div class="stat-label">Support</div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
                        <div class="stat-item">
                            <div class="stat-number">500+</div>
                            <div class="stat-label">Pelanggan</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Generate Aurora Particles
        function generateParticles() {
            const container = document.getElementById('auroraParticles');
            if (!container) return;
            
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 20 + 's';
                particle.style.animationDuration = (15 + Math.random() * 10) + 's';
                container.appendChild(particle);
            }
        }

        // Initialize particles on load
        document.addEventListener('DOMContentLoaded', generateParticles);
    </script>
</body>
</html>
