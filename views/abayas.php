<?php require_once 'includes/header.php'; ?>

<section class="hero-section pt-24">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Abayas</h1>
            <p class="hero-description">
                Modestie et raffinement pour chaque occasion.<br>
                Découvrez notre collection d'abayas élégantes qui allient tradition et modernité.
            </p>
        </div>
    </div>
</section>


<section class="products-section">
    <div class="container">
        <div class="products-header">
            <div class="filters-left">
                <button class="filters-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polygon points="22,3 2,3 10,12.46 10,19 14,21 14,12.46"/>
                    </svg>
                    Filtres
                </button>
                <span class="products-count">8 produits</span>
            </div>
            <div class="view-options">
                <button class="view-btn active" aria-label="Vue grille">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"/>
                        <rect x="14" y="3" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/>
                        <rect x="3" y="14" width="7" height="7"/>
                    </svg>
                </button>
                <button class="view-btn" aria-label="Vue liste">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="8" y1="6" x2="21" y2="6"/>
                        <line x1="8" y1="12" x2="21" y2="12"/>
                        <line x1="8" y1="18" x2="21" y2="18"/>
                        <line x1="3" y1="6" x2="3.01" y2="6"/>
                        <line x1="3" y1="12" x2="3.01" y2="12"/>
                        <line x1="3" y1="18" x2="3.01" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>

        
        <div class="products-grid">

            
            <div class="product-card">
                <div class="product-image">
                    <a href="/detail-produit"><img src="../images/abaya.jpg" alt="Abaya Moderne Sahara" loading="lazy"></a>
                    <div class="product-badges">
                        <span class="badge badge-new">BEST-SELLER</span>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><a href="/detail-produit">Abaya Moderne Sahara</a></h3>
                    <div class="product-rating">
                        <div class="stars">
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                        </div>
                        <span class="rating-count">(124)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">189€</span>
                        <span class="price-original">229€</span>
                    </div>
                </div>
            </div>

            
            <div class="product-card">
                <div class="product-image">
                    <a href="/detail-produit"><img src="../images/abaya.jpg" alt="Abaya Élégance Noire" loading="lazy"></a>
                    <div class="product-badges">
                        <span class="badge badge-new">NOUVEAU</span>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><a href="/detail-produit">Abaya Élégance Noire</a></h3>
                    <div class="product-rating">
                        <div class="stars">
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star">★</span>
                        </div>
                        <span class="rating-count">(89)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">165€</span>
                    </div>
                </div>
            </div>

            
            <div class="product-card">
                <div class="product-image">
                    <a href="/detail-produit"><img src="../images/abaya.jpg" alt="Abaya Brodée Dorée" loading="lazy"></a>
                    <div class="product-badges">
                        <span class="badge badge-discount">-15%</span>
                    </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><a href="/detail-produit">Abaya Brodée Dorée</a></h3>
                    <div class="product-rating">
                        <div class="stars">
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                        </div>
                        <span class="rating-count">(156)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">225€</span>
                        <span class="price-original">265€</span>
                    </div>
                </div>
            </div>

            
            <div class="product-card">
                <div class="product-image">
                    <a href="/detail-produit"><img src="../images/abaya.jpg" alt="Abaya Casual Beige" loading="lazy"></a>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><a href="/detail-produit">Abaya Casual Beige</a></h3>
                    <div class="product-rating">
                        <div class="stars">
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star filled">★</span>
                            <span class="star">★</span>
                        </div>
                        <span class="rating-count">(67)</span>
                    </div>
                    <div class="product-price">
                        <span class="price-current">145€</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>