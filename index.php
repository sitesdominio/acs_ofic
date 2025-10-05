<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACS - Serviços de Apoio à Indústria</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="container">
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>(51) 99391-3441</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>acsservice@hotmail.com</span>
                    </div>
                </div>
                <div class="location">
                    <span>Gravataí, RS</span>
                </div>
            </div>
        </div>

        <!-- Main Header -->
        <div class="main-header">
            <div class="container">
                <div class="logo">
                    <h1><span class="logo-acs">ACS</span> <span class="logo-separator">|</span> <span class="logo-subtitle">Serviços de Apoio à Indústria</span></h1>
                </div>
                
                <nav class="nav-desktop">
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">Sobre Nós</a></li>
                        <li><a href="#services">Serviços</a></li>
                        <li><a href="#partners">Parceiros</a></li>
                        <li><a href="#contact">Contato</a></li>
                    </ul>
                    <button class="btn btn-primary">Agende uma Visita</button>
                </nav>

                <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <nav class="nav-mobile" id="mobileNav">
            <ul>
                <li><a href="#home" onclick="closeMobileMenu()">Home</a></li>
                <li><a href="#about" onclick="closeMobileMenu()">Sobre Nós</a></li>
                <li><a href="#services" onclick="closeMobileMenu()">Serviços</a></li>
                <li><a href="#partners" onclick="closeMobileMenu()">Parceiros</a></li>
                <li><a href="#contact" onclick="closeMobileMenu()">Contato</a></li>
            </ul>
            <button class="btn btn-primary">Agende uma Visita</button>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-background">
            <img src="industrial-inspection.jpg" alt="Ambiente industrial">
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    ACS
                    <span class="hero-subtitle">Serviços de Apoio à Indústria</span>
                </h1>
                <p class="hero-description">
                    Soluções terceirizadas para reduzir custos e otimizar processos industriais
                    através de serviços especializados em qualidade, logística, produção e manutenção.
                </p>
                <div class="hero-benefits">
                    <div class="benefit-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Redução de Custos</span>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Processos Customizados</span>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Certificação Garantida</span>
                    </div>
                </div>
                <div class="hero-buttons">
                    <button class="btn btn-primary btn-large">
                        Agende uma Visita
                        <i class="fas fa-arrow-right"></i>
                    </button>
                    <button class="btn btn-outline btn-large">
                        Conheça Nossos Serviços
                    </button>
                </div>
                <div class="hero-contact">
                    <p>Entre em contato agora:</p>
                    <div class="contact-numbers">
                        <span>(51) 99391-3441 - Altemir</span>
                        <span>(51) 99208-7942 - Alysson</span>
                        <span>(51) 3042-2961 - Escritório</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="scroll-indicator">
            <div class="scroll-mouse">
                <div class="scroll-wheel"></div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <!-- About Introduction -->
        <div class="about-intro section-light">
            <div class="container">
                <div class="about-grid">
                    <div class="about-text">
                        <h2>Sobre a ACS</h2>
                        <p>
                            A ACS é especializada na prestação de serviços terceirizados, auxiliando nossos 
                            clientes a reduzir custos através da terceirização das atividades que não estão 
                            no seu negócio principal, como: manutenção, qualidade, logística, produção, 
                            portaria e zeladoria e serviços gerais.
                        </p>
                        <p>
                            Através de avançados processos de gerenciamento, contratamos, treinamos e 
                            supervisionamos as atividades a fim de garantir a completa satisfação dos 
                            nossos clientes, através de processos customizados a cada necessidade, 
                            atendendo a todos os requisitos legais e de certificação, a custo competitivo.
                        </p>
                        <div class="quote-box">
                            <p>"Para cada necessidade, uma solução diferenciada!"</p>
                        </div>
                        <button class="btn btn-secondary">Conheça Nossos Serviços</button>
                    </div>
                    <div class="about-image">
                        <img src="production-worker.jpg" alt="Profissional da ACS em ação">
                        <div class="experience-badge">
                            <span class="experience-number">15+</span>
                            <span class="experience-text">Anos de Experiência</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mission, Vision, Values -->
        <div class="principles section-white">
            <div class="container">
                <div class="section-header">
                    <h3>Nossos Princípios</h3>
                    <p>Os valores que norteiam nossa atuação e garantem a excelência em todos os nossos serviços.</p>
                </div>
                <div class="principles-grid">
                    <div class="principle-card">
                        <div class="principle-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h4>Missão</h4>
                        <p>Auxiliar nossos clientes a reduzir custos através da terceirização de atividades que não estão no seu negócio principal, garantindo qualidade e eficiência.</p>
                    </div>
                    <div class="principle-card">
                        <div class="principle-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h4>Visão</h4>
                        <p>Ser reconhecida como referência em serviços terceirizados industriais, oferecendo soluções inovadoras e sustentáveis.</p>
                    </div>
                    <div class="principle-card">
                        <div class="principle-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h4>Valores</h4>
                        <p>Compromisso com a qualidade, transparência, responsabilidade social e desenvolvimento contínuo de nossa equipe.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Differentials -->
        <div class="differentials section-light">
            <div class="container">
                <div class="section-header">
                    <h3>Nossos Diferenciais</h3>
                    <p>O que nos torna únicos no mercado de serviços terceirizados industriais.</p>
                </div>
                <div class="differentials-grid">
                    <div class="differential-item">
                        <div class="differential-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="differential-content">
                            <h4>Profissionais Qualificados</h4>
                            <p>Equipe treinada e certificada para atender aos mais altos padrões de qualidade.</p>
                        </div>
                    </div>
                    <div class="differential-item">
                        <div class="differential-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <div class="differential-content">
                            <h4>Processos Customizados</h4>
                            <p>Soluções adaptadas às necessidades específicas de cada cliente.</p>
                        </div>
                    </div>
                    <div class="differential-item">
                        <div class="differential-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="differential-content">
                            <h4>Atendimento Ágil</h4>
                            <p>Resposta rápida e eficiente para todas as demandas dos nossos parceiros.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services section-light">
        <div class="container">
            <div class="section-header">
                <h2>Nossos Serviços</h2>
                <p>Oferecemos soluções completas em terceirização de serviços industriais, com foco na redução de custos e otimização de processos.</p>
            </div>

            <div class="services-grid">
                <!-- Quality Services -->
                <div class="service-category">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h3>Serviços de Qualidade</h3>
                        <p>Garantia de qualidade em todos os processos industriais</p>
                    </div>
                    <div class="service-list">
                        <div class="service-item">
                            <i class="fas fa-box"></i>
                            <span>Embarque Controlado</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-clipboard-check"></i>
                            <span>Inspeções em Geral</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-tools"></i>
                            <span>Retrabalhos</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-search"></i>
                            <span>Inspeção GP 12, Cs1</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-filter"></i>
                            <span>Seleção de Peças</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-tags"></i>
                            <span>Identificação e Segregação</span>
                        </div>
                    </div>
                </div>

                <!-- Logistics Services -->
                <div class="service-category">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                        <h3>Serviços de Logística</h3>
                        <p>Otimização de processos logísticos e movimentação</p>
                    </div>
                    <div class="service-list">
                        <div class="service-item">
                            <i class="fas fa-dolly"></i>
                            <span>Transporte de Materiais</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-user-check"></i>
                            <span>Operador de Empilhadeira</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-warehouse"></i>
                            <span>Logística Interna</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-inventory"></i>
                            <span>Inventários e Gestão de Estoques</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-cog"></i>
                            <span>Serviços Customizados</span>
                        </div>
                    </div>
                </div>

                <!-- Production Services -->
                <div class="service-category">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Serviços de Produção</h3>
                        <p>Suporte especializado para linhas de produção</p>
                    </div>
                    <div class="service-list">
                        <div class="service-item">
                            <i class="fas fa-hard-hat"></i>
                            <span>Auxiliar de Produção</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-wrench"></i>
                            <span>Auxiliar de Montagem</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-handshake"></i>
                            <span>Agenciamento e Recrutamento</span>
                        </div>
                    </div>
                </div>

                <!-- Maintenance Services -->
                <div class="service-category">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h3>Serviços de Manutenção</h3>
                        <p>Manutenção preventiva e corretiva especializada</p>
                    </div>
                    <div class="service-list">
                        <div class="service-item">
                            <i class="fas fa-cog"></i>
                            <span>Mecânica</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-bolt"></i>
                            <span>Elétrica</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-building"></i>
                            <span>Predial</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-fire"></i>
                            <span>Solda</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-paint-brush"></i>
                            <span>Pintura</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-hammer"></i>
                            <span>Serralheria</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-microchip"></i>
                            <span>Mecatrônica</span>
                        </div>
                        <div class="service-item">
                            <i class="fas fa-briefcase"></i>
                            <span>Serviços Gerais</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Why Choose ACS -->
            <div class="why-choose-us">
                <h3>Por que escolher a ACS?</h3>
                <div class="benefits-grid">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <h4>Qualidade Garantida</h4>
                        <p>Processos certificados e auditados</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <h4>Equipe Especializada</h4>
                        <p>Profissionais treinados e certificados</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-puzzle-piece"></i>
                        </div>
                        <h4>Soluções Customizadas</h4>
                        <p>Adaptadas às suas necessidades</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Conformidade Legal</h4>
                        <p>Atendimento a todos os requisitos</p>
                    </div>
                </div>
            </div>

            <!-- Call to Action -->
            <div class="services-cta">
                <h3>Precisa de uma solução personalizada?</h3>
                <p>Entre em contato conosco e descubra como podemos ajudar sua empresa a reduzir custos e otimizar processos.</p>
                <div class="cta-buttons">
                    <button class="btn btn-primary">Solicitar Orçamento</button>
                    <button class="btn btn-outline">Agendar Reunião</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners Section -->
    <section id="partners" class="partners section-white">
        <div class="container">
            <div class="section-header">
                <h2>Nossos Parceiros</h2>
                <p>Trabalhamos com empresas de renome no setor industrial, construindo relacionamentos sólidos baseados na confiança e excelência em resultados.</p>
            </div>

            <!-- Partners Grid -->
            <div class="partners-grid">
                <div class="partner-logo">EP1</div>
                <div class="partner-logo">EP2</div>
                <div class="partner-logo">EP3</div>
                <div class="partner-logo">EP4</div>
                <div class="partner-logo">EP5</div>
                <div class="partner-logo">EP6</div>
            </div>

            <!-- Partnership Benefits -->
            <div class="partnership-benefits section-light">
                <h3>Por que Somos Parceiros de Confiança</h3>
                <div class="benefits-grid">
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4>Parcerias Estratégicas</h4>
                        <p>Relacionamentos duradouros baseados em confiança mútua e resultados comprovados.</p>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h4>Excelência Reconhecida</h4>
                        <p>Nossos parceiros reconhecem a qualidade e eficiência dos nossos serviços.</p>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h4>Certificações</h4>
                        <p>Trabalhamos com empresas que valorizam certificações e padrões de qualidade.</p>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>Crescimento Conjunto</h4>
                        <p>Parcerias que geram valor e crescimento sustentável para ambas as partes.</p>
                    </div>
                </div>
            </div>

            <!-- Success Stories -->
            <div class="success-stories">
                <div class="story-card">
                    <div class="story-stat">
                        <span class="stat-number">95%</span>
                        <span class="stat-label">Taxa de Satisfação</span>
                        <span class="stat-sublabel">dos nossos parceiros</span>
                    </div>
                    <p>Nossos parceiros avaliam positivamente a qualidade dos serviços prestados, destacando a redução de custos e melhoria na eficiência operacional.</p>
                </div>
                <div class="story-card">
                    <div class="story-stat">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Projetos Concluídos</span>
                        <span class="stat-sublabel">com sucesso comprovado</span>
                    </div>
                    <p>Mais de 50 projetos de terceirização implementados com sucesso, gerando economia e otimização de processos para nossos parceiros.</p>
                </div>
            </div>

            <!-- Testimonial -->
            <div class="testimonial">
                <div class="testimonial-content">
                    <div class="quote-mark">"</div>
                    <p>A ACS transformou nossa operação. Com seus serviços especializados, conseguimos reduzir custos em 30% e melhorar significativamente nossa eficiência operacional.</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">JD</div>
                        <div class="author-info">
                            <span class="author-name">João Diretor</span>
                            <span class="author-title">Diretor Industrial - Empresa Parceira</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Partners CTA -->
            <div class="partners-cta">
                <h3>Seja Nosso Próximo Parceiro</h3>
                <p>Junte-se às empresas que já confiam na ACS para otimizar seus processos e reduzir custos operacionais.</p>
                <div class="cta-buttons">
                    <button class="btn btn-primary">Iniciar Parceria</button>
                    <button class="btn btn-outline">Conhecer Cases de Sucesso</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact section-light">
        <div class="container">
            <div class="section-header">
                <h2>Entre em Contato</h2>
                <p>Estamos prontos para atender suas necessidades. Entre em contato conosco e descubra como podemos ajudar sua empresa a crescer.</p>
            </div>

            <div class="contact-grid">
                <!-- Contact Form -->
                <div class="contact-form-container">
                    <div class="form-header">
                        <h3><i class="fas fa-paper-plane"></i> Envie sua Mensagem</h3>
                    </div>
                    <form class="contact-form" action="contact.php" method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Nome *</label>
                                <input type="text" id="name" name="name" required placeholder="Seu nome completo">
                            </div>
                            <div class="form-group">
                                <label for="company">Empresa</label>
                                <input type="text" id="company" name="company" placeholder="Nome da empresa">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">E-mail *</label>
                                <input type="email" id="email" name="email" required placeholder="seu@email.com">
                            </div>
                            <div class="form-group">
                                <label for="phone">Telefone</label>
                                <input type="tel" id="phone" name="phone" placeholder="(51) 99999-9999">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="service">Serviço de Interesse</label>
                            <select id="service" name="service">
                                <option value="">Selecione um serviço</option>
                                <option value="qualidade">Serviços de Qualidade</option>
                                <option value="logistica">Serviços de Logística</option>
                                <option value="producao">Serviços de Produção</option>
                                <option value="manutencao">Serviços de Manutenção</option>
                                <option value="consultoria">Consultoria Personalizada</option>
                                <option value="outros">Outros</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Mensagem *</label>
                            <textarea id="message" name="message" rows="5" required placeholder="Descreva suas necessidades ou dúvidas..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-full">
                            <i class="fas fa-paper-plane"></i>
                            Enviar Mensagem
                        </button>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="contact-info">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-content">
                            <h4>Telefones</h4>
                            <p>(51) 99391-3441 - Altemir</p>
                            <p>(51) 99208-7942 - Alysson</p>
                            <p>(51) 3042-2961 - Escritório</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h4>E-mails</h4>
                            <p>acsservice@hotmail.com - Atendimento</p>
                            <p>acsservicefinanceiro@hotmail.com - Financeiro</p>
                            <p>acsservicerh@hotmail.com - Recursos Humanos</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>Endereço</h4>
                            <p>Rua Adolfo Inácio Barcelos, 77</p>
                            <p>Sala 102 - Gravataí, RS</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <h4>Horário de Atendimento</h4>
                            <p>Segunda a Sexta: 8h às 18h</p>
                            <p>Sábado: 8h às 12h</p>
                        </div>
                    </div>

                    <!-- WhatsApp Contact -->
                    <div class="whatsapp-card">
                        <div class="whatsapp-content">
                            <i class="fab fa-whatsapp"></i>
                            <h4>Contato Rápido via WhatsApp</h4>
                            <p>Para atendimento imediato, entre em contato pelo WhatsApp</p>
                            <button class="btn btn-whatsapp" onclick="openWhatsApp()">
                                <i class="fab fa-whatsapp"></i>
                                Chamar no WhatsApp
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map Section -->
            <div class="map-section">
                <div class="map-header">
                    <h3><i class="fas fa-map-marker-alt"></i> Nossa Localização</h3>
                </div>
                <div class="map-placeholder">
                    <i class="fas fa-map-marker-alt"></i>
                    <h4>Visite Nosso Escritório</h4>
                    <p>Rua Adolfo Inácio Barcelos, 77 - Sala 102<br>Gravataí, RS</p>
                    <button class="btn btn-outline" onclick="openGoogleMaps()">Ver no Google Maps</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <h3>ACS</h3>
                        <p class="footer-subtitle">Serviços de Apoio à Indústria</p>
                    </div>
                    <p>Especializada em serviços terceirizados para redução de custos e otimização de processos industriais.</p>
                    <div class="social-links">
                        <a href="https://wa.me/5551993913441" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <div class="footer-section">
                    <h4>Links Rápidos</h4>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">Sobre Nós</a></li>
                        <li><a href="#services">Serviços</a></li>
                        <li><a href="#partners">Parceiros</a></li>
                        <li><a href="#contact">Contato</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Nossos Serviços</h4>
                    <ul>
                        <li>Serviços de Qualidade</li>
                        <li>Serviços de Logística</li>
                        <li>Serviços de Produção</li>
                        <li>Serviços de Manutenção</li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Contato</h4>
                    <div class="footer-contact">
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <p>(51) 99391-3441 - Altemir</p>
                                <p>(51) 99208-7942 - Alysson</p>
                                <p>(51) 3042-2961 - Escritório</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <p>acsservice@hotmail.com</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <p>Rua Adolfo Inácio Barcelos, 77</p>
                                <p>Sala 102 - Gravataí, RS</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-content">
                    <p>&copy; <?php echo date('Y'); ?> ACS - Serviços de Apoio à Indústria. Todos os direitos reservados.</p>
                    <div class="footer-links">
                        <a href="#">Política de Privacidade</a>
                        <a href="#">Termos de Uso</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/5551993913441" target="_blank" rel="noopener noreferrer" class="whatsapp-float" aria-label="Contato via WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="script.js"></script>
</body>
</html>

