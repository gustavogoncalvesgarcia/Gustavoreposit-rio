<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UberClone - Seu transporte rápido e seguro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: background-color 0.3s, color 0.3s;
        }
        
        :root {
            --primary: #1fbad6;
            --secondary: #ffcb02;
            --text: #000000;
            --text-secondary: #555555;
            --background: #ffffff;
            --card-bg: #f8f9fa;
            --header-bg: #ffffff;
            --footer-bg: #f1f1f1;
            --border-color: #e0e0e0;
            --shadow: rgba(0, 0, 0, 0.1);
        }
        
        .dark-mode {
            --primary: #1fbad6;
            --secondary: #ffcb02;
            --text: #ffffff;
            --text-secondary: #bbbbbb;
            --background: #121212;
            --card-bg: #1e1e1e;
            --header-bg: #1a1a1a;
            --footer-bg: #1a1a1a;
            --border-color: #333333;
            --shadow: rgba(0, 0, 0, 0.4);
        }
        
        body {
            background-color: var(--background);
            color: var(--text);
            line-height: 1.6;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        header {
            background-color: var(--header-bg);
            padding: 15px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px var(--shadow);
            border-bottom: 1px solid var(--border-color);
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-size: 24px;
            font-weight: bold;
            color: var(--text);
        }
        
        .logo i {
            color: var(--primary);
            margin-right: 10px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 25px;
        }
        
        nav ul li a {
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        nav ul li a:hover {
            color: var(--primary);
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .theme-toggle {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.2rem;
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            transition: background-color 0.3s;
        }
        
        .theme-toggle:hover {
            background-color: rgba(31, 186, 214, 0.1);
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-outline {
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
        }
        
        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
            border: 2px solid var(--primary);
        }
        
        .btn-primary:hover {
            background: transparent;
            color: var(--primary);
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            color: white;
            margin-top: 70px;
        }
        
        .hero-content {
            max-width: 600px;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            color: #eeeeee;
        }
        
        .hero-buttons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        /* Services */
        .services {
            padding: 80px 0;
            background-color: var(--background);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            color: var(--text);
            margin-bottom: 15px;
        }
        
        .section-title p {
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .service-card {
            background: var(--card-bg);
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px var(--shadow);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
            border: 1px solid var(--border-color);
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px var(--shadow);
        }
        
        .service-card i {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        .service-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--text);
        }
        
        .service-card p {
            color: var(--text-secondary);
        }
        
        /* App Section */
        .app-section {
            padding: 80px 0;
            background-color: var(--card-bg);
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }
        
        .app-content {
            display: flex;
            align-items: center;
            gap: 50px;
        }
        
        .app-text {
            flex: 1;
        }
        
        .app-text h2 {
            font-size: 2.2rem;
            margin-bottom: 20px;
            color: var(--text);
        }
        
        .app-text p {
            color: var(--text-secondary);
            margin-bottom: 30px;
        }
        
        .app-image {
            flex: 1;
            text-align: center;
        }
        
        .app-image img {
            max-width: 100%;
            border-radius: 20px;
            box-shadow: 0 10px 30px var(--shadow);
        }
        
        .app-badges {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .badge {
            background: var(--text);
            color: var(--background);
            padding: 12px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: transform 0.3s, background-color 0.3s;
        }
        
        .badge:hover {
            transform: translateY(-3px);
            background: var(--primary);
        }
        
        /* How it works */
        .how-it-works {
            padding: 80px 0;
            background-color: var(--background);
        }
        
        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }
        
        .step {
            text-align: center;
            padding: 30px;
            border-radius: 10px;
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
        }
        
        .step-number {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 20px;
        }
        
        .step h3 {
            margin-bottom: 15px;
            color: var(--text);
        }
        
        .step p {
            color: var(--text-secondary);
        }
        
        /* Footer */
        footer {
            background: var(--footer-bg);
            color: var(--text);
            padding: 60px 0 30px;
            border-top: 1px solid var(--border-color);
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-column h3 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--primary);
        }
        
        .footer-column p {
            color: var(--text-secondary);
            margin-bottom: 20px;
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column ul li {
            margin-bottom: 10px;
        }
        
        .footer-column ul li a {
            color: var(--text);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-column ul li a:hover {
            color: var(--primary);
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-icons a {
            color: var(--text);
            font-size: 1.5rem;
            transition: color 0.3s;
        }
        
        .social-icons a:hover {
            color: var(--primary);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid var(--border-color);
            color: var(--text-secondary);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            nav ul {
                margin-top: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            nav ul li {
                margin: 5px 10px;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .app-content {
                flex-direction: column;
            }
            
            .hero-buttons, .app-badges {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                text-align: center;
                margin-bottom: 10px;
            }
            
            .badge {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-taxi"></i>
                    <span>UberClone</span>
                </div>
                
                <nav>
                    <ul>
                        <li><a href="#">Viagem</a></li>
                        <li><a href="#">Motorista</a></li>
                        <li><a href="#">Passageiro</a></li>
                        <li><a href="#">Sobre</a></li>
                    </ul>
                </nav>
                
                <div class="header-actions">
                    <button class="theme-toggle" id="theme-toggle">
                        <i class="fas fa-moon"></i>
                    </button>
                    <div class="auth-buttons">
                        <a href="#" class="btn btn-outline">Entrar</a>
                        <a href="#" class="btn btn-primary">Cadastrar</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Seu transporte rápido e seguro</h1>
                <p>Viaje com conforto e segurança para qualquer destino. Solicite um motorista em poucos toques e chegue onde você precisa.</p>
                <div class="hero-buttons">
                    <a href="#" class="btn btn-primary">Solicitar Agora</a>
                    <a href="#" class="btn btn-outline">Torne-se Motorista</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services">
        <div class="container">
            <div class="section-title">
                <h2>Nossos Serviços</h2>
                <p>Oferecemos diversas opções de transporte para atender suas necessidades</p>
            </div>
            
            <div class="services-grid">
                <div class="service-card">
                    <i class="fas fa-car"></i>
                    <h3>UberX</h3>
                    <p>Viagens econômicas com conforto e praticidade para o seu dia a dia.</p>
                </div>
                
                <div class="service-card">
                    <i class="fas fa-car-side"></i>
                    <h3>UberBlack</h3>
                    <p>Carros premium com motoristas particulares para ocasiões especiais.</p>
                </div>
                
                <div class="service-card">
                    <i class="fas fa-shuttle-van"></i>
                    <h3>UberVan</h3>
                    <p>Veículos espaçosos ideais para grupos ou com muita bagagem.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- App Section -->
    <section class="app-section">
        <div class="container">
            <div class="app-content">
                <div class="app-text">
                    <h2>Baixe nosso aplicativo</h2>
                    <p>Com o aplicativo UberClone, você solicita viagens, acompanha seu motorista em tempo real e faz pagamentos sem sair de casa.</p>
                    <p>Disponível para iOS e Android.</p>
                    
                    <div class="app-badges">
                        <div class="badge">
                            <i class="fab fa-apple"></i>
                            <span>App Store</span>
                        </div>
                        <div class="badge">
                            <i class="fab fa-google-play"></i>
                            <span>Google Play</span>
                        </div>
                    </div>
                </div>
                
                <div class="app-image">
                    <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Aplicativo UberClone">
                </div>
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section class="how-it-works">
        <div class="container">
            <div class="section-title">
                <h2>Como Funciona</h2>
                <p>Simples e rápido para passageiros e motoristas</p>
            </div>
            
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Escolha seu destino</h3>
                    <p>Informe seu destino no aplicativo e visualize o valor da corrida.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Solicite uma viagem</h3>
                    <p>Um motorista próximo será notificado e aceitará sua solicitação.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Acompanhe em tempo real</h3>
                    <p>Acompanhe a rota do motorista e saiba exatamente quando ele chegará.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>Pague sem esforço</h3>
                    <p>O pagamento é feito automaticamente pelo app ao final da corrida.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>UberClone</h3>
                    <p>A maneira mais inteligente de se locomover pela cidade.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>Serviços</h3>
                    <ul>
                        <li><a href="#">UberX</a></li>
                        <li><a href="#">UberBlack</a></li>
                        <li><a href="#">UberVan</a></li>
                        <li><a href="#">UberMoto</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Suporte</h3>
                    <ul>
                        <li><a href="#">Central de Ajuda</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Contato</a></li>
                        <li><a href="#">Termos de Uso</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Motoristas</h3>
                    <ul>
                        <li><a href="#">Torne-se um motorista</a></li>
                        <li><a href="#">Vantagens</a></li>
                        <li><a href="#">Requisitos</a></li>
                        <li><a href="#">Ganhos</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2023 UberClone - Todos os direitos reservados</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const themeToggle = document.getElementById('theme-toggle');
            const themeIcon = themeToggle.querySelector('i');
            
            // Verificar se há uma preferência salva
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme) {
                document.body.classList.toggle('dark-mode', savedTheme === 'dark');
                updateThemeIcon();
            }
            
            // Alternar tema
            themeToggle.addEventListener('click', function() {
                document.body.classList.toggle('dark-mode');
                const isDarkMode = document.body.classList.contains('dark-mode');
                localStorage.setItem('theme', isDarkMode ? 'dark' : 'light');
                updateThemeIcon();
            });
            
            // Atualizar ícone do tema
            function updateThemeIcon() {
                const isDarkMode = document.body.classList.contains('dark-mode');
                themeIcon.className = isDarkMode ? 'fas fa-sun' : 'fas fa-moon';
            }
            
            // Animações de scroll
            const serviceCards = document.querySelectorAll('.service-card');
            const steps = document.querySelectorAll('.step');
            
            // Observador de interseção para animações
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = 1;
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, { threshold: 0.1 });
            
            // Configurar elementos para observação
            serviceCards.forEach(card => {
                card.style.opacity = 0;
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s, transform 0.5s';
                observer.observe(card);
            });
            
            steps.forEach(step => {
                step.style.opacity = 0;
                step.style.transform = 'translateY(20px)';
                step.style.transition = 'opacity 0.5s, transform 0.5s';
                observer.observe(step);
            });
            
            // Botão de solicitação de viagem
            const solicitarBtn = document.querySelector('.hero-buttons .btn-primary');
            solicitarBtn.addEventListener('click', function(e) {
                e.preventDefault();
                alert('Em uma implementação real, aqui abriríamos o modal de solicitação de viagem!');
            });
        });
    </script>
</body>
</html>